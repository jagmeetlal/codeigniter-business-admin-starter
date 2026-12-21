<?php

namespace App\Models;

use CodeIgniter\Model;
use Throwable;

/**
 * Key/value business settings stored in the database.
 *
 * Reads are cached for the current request so the layout, nav and
 * page titles can ask for the business name without extra queries.
 */
class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'key',
        'value',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id'    => 'permit_empty|is_natural_no_zero',
        'key'   => 'required|max_length[100]|is_unique[settings.key,id,{id}]',
        'value' => 'permit_empty',
    ];

    /** @var array<string, string|null>|null */
    private static ?array $cache = null;

    /**
     * Default settings created by the seeder.
     *
     * @var array<string, string>
     */
    public const DEFAULTS = [
        'business_name'    => 'Business Admin Starter',
        'business_email'   => '',
        'business_phone'   => '',
        'business_address' => '',
        'timezone'         => 'America/Toronto',
        'currency'         => 'CAD',
    ];

    /**
     * All settings as key => value, merged over the defaults so
     * missing rows (for example before seeding) still give a
     * sensible value. Never throws: before the settings migration
     * has run, the defaults are returned.
     *
     * @return array<string, string>
     */
    public function getAllSettings(): array
    {
        if (self::$cache !== null) {
            return array_merge(self::DEFAULTS, self::$cache);
        }

        $values = [];

        try {
            foreach ($this->findAll() as $row) {
                $values[(string) $row['key']] = $row['value'] === null ? '' : (string) $row['value'];
            }
        } catch (Throwable) {
            // Settings table not migrated yet — defaults only.
            $values = [];
        }

        self::$cache = $values;

        return array_merge(self::DEFAULTS, $values);
    }

    public function getValue(string $key, ?string $default = null): ?string
    {
        $settings = $this->getAllSettings();

        return $settings[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /**
     * Insert or update one setting.
     */
    public function setValue(string $key, ?string $value): bool
    {
        $existing = $this->where('key', $key)->first();

        if ($existing === null) {
            $saved = $this->insert(['key' => $key, 'value' => $value]);
        } else {
            $saved = $this->update((int) $existing['id'], [
                'id'    => (int) $existing['id'],
                'key'   => $key,
                'value' => $value,
            ]);
        }

        if ($saved !== false) {
            self::$cache = null;
        }

        return $saved !== false;
    }

    /**
     * Save several settings at once.
     *
     * @param array<string, string> $values
     */
    public function setValues(array $values): bool
    {
        foreach ($values as $key => $value) {
            if (! $this->setValue((string) $key, (string) $value)) {
                return false;
            }
        }

        return true;
    }
}
