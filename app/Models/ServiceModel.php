<?php

declare(strict_types=1);

namespace App\Models;

class ServiceModel extends CmsModel
{
    protected $table = 'cms_services';

    protected $allowedFields = [
        'title',
        'slug',
        'summary',
        'body',
        'icon_slug',
        'image_id',
        'price_label',
        'is_featured',
        'is_active',
        'sort_order',
        'seo_title',
        'seo_description',
        'updated_by',
    ];
}
