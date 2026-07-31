<?php

declare(strict_types=1);

namespace App\Models;

class MediaAssetModel extends CmsModel
{
    protected $table = 'cms_media_assets';

    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'original_name',
        'stored_name',
        'mime_type',
        'file_size',
        'width',
        'height',
        'storage_path',
        'hash',
        'alt_text',
        'caption',
        'uploaded_by',
    ];
}
