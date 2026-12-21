<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Creates ONE demo admin account so you can sign in after setup.
 *
 * DEMO ONLY — email: admin@example.com / password: admin123
 *
 * Change the password or delete this account before any production use.
 * Never deploy a site where this demo login still works.
 */
class DemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@example.com';

        $existing = $this->db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($existing !== null) {
            echo "Demo admin already exists ({$email}), skipping.\n";

            return;
        }

        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'name'          => 'Demo Admin',
            'email'         => $email,
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'status'        => 'active',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        echo "Demo admin created: {$email} (demo password: admin123 — change before production).\n";
    }
}
