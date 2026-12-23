<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ServiceAreaModel;

class ServiceAreas extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'service-areas',
            'title' => 'Service Areas',
            'entity' => 'service area',
            'permission' => 'admin.serviceareas.manage',
            'model' => ServiceAreaModel::class,
            'redirect' => 'admin/service-areas',
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|max_length[255]'],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'slug', 'source' => 'title', 'rules' => 'required|max_length[190]'],
                ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[1000]', 'width' => 'col-12'],
                ['name' => 'image_id', 'label' => 'Featured Image', 'type' => 'image', 'rules' => 'permit_empty|is_natural', 'width' => 'col-12'],
                ['name' => 'city', 'label' => 'City', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]'],
                ['name' => 'state', 'label' => 'State', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]'],
                ['name' => 'postcode', 'label' => 'Postcode', 'type' => 'text', 'rules' => 'permit_empty|max_length[20]'],
                ['name' => 'body', 'label' => 'Body', 'type' => 'richtext', 'rules' => 'permit_empty'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'permit_empty|is_natural', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 1],
            ],
            'listFields' => [
                ['name' => 'title', 'label' => 'Title'],
                ['name' => 'city', 'label' => 'City'],
                ['name' => 'state', 'label' => 'State'],
                ['name' => 'is_active', 'label' => 'Active'],
            ],
        ];
    }
}
