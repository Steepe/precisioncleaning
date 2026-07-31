<?php

declare(strict_types=1);

namespace App\Models;

class FaqModel extends CmsModel
{
    protected $table = 'cms_faqs';

    protected $allowedFields = [
        'question',
        'answer',
        'category',
        'is_featured',
        'is_active',
        'sort_order',
        'updated_by',
    ];
}
