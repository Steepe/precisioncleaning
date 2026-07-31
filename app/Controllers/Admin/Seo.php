<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

class Seo extends SiteSettings
{
    protected function definitions(): array
    {
        return [
            'seo.description' => ['label' => 'Default Meta Description', 'type' => 'textarea', 'group' => 'seo'],
            'seo.robots' => ['label' => 'Default Robots', 'type' => 'text', 'group' => 'seo'],
            'seo.title_suffix' => ['label' => 'Title Suffix', 'type' => 'text', 'group' => 'seo'],
        ];
    }

    public function index()
    {
        $this->requirePermission('admin.seo.manage');
        return parent::index();
    }

    public function update()
    {
        $this->requirePermission('admin.seo.manage');
        return parent::update();
    }
}
