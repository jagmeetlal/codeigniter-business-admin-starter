<?php

namespace App\Models;

use CodeIgniter\Model;

class LeadNoteModel extends Model
{
    protected $table            = 'lead_notes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'lead_id',
        'user_id',
        'note',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'lead_id' => 'required|is_natural_no_zero',
        'user_id' => 'required|is_natural_no_zero',
        'note'    => 'required|max_length[2000]',
    ];

    /**
     * Notes for one lead, newest first, with author names.
     *
     * @return list<array<string, mixed>>
     */
    public function forLead(int $leadId): array
    {
        return $this->select('lead_notes.*, users.name AS user_name')
            ->join('users', 'users.id = lead_notes.user_id', 'left')
            ->where('lead_notes.lead_id', $leadId)
            ->orderBy('lead_notes.created_at', 'DESC')
            ->orderBy('lead_notes.id', 'DESC')
            ->findAll();
    }
}
