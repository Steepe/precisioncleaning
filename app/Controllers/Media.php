<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MediaAssetModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Media extends FrontendController
{
    public function show(int $id)
    {
        $asset = model(MediaAssetModel::class)->find($id);
        if (! $asset) {
            throw PageNotFoundException::forPageNotFound();
        }

        $path = WRITEPATH . ltrim($asset['storage_path'], DIRECTORY_SEPARATOR);
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $asset['mime_type'])
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($path) . '"')
            ->setBody((string) file_get_contents($path));
    }
}
