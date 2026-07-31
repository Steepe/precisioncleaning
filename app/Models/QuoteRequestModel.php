<?php

declare(strict_types=1);

namespace App\Models;

class QuoteRequestModel extends CmsModel
{
    protected $table = 'cms_quote_requests';

    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'postcode',
        'service_id',
        'property_type',
        'preferred_date',
        'message',
        'status',
        'source_url',
        'ip_address',
        'user_agent',
        'updated_by',
    ];
}
