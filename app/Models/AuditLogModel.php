<?php

declare(strict_types=1);

namespace App\Models;

class AuditLogModel extends CmsModel
{
    protected $table = 'cms_audit_logs';

    protected $useTimestamps = false;
    protected $allowedFields = [
        'actor_id',
        'actor_email',
        'module',
        'entity_type',
        'entity_id',
        'action',
        'before_data',
        'after_data',
        'ip_address',
        'user_agent',
    ];
}
