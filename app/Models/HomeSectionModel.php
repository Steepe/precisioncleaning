<?php

declare(strict_types=1);

namespace App\Models;

class HomeSectionModel extends CmsModel
{
    protected $table = 'cms_home_sections';

    protected $allowedFields = [
        'section_key',
        'heading',
        'subheading',
        'body',
        'image_id',
        'cta_label',
        'cta_url',
        'is_enabled',
        'sort_order',
        'updated_by',
    ];
}
