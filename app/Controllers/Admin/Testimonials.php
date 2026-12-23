<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\TestimonialModel;

class Testimonials extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'testimonials',
            'title' => 'Testimonials',
            'entity' => 'testimonial',
            'permission' => 'admin.testimonials.manage',
            'model' => TestimonialModel::class,
            'redirect' => 'admin/testimonials',
            'fields' => [
                ['name' => 'customer_name', 'label' => 'Customer Name', 'type' => 'text', 'rules' => 'required|max_length[255]'],
                ['name' => 'company_name', 'label' => 'Company Name', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]'],
                ['name' => 'rating', 'label' => 'Rating', 'type' => 'number', 'rules' => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]', 'default' => 5],
                ['name' => 'quote', 'label' => 'Quote', 'type' => 'richtext', 'rules' => 'permit_empty', 'width' => 'col-12'],
                ['name' => 'image_id', 'label' => 'Photo', 'type' => 'image', 'rules' => 'permit_empty|is_natural', 'width' => 'col-12'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'permit_empty|is_natural', 'default' => 0],
                ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 1],
            ],
            'listFields' => [
                ['name' => 'customer_name', 'label' => 'Customer'],
                ['name' => 'company_name', 'label' => 'Company'],
                ['name' => 'rating', 'label' => 'Rating'],
                ['name' => 'is_active', 'label' => 'Active'],
            ],
        ];
    }
}
