<?php

declare(strict_types=1);

namespace App\Models;

class ServiceAreaModel extends CmsModel
{
    protected $table = 'cms_service_areas';

    protected $allowedFields = [
        'title',
        'slug',
        'summary',
        'city',
        'state',
        'postcode',
        'body',
        'image_id',
        'is_active',
        'sort_order',
        'updated_by',
    ];
}
