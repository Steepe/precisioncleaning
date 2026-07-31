<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\SiteSettingModel;

class SiteSettings extends AdminController
{
    /**
     * @return array<string, array<string, string>>
     */
    protected function definitions(): array
    {
        return [
            'site.name' => ['label' => 'Site Name', 'type' => 'text', 'group' => 'general'],
            'site.footer_tagline' => ['label' => 'Footer Tagline', 'type' => 'text', 'group' => 'general'],
            'contact.email' => ['label' => 'Contact Email', 'type' => 'text', 'group' => 'contact'],
            'contact.phone' => ['label' => 'Contact Phone', 'type' => 'text', 'group' => 'contact'],
            'contact.address' => ['label' => 'Contact Address', 'type' => 'textarea', 'group' => 'contact'],
            'contact.hours' => ['label' => 'Business Hours', 'type' => 'textarea', 'group' => 'contact'],
        ];
    }

    public function index()
    {
        $this->requirePermission('admin.settings.manage');

        $model = model(SiteSettingModel::class);
        $values = [];
        foreach (array_keys($this->definitions()) as $key) {
            $values[$key] = $model->getValue($key, '');
        }

        return $this->render('admin/settings/form', [
            'definitions' => $this->definitions(),
            'values'      => $values,
            'action'      => site_url('admin/site-settings/update'),
            'title'       => 'Site Settings',
        ], 'Site Settings');
    }

    public function update()
    {
        $this->requirePermission('admin.settings.manage');

        $model = model(SiteSettingModel::class);
        foreach ($this->definitions() as $key => $definition) {
            $value = $this->request->getPost($key);
            $type = $definition['type'] ?? 'text';
            if ($type === 'textarea') {
                $value = trim((string) $value);
            } else {
                $value = trim((string) $value);
            }

            $model->setValue($key, $value, 'text');
        }

        service('auditLogger')->record('Site Settings', 'site_settings', null, 'updated', [], $this->request->getPost());

        return redirect()->to(site_url('admin/site-settings'))->with('success', 'Site settings updated.');
    }
}
