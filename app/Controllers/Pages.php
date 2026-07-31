<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\PageModel;
use App\Models\PageSectionModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends FrontendController
{
    public function show(string $slug = 'about')
    {
        $page = model(PageModel::class)
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (! $page) {
            throw PageNotFoundException::forPageNotFound();
        }

        $sections = model(PageSectionModel::class)
            ->where('page_id', $page['id'])
            ->where('is_enabled', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $this->render('public/page', [
            'page'     => $page,
            'sections' => $sections,
        ], $page['seo_title'] ?: $page['title']);
    }
}
