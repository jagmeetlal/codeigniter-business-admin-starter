<?php

namespace App\Database\Seeds;

use App\Models\SettingModel;
use CodeIgniter\Database\Seeder;

/**
 * Creates the default business settings if they do not exist yet.
 * Existing values are never overwritten, so re-running the seeder
 * after an admin edits settings is safe.
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        foreach (SettingModel::DEFAULTS as $key => $value) {
            $existing = $this->db->table('settings')
                ->where('key', $key)
                ->get()
                ->getRowArray();

            if ($existing !== null) {
                echo "Setting already exists ({$key}), skipping.\n";
                continue;
            }

            $this->db->table('settings')->insert([
                'key'        => $key,
                'value'      => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            echo "Setting created: {$key}\n";
        }
    }
}
