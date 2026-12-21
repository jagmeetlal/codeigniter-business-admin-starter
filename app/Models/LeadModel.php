<?php

namespace App\Models;

use CodeIgniter\Model;

class LeadModel extends Model
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'won', 'lost'];
    public const SOURCES  = ['Website', 'Referral', 'Walk-in', 'Phone', 'Other'];

    protected $table            = 'leads';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'source',
        'status',
        'assigned_to',
        'notes',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'name'        => 'required|max_length[120]',
        'email'       => 'permit_empty|max_length[191]|valid_email',
        'phone'       => 'permit_empty|max_length[30]',
        'source'      => 'permit_empty|in_list[Website,Referral,Walk-in,Phone,Other]',
        'status'      => 'required|in_list[new,contacted,qualified,won,lost]',
        'assigned_to' => 'permit_empty|is_natural_no_zero',
        'notes'       => 'permit_empty',
        'created_by'  => 'required|is_natural_no_zero',
    ];

    protected $beforeInsert = ['normalizeNullableFields'];
    protected $beforeUpdate = ['normalizeNullableFields'];

    /**
     * Store blank optional fields as NULL instead of empty strings.
     */
    protected function normalizeNullableFields(array $data): array
    {
        foreach (['email', 'phone', 'source', 'notes'] as $field) {
            if (array_key_exists($field, $data['data'])) {
                $value = is_string($data['data'][$field]) ? trim($data['data'][$field]) : $data['data'][$field];
                $data['data'][$field] = $value === '' ? null : $value;
            }
        }

        if (array_key_exists('assigned_to', $data['data'])) {
            $data['data']['assigned_to'] = empty($data['data']['assigned_to'])
                ? null
                : (int) $data['data']['assigned_to'];
        }

        return $data;
    }

    /**
     * Apply search/status/assignee filters to a model or query builder.
     *
     * @param mixed $builder LeadModel or BaseBuilder for the leads table
     * @param array{q?:string,status?:string,assigned_to?:string} $filters
     * @return mixed
     */
    public function applyFilters($builder, array $filters)
    {
        $search = trim((string) ($filters['q'] ?? ''));

        if ($search !== '') {
            $builder->groupStart()
                ->like('leads.name', $search)
                ->orLike('leads.email', $search)
                ->orLike('leads.phone', $search)
                ->groupEnd();
        }

        $status = (string) ($filters['status'] ?? '');

        if (in_array($status, self::STATUSES, true)) {
            $builder->where('leads.status', $status);
        }

        $assignedTo = (string) ($filters['assigned_to'] ?? '');

        if ($assignedTo === 'unassigned') {
            $builder->where('leads.assigned_to', null);
        } elseif (ctype_digit($assignedTo) && (int) $assignedTo > 0) {
            $builder->where('leads.assigned_to', (int) $assignedTo);
        }

        return $builder;
    }

    /**
     * Paginated lead list with assignee/creator names.
     *
     * @param array{q?:string,status?:string,assigned_to?:string} $filters
     * @return list<array<string, mixed>>
     */
    public function paginateFiltered(array $filters, int $perPage = 20): array
    {
        $builder = $this->select('leads.*, assignee.name AS assigned_to_name, creator.name AS created_by_name')
            ->join('users AS assignee', 'assignee.id = leads.assigned_to', 'left')
            ->join('users AS creator', 'creator.id = leads.created_by', 'left');

        $this->applyFilters($builder, $filters);

        return $builder->orderBy('leads.created_at', 'DESC')
            ->orderBy('leads.id', 'DESC')
            ->paginate($perPage);
    }

    /**
     * Filtered rows for CSV export, newest first.
     *
     * @param array{q?:string,status?:string,assigned_to?:string} $filters
     * @return list<array<string, mixed>>
     */
    public function exportRows(array $filters, int $limit = 5000): array
    {
        $builder = $this->db->table('leads')
            ->select('leads.id, leads.name, leads.email, leads.phone, leads.source, leads.status, assignee.name AS assigned_to_name, leads.created_at, leads.updated_at')
            ->join('users AS assignee', 'assignee.id = leads.assigned_to', 'left');

        $this->applyFilters($builder, $filters);

        return $builder->orderBy('leads.created_at', 'DESC')
            ->orderBy('leads.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * One lead with assignee/creator names, or null.
     */
    public function findWithNames(int $id): ?array
    {
        $lead = $this->select('leads.*, assignee.name AS assigned_to_name, creator.name AS created_by_name')
            ->join('users AS assignee', 'assignee.id = leads.assigned_to', 'left')
            ->join('users AS creator', 'creator.id = leads.created_by', 'left')
            ->where('leads.id', $id)
            ->first();

        return $lead ?: null;
    }

    /**
     * Real lead counts for the dashboard.
     *
     * @return array{total:int,new:int,won:int,by_status:array<string,int>}
     */
    public function dashboardStats(): array
    {
        $byStatus = array_fill_keys(self::STATUSES, 0);

        $rows = $this->db->table($this->table)
            ->select('status, COUNT(*) AS total')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $total = 0;

        foreach ($rows as $row) {
            $count = (int) $row['total'];
            $total += $count;

            if (array_key_exists($row['status'], $byStatus)) {
                $byStatus[$row['status']] = $count;
            }
        }

        return [
            'total'     => $total,
            'new'       => $byStatus['new'],
            'won'       => $byStatus['won'],
            'by_status' => $byStatus,
        ];
    }
}
