<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\AuditLogModel;

class AuditLogger
{
    public function record(
        string $module,
        string $entityType,
        int|string|null $entityId,
        string $action,
        array $before = [],
        array $after = [],
    ): void {
        $user = auth()->user();
        $request = service('request');

        model(AuditLogModel::class)->insert([
            'actor_id'    => $user?->id,
            'actor_email' => $user?->email ?? null,
            'module'      => $module,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'action'      => $action,
            'before_data' => $before === [] ? null : json_encode($before, JSON_THROW_ON_ERROR),
            'after_data'  => $after === [] ? null : json_encode($after, JSON_THROW_ON_ERROR),
            'ip_address'  => $request->getIPAddress() ?: null,
            'user_agent'  => (string) $request->getUserAgent(),
        ]);
    }
}
