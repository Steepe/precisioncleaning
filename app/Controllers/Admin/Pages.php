<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\MediaAssetModel;
use App\Models\PageModel;
use App\Models\PageSectionModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends AdminController
{
    public function index()
    {
        $this->requirePermission('admin.pages.manage');

        $pages = model(PageModel::class)->orderBy('sort_order', 'ASC')->findAll();

        return $this->render('admin/pages/index', [
            'pages' => $pages,
        ], 'Pages');
    }

    public function create()
    {
        $this->requirePermission('admin.pages.manage');

        return $this->render('admin/pages/form', [
            'record'       => [],
            'sections'     => [$this->emptySection()],
            'mediaAssets'  => model(MediaAssetModel::class)->orderBy('created_at', 'DESC')->findAll(),
            'mode'         => 'create',
            'action'       => site_url('admin/pages/store'),
        ], 'Create Page');
    }

    public function store()
    {
        $this->requirePermission('admin.pages.manage');

        if (! $this->validate($this->pageRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(PageModel::class);
        $payload = $this->pagePayload();
        $payload['updated_by'] = auth()->id();
        $id = $model->insert($payload, true);

        $this->saveSections($id);
        service('auditLogger')->record('Pages', 'cms_pages', $id, 'created', [], $payload);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Page created.');
    }

    public function edit(int $id)
    {
        $this->requirePermission('admin.pages.manage');

        $record = model(PageModel::class)->find($id);
        if (! $record) {
            throw PageNotFoundException::forPageNotFound();
        }

        $sections = model(PageSectionModel::class)
            ->where('page_id', $id)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $this->render('admin/pages/form', [
            'record'      => $record,
            'sections'    => $sections ?: [$this->emptySection()],
            'mediaAssets' => model(MediaAssetModel::class)->orderBy('created_at', 'DESC')->findAll(),
            'mode'        => 'edit',
            'action'      => site_url('admin/pages/' . $id . '/update'),
        ], 'Edit Page');
    }

    public function update(int $id)
    {
        $this->requirePermission('admin.pages.manage');

        $record = model(PageModel::class)->find($id);
        if (! $record) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $this->validate($this->pageRules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->pagePayload($record);
        $payload['updated_by'] = auth()->id();
        model(PageModel::class)->update($id, $payload);

        $this->saveSections($id);
        service('auditLogger')->record('Pages', 'cms_pages', $id, 'updated', $record, $payload);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Page updated.');
    }

    public function delete(int $id)
    {
        $this->requirePermission('admin.pages.manage');

        $record = model(PageModel::class)->find($id);
        if ($record) {
            model(PageSectionModel::class)->where('page_id', $id)->delete();
            model(PageModel::class)->delete($id);
            service('auditLogger')->record('Pages', 'cms_pages', $id, 'deleted', $record, []);
        }

        return redirect()->to(site_url('admin/pages'))->with('success', 'Page deleted.');
    }

    protected function pageRules(?int $id = null): array
    {
        return [
            'title' => 'required|max_length[255]',
            'slug' => 'required|max_length[190]',
            'summary' => 'permit_empty|max_length[1000]',
            'body' => 'permit_empty',
            'layout_variant' => 'permit_empty|max_length[50]',
            'seo_title' => 'permit_empty|max_length[255]',
            'seo_description' => 'permit_empty|max_length[255]',
            'seo_robots' => 'permit_empty|max_length[50]',
            'sort_order' => 'permit_empty|is_natural',
            'is_active' => 'permit_empty',
        ];
    }

    protected function pagePayload(?array $existing = null): array
    {
        return [
            'title' => trim((string) $this->request->getPost('title')),
            'slug' => cms_slug((string) $this->request->getPost('slug')),
            'summary' => trim((string) $this->request->getPost('summary')),
            'body' => service('richTextSanitizer')->sanitize((string) $this->request->getPost('body')),
            'hero_image_id' => $this->request->getPost('hero_image_id') ?: null,
            'layout_variant' => trim((string) $this->request->getPost('layout_variant')),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) ($this->request->getPost('sort_order') ?: 0),
            'seo_title' => trim((string) $this->request->getPost('seo_title')),
            'seo_description' => trim((string) $this->request->getPost('seo_description')),
            'seo_robots' => trim((string) $this->request->getPost('seo_robots')),
        ];
    }

    protected function emptySection(): array
    {
        return [
            'section_key' => 'text-block',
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

    protected function saveSections(int $pageId): void
    {
        $sectionRows = (array) $this->request->getPost('sections');
        $sectionModel = model(PageSectionModel::class);
        $sectionModel->where('page_id', $pageId)->delete();

        foreach ($sectionRows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $sectionKey = trim((string) ($row['section_key'] ?? 'text-block'));
            if (! array_key_exists($sectionKey, cms_config()->sectionTypes)) {
                $sectionKey = 'text-block';
            }

            $sectionModel->insert([
                'page_id' => $pageId,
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
    }
}
