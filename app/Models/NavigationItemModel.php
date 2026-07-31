<?php

declare(strict_types=1);

namespace App\Models;

class NavigationItemModel extends CmsModel
{
    protected $table = 'cms_navigation_items';

    protected $allowedFields = [
        'menu_location',
        'label',
        'url',
        'route_name',
        'parent_id',
        'sort_order',
        'is_visible',
        'updated_by',
    ];
}
