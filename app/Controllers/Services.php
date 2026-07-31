<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Services extends FrontendController
{
    public function index()
    {
        $services = model(ServiceModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $this->render('public/services', [
            'services' => $services,
        ], 'Services');
    }

    public function show(string $slug)
    {
        $service = model(ServiceModel::class)
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (! $service) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->render('public/service', [
            'service' => $service,
        ], $service['seo_title'] ?: $service['title']);
    }
}
