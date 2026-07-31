<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\NavigationItemModel;

class Navigation extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'navigation',
            'title' => 'Navigation',
            'entity' => 'navigation item',
            'permission' => 'admin.navigation.manage',
            'model' => NavigationItemModel::class,
            'redirect' => 'admin/navigation',
            'fields' => [
                ['name' => 'menu_location', 'label' => 'Menu Location', 'type' => 'select', 'options' => cms_config()->navigationLocations, 'rules' => 'required|max_length[50]'],
                ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'rules' => 'required|max_length[255]'],
                ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]'],
                ['name' => 'route_name', 'label' => 'Route Name', 'type' => 'text', 'rules' => 'permit_empty|max_length[190]'],
                ['name' => 'parent_id', 'label' => 'Parent ID', 'type' => 'number', 'rules' => 'permit_empty|is_natural'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'permit_empty|is_natural', 'default' => 0],
                ['name' => 'is_visible', 'label' => 'Visible', 'type' => 'checkbox', 'rules' => 'permit_empty', 'default' => 1],
            ],
            'listFields' => [
                ['name' => 'menu_location', 'label' => 'Location'],
                ['name' => 'label', 'label' => 'Label'],
                ['name' => 'sort_order', 'label' => 'Order'],
                ['name' => 'is_visible', 'label' => 'Visible'],
            ],
        ];
    }
}
