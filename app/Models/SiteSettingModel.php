<?php

declare(strict_types=1);

namespace App\Models;

class SiteSettingModel extends CmsModel
{
    protected $table = 'cms_site_settings';

    protected $allowedFields = [
        'setting_key',
        'setting_value',
        'value_type',
        'updated_by',
    ];

    public function getValue(string $key, mixed $default = null): mixed
    {
        $row = $this->where('setting_key', $key)->first();

        if (! $row) {
            return $default;
        }

        return match ($row['value_type'] ?? 'text') {
            'json' => json_decode((string) $row['setting_value'], true, 512, JSON_THROW_ON_ERROR),
            'bool' => filter_var($row['setting_value'], FILTER_VALIDATE_BOOL),
            'int' => (int) $row['setting_value'],
            'float' => (float) $row['setting_value'],
            default => $row['setting_value'],
        };
    }

    public function setValue(string $key, mixed $value, string $type = 'text'): bool
    {
        $payload = [
            'setting_key'   => $key,
            'setting_value' => is_array($value) ? json_encode($value, JSON_THROW_ON_ERROR) : (string) $value,
            'value_type'    => $type,
        ];

        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            return (bool) $this->update($existing['id'], $payload);
        }

        return (bool) $this->insert($payload);
    }
}
