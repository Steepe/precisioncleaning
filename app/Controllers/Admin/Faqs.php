<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\FaqModel;

class Faqs extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'faqs',
            'title' => 'FAQs',
            'entity' => 'faq',
            'permission' => 'admin.faqs.manage',
            'model' => FaqModel::class,
            'redirect' => 'admin/faqs',
            'fields' => [
                ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'rules' => 'required|max_length[255]', 'width' => 'col-12'],
                ['name' => 'answer', 'label' => 'Answer', 'type' => 'richtext', 'rules' => 'permit_empty', 'width' => 'col-12'],
                ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'rules' => 'permit_empty|max_length[100]'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'permit_empty|is_natural', 'default' => 0],
                ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 1],
            ],
            'listFields' => [
                ['name' => 'question', 'label' => 'Question'],
                ['name' => 'category', 'label' => 'Category'],
                ['name' => 'is_active', 'label' => 'Active'],
                ['name' => 'sort_order', 'label' => 'Order'],
            ],
        ];
    }
}
