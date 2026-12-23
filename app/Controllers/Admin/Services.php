<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ServiceModel;

class Services extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'services',
            'title' => 'Services',
            'entity' => 'service',
            'permission' => 'admin.services.manage',
            'model' => ServiceModel::class,
            'redirect' => 'admin/services',
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|max_length[255]'],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'slug', 'source' => 'title', 'rules' => 'required|max_length[190]'],
                ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[1000]', 'width' => 'col-12'],
                ['name' => 'image_id', 'label' => 'Featured Image', 'type' => 'image', 'rules' => 'permit_empty|is_natural', 'width' => 'col-12', 'help' => 'Shown on the homepage service card and the service page.'],
                ['name' => 'body', 'label' => 'Body', 'type' => 'richtext', 'rules' => 'permit_empty'],
                ['name' => 'price_label', 'label' => 'Price Label', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]'],
                ['name' => 'seo_title', 'label' => 'SEO Title', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]', 'width' => 'col-12'],
                ['name' => 'seo_description', 'label' => 'SEO Description', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]', 'width' => 'col-12'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'permit_empty|is_natural', 'default' => 0],
                ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 1],
            ],
            'listFields' => [
                ['name' => 'title', 'label' => 'Title'],
                ['name' => 'slug', 'label' => 'Slug'],
                ['name' => 'is_active', 'label' => 'Active'],
                ['name' => 'sort_order', 'label' => 'Order'],
            ],
        ];
    }
}
