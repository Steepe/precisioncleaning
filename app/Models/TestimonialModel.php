<?php

declare(strict_types=1);

namespace App\Models;

class TestimonialModel extends CmsModel
{
    protected $table = 'cms_testimonials';

    protected $allowedFields = [
        'customer_name',
        'company_name',
        'rating',
        'quote',
        'image_id',
        'is_featured',
        'is_active',
        'sort_order',
        'updated_by',
    ];
}
