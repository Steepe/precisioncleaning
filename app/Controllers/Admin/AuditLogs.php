<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\AuditLogModel;

class AuditLogs extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'audit-logs',
            'title' => 'Audit Logs',
            'entity' => 'audit log',
            'permission' => 'admin.audit.read',
            'model' => AuditLogModel::class,
            'redirect' => 'admin/audit-logs',
            'readOnly' => true,
            'fields' => [],
            'listFields' => [
                ['name' => 'module', 'label' => 'Module'],
                ['name' => 'entity_type', 'label' => 'Entity'],
                ['name' => 'action', 'label' => 'Action'],
                ['name' => 'created_at', 'label' => 'Date'],
            ],
        ];
    }
}
