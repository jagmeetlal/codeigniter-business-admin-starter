<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table            = 'password_resets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'user_id',
        'token_hash',
        'expires_at',
        'used_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Find a reset record by the SHA-256 hash of the plain token.
     * Only the hash is ever stored in the database.
     */
    public function findByToken(string $plainToken): ?array
    {
        $record = $this->where('token_hash', hash('sha256', $plainToken))->first();

        return $record ?: null;
    }

    /**
     * A reset record is usable only once and only before it expires.
     */
    public function isUsable(?array $record): bool
    {
        return $record !== null
            && empty($record['used_at'])
            && strtotime((string) $record['expires_at']) > time();
    }
}
