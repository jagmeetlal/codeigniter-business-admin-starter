<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Creates demo accounts for each role so role behaviour can be tested.
 *
 * DEMO ONLY:
 *   admin@example.com    / admin123    (admin)
 *   staff@example.com    / staff123    (staff)
 *   customer@example.com / customer123 (customer)
 *
 * Change these passwords or delete these accounts before any
 * production use. Never deploy a site where these logins still work.
 */
class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $demoUsers = [
            ['name' => 'Demo Admin', 'email' => 'admin@example.com', 'password' => 'admin123', 'role' => 'admin'],
            ['name' => 'Demo Staff', 'email' => 'staff@example.com', 'password' => 'staff123', 'role' => 'staff'],
            ['name' => 'Demo Customer', 'email' => 'customer@example.com', 'password' => 'customer123', 'role' => 'customer'],
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($demoUsers as $demoUser) {
            $existing = $this->db->table('users')
                ->where('email', $demoUser['email'])
                ->get()
                ->getRowArray();

            if ($existing !== null) {
                echo "Demo user already exists ({$demoUser['email']}), skipping.\n";
                continue;
            }

            $this->db->table('users')->insert([
                'name'          => $demoUser['name'],
                'email'         => $demoUser['email'],
                'password_hash' => password_hash($demoUser['password'], PASSWORD_DEFAULT),
                'role'          => $demoUser['role'],
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            echo "Demo {$demoUser['role']} created: {$demoUser['email']} (demo password: {$demoUser['password']} — change before production).\n";
        }
    }
}
