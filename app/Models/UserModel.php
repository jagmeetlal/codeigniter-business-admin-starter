<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'name',
        'email',
        'password_hash',
        'role',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        // id rule is required so the {id} placeholder in the email
        // is_unique rule can be filled on update.
        'id'            => 'permit_empty|is_natural_no_zero',
        'name'          => 'required|max_length[100]',
        'email'         => 'required|max_length[191]|valid_email|is_unique[users.email,id,{id}]',
        'password_hash' => 'required|max_length[255]',
        'role'          => 'required|in_list[admin,staff,customer]',
        'status'        => 'required|in_list[active,inactive]',
    ];

    /**
     * Find a user by email address (case-insensitive on most databases).
     */
    public function findByEmail(string $email): ?array
    {
        $user = $this->where('email', strtolower(trim($email)))->first();

        return $user ?: null;
    }

    /**
     * Count active admins, optionally excluding one user.
     * Used to protect the last active admin from demotion/deactivation.
     */
    public function countActiveAdmins(?int $excludeUserId = null): int
    {
        $builder = $this->where('role', 'admin')->where('status', 'active');

        if ($excludeUserId !== null) {
            $builder->where('id !=', $excludeUserId);
        }

        return $builder->countAllResults();
    }

    /**
     * Real user counts for the dashboard. Every number comes
     * straight from the users table — no placeholder stats.
     *
     * @return array{total:int, active:int, inactive:int, admins:int, staff:int, customers:int, new_7_days:int, new_30_days:int}
     */
    public function dashboardStats(): array
    {
        $count = fn (callable $apply): int => $apply($this->db->table($this->table))->countAllResults();

        return [
            'total'       => $count(static fn ($b) => $b),
            'active'      => $count(static fn ($b) => $b->where('status', 'active')),
            'inactive'    => $count(static fn ($b) => $b->where('status', 'inactive')),
            'admins'      => $count(static fn ($b) => $b->where('role', 'admin')),
            'staff'       => $count(static fn ($b) => $b->where('role', 'staff')),
            'customers'   => $count(static fn ($b) => $b->where('role', 'customer')),
            'new_7_days'  => $count(static fn ($b) => $b->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))),
            'new_30_days' => $count(static fn ($b) => $b->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')))),
        ];
    }

    /**
     * Latest registered users for the dashboard.
     *
     * @return list<array<string, mixed>>
     */
    public function recentUsers(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    /**
     * List users for the admin screen, optionally filtered by a
     * search term matched against name and email.
     *
     * @return list<array<string, mixed>>
     */
    public function searchUsers(string $search = ''): array
    {
        $builder = $this->orderBy('id', 'ASC');

        if ($search !== '') {
            $builder->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }

        return $builder->findAll(100);
    }
}
