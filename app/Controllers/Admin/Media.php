<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\MediaAssetModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Media extends AdminController
{
    public function index()
    {
        $this->requirePermission('admin.media.manage');

        $assets = model(MediaAssetModel::class)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->render('admin/media/index', [
            'assets' => $assets,
        ], 'Media');
    }

    public function upload()
    {
        $this->requirePermission('admin.media.manage');

        $rules = [
            'asset' => 'uploaded[asset]|max_size[asset,5120]|mime_in[asset,image/jpeg,image/png,image/webp]',
            'alt_text' => 'permit_empty|max_length[255]',
            'caption' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('asset');
        $meta = service('mediaLibrary')->ingestImage($file);
        $meta['alt_text'] = trim((string) $this->request->getPost('alt_text'));
        $meta['caption'] = trim((string) $this->request->getPost('caption'));
        $meta['uploaded_by'] = auth()->id();

        model(MediaAssetModel::class)->insert($meta);

        service('auditLogger')->record('Media', 'media_assets', null, 'created', [], $meta);

        return redirect()->to(site_url('admin/media'))->with('success', 'Media file uploaded.');
    }

    public function delete(int $id)
    {
        $this->requirePermission('admin.media.manage');

        $asset = model(MediaAssetModel::class)->find($id);
        if (! $asset) {
            throw PageNotFoundException::forPageNotFound();
        }

        $processedPath = WRITEPATH . ltrim($asset['storage_path'], DIRECTORY_SEPARATOR);
        $originalPath = str_replace('/processed/', '/original/', $processedPath);
        if (is_file($processedPath)) {
            @unlink($processedPath);
        }
        if (is_file($originalPath)) {
            @unlink($originalPath);
        }

        model(MediaAssetModel::class)->delete($id);
        service('auditLogger')->record('Media', 'media_assets', $id, 'deleted', $asset, []);

        return redirect()->to(site_url('admin/media'))->with('success', 'Media file removed.');
    }
}
