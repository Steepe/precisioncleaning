<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\HomeSectionModel;
use App\Models\MediaAssetModel;

class Homepage extends AdminController
{
    public function index()
    {
        $this->requirePermission('admin.homepage.manage');

        $sections = model(HomeSectionModel::class)->orderBy('sort_order', 'ASC')->findAll();

        return $this->render('admin/homepage/form', [
            'sections' => $sections ?: [$this->emptySection()],
            'mediaAssets' => model(MediaAssetModel::class)->orderBy('created_at', 'DESC')->findAll(),
            'action' => site_url('admin/homepage/update'),
        ], 'Homepage');
    }

    public function update()
    {
        $this->requirePermission('admin.homepage.manage');

        $sectionModel = model(HomeSectionModel::class);
        $sectionModel->truncate();

        foreach ((array) $this->request->getPost('sections') as $row) {
            if (! is_array($row)) {
                continue;
            }

            $sectionKey = trim((string) ($row['section_key'] ?? 'text-block'));
            if (! array_key_exists($sectionKey, cms_config()->sectionTypes)) {
                $sectionKey = 'text-block';
            }

            $sectionModel->insert([
                'section_key' => $sectionKey,
                'heading' => trim((string) ($row['heading'] ?? '')),
                'subheading' => trim((string) ($row['subheading'] ?? '')),
                'body' => service('richTextSanitizer')->sanitize((string) ($row['body'] ?? '')),
                'image_id' => $row['image_id'] ?? null,
                'cta_label' => trim((string) ($row['cta_label'] ?? '')),
                'cta_url' => trim((string) ($row['cta_url'] ?? '')),
                'is_enabled' => ! empty($row['is_enabled']) ? 1 : 0,
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'updated_by' => auth()->id(),
            ]);
        }

        service('auditLogger')->record('Homepage', 'cms_home_sections', null, 'updated', [], (array) $this->request->getPost());

        return redirect()->to(site_url('admin/homepage'))->with('success', 'Homepage updated.');
    }

    protected function emptySection(): array
    {
        return [
            'section_key' => 'hero',
            'heading' => '',
            'subheading' => '',
            'body' => '',
            'image_id' => '',
            'cta_label' => '',
            'cta_url' => '',
            'is_enabled' => 1,
            'sort_order' => 0,
        ];
    }
}
