<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call('DemoUsersSeeder');
        $this->call('SettingsSeeder');
        $this->call('DemoLeadsSeeder');
    }
}
