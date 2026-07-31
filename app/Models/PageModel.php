<?php

declare(strict_types=1);

namespace App\Models;

class PageModel extends CmsModel
{
    protected $table = 'cms_pages';

    protected $allowedFields = [
        'title',
        'slug',
        'summary',
        'body',
        'hero_image_id',
        'layout_variant',
        'is_active',
        'sort_order',
        'seo_title',
        'seo_description',
        'seo_robots',
        'updated_by',
    ];
}
