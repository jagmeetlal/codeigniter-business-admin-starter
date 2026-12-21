<?php

namespace App\Controllers;

use App\Models\LeadModel;
use App\Models\LeadNoteModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Leads CRM for admins and staff.
 *
 * Access is enforced by the auth + staff route filters; deleting
 * a lead is additionally restricted to admins in delete().
 * Customers can never reach these pages.
 */
class Leads extends BaseController
{
    private LeadModel $leads;
    private LeadNoteModel $leadNotes;
    private UserModel $users;

    public function __construct()
    {
        $this->leads     = new LeadModel();
        $this->leadNotes = new LeadNoteModel();
        $this->users     = new UserModel();
    }

    public function index(): string
    {
        $filters = $this->filtersFromRequest();

        return view('leads/index', [
            'title'     => 'Leads',
            'user'      => $this->currentUser(),
            'leads'     => $this->leads->paginateFiltered($filters, 20),
            'pager'     => $this->leads->pager,
            'filters'   => $filters,
            'statuses'  => LeadModel::STATUSES,
            'assignees' => $this->assignableUsers(),
            'success'   => session()->getFlashdata('success'),
            'error'     => session()->getFlashdata('error'),
        ]);
    }

    public function new(): string
    {
        return view('leads/form', [
            'title'     => 'New lead',
            'user'      => $this->currentUser(),
            'lead'      => null,
            'statuses'  => LeadModel::STATUSES,
            'sources'   => LeadModel::SOURCES,
            'assignees' => $this->assignableUsers(),
            'errors'    => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        if (! $this->validate($this->leadRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data               = $this->leadDataFromRequest();
        $data['created_by'] = (int) session()->get('user_id');

        if ($this->leads->insert($data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->leads->errors());
        }

        return redirect()->to('/leads/' . $this->leads->getInsertID())
            ->with('success', 'Lead created.');
    }

    public function show(int $id): string|RedirectResponse
    {
        $lead = $this->leads->findWithNames($id);

        if ($lead === null) {
            return redirect()->to('/leads')
                ->with('error', 'Lead not found.');
        }

        return view('leads/show', [
            'title'    => 'Lead: ' . $lead['name'],
            'user'     => $this->currentUser(),
            'lead'     => $lead,
            'notes'    => $this->leadNotes->forLead($id),
            'statuses' => LeadModel::STATUSES,
            'success'  => session()->getFlashdata('success'),
            'error'    => session()->getFlashdata('error'),
            'errors'   => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function edit(int $id): string|RedirectResponse
    {
        $lead = $this->leads->find($id);

        if ($lead === null) {
            return redirect()->to('/leads')
                ->with('error', 'Lead not found.');
        }

        return view('leads/form', [
            'title'     => 'Edit lead',
            'user'      => $this->currentUser(),
            'lead'      => $lead,
            'statuses'  => LeadModel::STATUSES,
            'sources'   => LeadModel::SOURCES,
            'assignees' => $this->assignableUsers(),
            'errors'    => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $lead = $this->leads->find($id);

        if ($lead === null) {
            return redirect()->to('/leads')
                ->with('error', 'Lead not found.');
        }

        if (! $this->validate($this->leadRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data       = $this->leadDataFromRequest();
        $data['id'] = $id;

        if ($this->leads->update($id, $data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->leads->errors());
        }

        return redirect()->to('/leads/' . $id)
            ->with('success', 'Lead updated.');
    }

    /**
     * Quick status change from the lead detail page.
     */
    public function updateStatus(int $id): RedirectResponse
    {
        $lead = $this->leads->find($id);

        if ($lead === null) {
            return redirect()->to('/leads')
                ->with('error', 'Lead not found.');
        }

        if (! $this->validate(['status' => 'required|in_list[new,contacted,qualified,won,lost]'])) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors());
        }

        $this->leads->update($id, ['status' => (string) $this->request->getPost('status')]);

        return redirect()->to('/leads/' . $id)
            ->with('success', 'Lead status updated.');
    }

    public function addNote(int $id): RedirectResponse
    {
        $lead = $this->leads->find($id);

        if ($lead === null) {
            return redirect()->to('/leads')
                ->with('error', 'Lead not found.');
        }

        if (! $this->validate(['note' => 'required|max_length[2000]'])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $saved = $this->leadNotes->insert([
            'lead_id' => $id,
            'user_id' => (int) session()->get('user_id'),
            'note'    => trim((string) $this->request->getPost('note')),
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->leadNotes->errors());
        }

        return redirect()->to('/leads/' . $id)
            ->with('success', 'Note added.');
    }

    /**
     * Admin-only delete. Staff can view/create/edit leads but
     * cannot delete them.
     */
    public function delete(int $id): RedirectResponse|ResponseInterface
    {
        if (session()->get('user_role') !== 'admin') {
            return $this->response
                ->setStatusCode(403)
                ->setBody(view('errors/forbidden', ['title' => 'Access denied']));
        }

        $lead = $this->leads->find($id);

        if ($lead === null) {
            return redirect()->to('/leads')
                ->with('error', 'Lead not found.');
        }

        // Remove notes explicitly as well as relying on the
        // database cascade, so no orphan notes can remain.
        $this->leadNotes->where('lead_id', $id)->delete();
        $this->leads->delete($id);

        return redirect()->to('/leads')
            ->with('success', 'Lead deleted.');
    }

    /**
     * Download the filtered lead list as CSV (max 5000 rows).
     */
    public function export(): ResponseInterface
    {
        $rows = $this->leads->exportRows($this->filtersFromRequest(), 5000);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['id', 'name', 'email', 'phone', 'source', 'status', 'assigned_to_name', 'created_at', 'updated_at']);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['id'],
                $this->csvSafe($row['name'] ?? ''),
                $this->csvSafe($row['email'] ?? ''),
                $this->csvSafe($row['phone'] ?? ''),
                $this->csvSafe($row['source'] ?? ''),
                $row['status'],
                $this->csvSafe($row['assigned_to_name'] ?? ''),
                $row['created_at'],
                $row['updated_at'],
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="leads-' . date('Y-m-d') . '.csv"')
            ->setBody($csv === false ? '' : $csv);
    }

    /**
     * Neutralise spreadsheet formula injection in exported text.
     */
    private function csvSafe(?string $value): string
    {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }

    /**
     * @return array{q:string,status:string,assigned_to:string}
     */
    private function filtersFromRequest(): array
    {
        return [
            'q'           => trim((string) $this->request->getGet('q')),
            'status'      => trim((string) $this->request->getGet('status')),
            'assigned_to' => trim((string) $this->request->getGet('assigned_to')),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function leadRules(): array
    {
        return [
            'name'        => 'required|max_length[120]',
            'email'       => 'permit_empty|max_length[191]|valid_email',
            'phone'       => 'permit_empty|max_length[30]',
            'source'      => 'permit_empty|in_list[Website,Referral,Walk-in,Phone,Other]',
            'status'      => 'required|in_list[new,contacted,qualified,won,lost]',
            'assigned_to' => 'permit_empty|is_natural_no_zero',
            'notes'       => 'permit_empty|max_length[5000]',
        ];
    }

    /**
     * Validated lead fields from the request. An assignee must be
     * an active admin/staff user; anything else becomes unassigned
     * rather than trusting the submitted ID.
     *
     * @return array<string, mixed>
     */
    private function leadDataFromRequest(): array
    {
        $assignedTo = (int) $this->request->getPost('assigned_to');

        if ($assignedTo > 0 && ! $this->isAssignable($assignedTo)) {
            $assignedTo = 0;
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));

        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'email'       => $email === '' ? null : $email,
            'phone'       => trim((string) $this->request->getPost('phone')) ?: null,
            'source'      => trim((string) $this->request->getPost('source')) ?: null,
            'status'      => (string) $this->request->getPost('status'),
            'assigned_to' => $assignedTo > 0 ? $assignedTo : null,
            'notes'       => trim((string) $this->request->getPost('notes')) ?: null,
        ];
    }

    private function isAssignable(int $userId): bool
    {
        $user = $this->users->find($userId);

        return $user !== null
            && $user['status'] === 'active'
            && in_array($user['role'], ['admin', 'staff'], true);
    }

    /**
     * Active admin/staff users for the assign dropdown.
     *
     * @return list<array<string, mixed>>
     */
    private function assignableUsers(): array
    {
        return $this->users
            ->whereIn('role', ['admin', 'staff'])
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    private function currentUser(): ?array
    {
        return $this->users->find((int) session()->get('user_id'));
    }
}
