<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Creates clearly-labelled demo leads so the CRM can be explored
 * immediately after setup.
 *
 * DEMO ONLY: every lead name starts with "Demo". The seeder only
 * runs when the leads table is empty, so it never duplicates demo
 * data or touches real leads. Delete the demo leads before any
 * production use.
 */
class DemoLeadsSeeder extends Seeder
{
    public function run(): void
    {
        $existing = $this->db->table('leads')->countAllResults();

        if ($existing > 0) {
            echo "Leads already exist ({$existing}), skipping demo leads.\n";

            return;
        }

        $admin = $this->db->table('users')->where('email', 'admin@example.com')->get()->getRowArray();
        $staff = $this->db->table('users')->where('email', 'staff@example.com')->get()->getRowArray();

        if ($admin === null) {
            echo "Demo admin not found, skipping demo leads. Run DemoUsersSeeder first.\n";

            return;
        }

        $adminId = (int) $admin['id'];
        $staffId = $staff !== null ? (int) $staff['id'] : $adminId;
        $now     = date('Y-m-d H:i:s');

        $demoLeads = [
            [
                'name'        => 'Demo Lead — Priya Sharma',
                'email'       => 'priya.demo@example.com',
                'phone'       => '416-555-0101',
                'source'      => 'Website',
                'status'      => 'new',
                'assigned_to' => $staffId,
                'notes'       => 'Demo lead. Asked about pricing through the website form.',
                'created_by'  => $adminId,
            ],
            [
                'name'        => 'Demo Lead — Marcus Lee',
                'email'       => 'marcus.demo@example.com',
                'phone'       => '647-555-0102',
                'source'      => 'Referral',
                'status'      => 'contacted',
                'assigned_to' => $staffId,
                'notes'       => 'Demo lead. Referred by an existing customer.',
                'created_by'  => $adminId,
            ],
            [
                'name'        => 'Demo Lead — Sofia Garcia',
                'email'       => 'sofia.demo@example.com',
                'phone'       => '437-555-0103',
                'source'      => 'Walk-in',
                'status'      => 'qualified',
                'assigned_to' => $adminId,
                'notes'       => 'Demo lead. Visited in person, budget confirmed.',
                'created_by'  => $staffId,
            ],
            [
                'name'        => 'Demo Lead — James O\'Brien',
                'email'       => 'james.demo@example.com',
                'phone'       => '905-555-0104',
                'source'      => 'Phone',
                'status'      => 'won',
                'assigned_to' => $staffId,
                'notes'       => 'Demo lead. Signed up after the follow-up call.',
                'created_by'  => $adminId,
            ],
            [
                'name'        => 'Demo Lead — Aisha Khan',
                'email'       => 'aisha.demo@example.com',
                'phone'       => null,
                'source'      => 'Website',
                'status'      => 'lost',
                'assigned_to' => null,
                'notes'       => 'Demo lead. Chose a competitor on price.',
                'created_by'  => $adminId,
            ],
            [
                'name'        => 'Demo Lead — Tom Becker',
                'email'       => null,
                'phone'       => '416-555-0106',
                'source'      => 'Other',
                'status'      => 'new',
                'assigned_to' => null,
                'notes'       => 'Demo lead. Met at a local business event.',
                'created_by'  => $staffId,
            ],
        ];

        $leadIds = [];

        foreach ($demoLeads as $demoLead) {
            $demoLead['created_at'] = $now;
            $demoLead['updated_at'] = $now;

            $this->db->table('leads')->insert($demoLead);
            $leadIds[] = (int) $this->db->insertID();
        }

        $demoNotes = [
            [
                'lead_id' => $leadIds[1],
                'user_id' => $staffId,
                'note'    => 'Demo note: called Marcus, left a voicemail. Follow up tomorrow.',
            ],
            [
                'lead_id' => $leadIds[2],
                'user_id' => $adminId,
                'note'    => 'Demo note: Sofia confirmed budget and timeline. Send the proposal this week.',
            ],
        ];

        foreach ($demoNotes as $demoNote) {
            $demoNote['created_at'] = $now;
            $this->db->table('lead_notes')->insert($demoNote);
        }

        echo 'Demo leads created: ' . count($demoLeads) . " leads, " . count($demoNotes) . " notes (demo data — delete before production).\n";
    }
}
