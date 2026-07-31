<?php

declare(strict_types=1);

namespace App\Models;

class PageSectionModel extends CmsModel
{
    protected $table = 'cms_page_sections';

    protected $allowedFields = [
        'page_id',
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
