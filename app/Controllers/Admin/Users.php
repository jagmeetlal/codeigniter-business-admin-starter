<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Admin-only user management.
 *
 * Access is enforced by the auth + admin route filters; this
 * controller additionally guards against an admin locking the
 * site out of admin access.
 */
class Users extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));

        return view('admin/users/index', [
            'title'   => 'Users',
            'user'    => $this->currentUser(),
            'users'   => $this->users->searchUsers($search),
            'search'  => $search,
            'success' => session()->getFlashdata('success'),
            'error'   => session()->getFlashdata('error'),
        ]);
    }

    public function new(): string
    {
        return view('admin/users/form', [
            'title'      => 'New user',
            'user'       => $this->currentUser(),
            'targetUser' => null,
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|max_length[100]',
            'email'            => 'required|max_length[191]|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[admin,staff,customer]',
            'status'           => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $saved = $this->users->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => (string) $this->request->getPost('role'),
            'status'        => (string) $this->request->getPost('status'),
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->users->errors());
        }

        return redirect()->to('/admin/users')
            ->with('success', 'User created.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $targetUser = $this->users->find($id);

        if ($targetUser === null) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }

        return view('admin/users/form', [
            'title'      => 'Edit user',
            'user'       => $this->currentUser(),
            'targetUser' => $targetUser,
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $targetUser = $this->users->find($id);

        if ($targetUser === null) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }

        $password = (string) $this->request->getPost('password');

        $rules = [
            'name'   => 'required|max_length[100]',
            'email'  => 'required|max_length[191]|valid_email|is_unique[users.email,id,' . $id . ']',
            'role'   => 'required|in_list[admin,staff,customer]',
            'status' => 'required|in_list[active,inactive]',
        ];

        // Password reset is optional on edit; validate only if given.
        if ($password !== '') {
            $rules['password']         = 'min_length[8]|max_length[255]';
            $rules['password_confirm'] = 'required|matches[password]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $newRole   = (string) $this->request->getPost('role');
        $newStatus = (string) $this->request->getPost('status');

        $guardError = $this->guardAgainstAdminLockout($targetUser, $newRole, $newStatus);

        if ($guardError !== null) {
            return redirect()->back()
                ->withInput()
                ->with('errors', [$guardError]);
        }

        $data = [
            // id is needed so the model's is_unique email rule can
            // exclude this user's own row.
            'id'     => $id,
            'name'   => trim((string) $this->request->getPost('name')),
            'email'  => strtolower(trim((string) $this->request->getPost('email'))),
            'role'   => $newRole,
            'status' => $newStatus,
        ];

        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $saved = $this->users->update($id, $data);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->users->errors());
        }

        return redirect()->to('/admin/users')
            ->with('success', 'User updated.');
    }

    public function deactivate(int $id): RedirectResponse
    {
        $targetUser = $this->users->find($id);

        if ($targetUser === null) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }

        $guardError = $this->guardAgainstAdminLockout($targetUser, $targetUser['role'], 'inactive');

        if ($guardError !== null) {
            return redirect()->to('/admin/users')
                ->with('error', $guardError);
        }

        $this->users->update($id, ['status' => 'inactive']);

        return redirect()->to('/admin/users')
            ->with('success', 'User deactivated. They can no longer sign in.');
    }

    public function activate(int $id): RedirectResponse
    {
        $targetUser = $this->users->find($id);

        if ($targetUser === null) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }

        $this->users->update($id, ['status' => 'active']);

        return redirect()->to('/admin/users')
            ->with('success', 'User activated.');
    }

    /**
     * Prevent an admin from locking the site out of admin access:
     * - an admin cannot demote or deactivate themselves;
     * - the last active admin cannot be demoted or deactivated.
     */
    private function guardAgainstAdminLockout(array $targetUser, string $newRole, string $newStatus): ?string
    {
        $removesAdminAccess = $targetUser['role'] === 'admin'
            && $targetUser['status'] === 'active'
            && ($newRole !== 'admin' || $newStatus !== 'active');

        if (! $removesAdminAccess) {
            return null;
        }

        if ((int) $targetUser['id'] === (int) session()->get('user_id')) {
            return 'You cannot demote or deactivate your own admin account.';
        }

        if ($this->users->countActiveAdmins((int) $targetUser['id']) === 0) {
            return 'This is the last active admin. Promote another admin before demoting or deactivating this account.';
        }

        return null;
    }

    private function currentUser(): ?array
    {
        return $this->users->find((int) session()->get('user_id'));
    }
}
