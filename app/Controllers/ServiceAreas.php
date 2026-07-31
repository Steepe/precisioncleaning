<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ServiceAreaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ServiceAreas extends FrontendController
{
    public function index()
    {
        $areas = model(ServiceAreaModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $this->render('public/service_areas', [
            'areas' => $areas,
        ], 'Service Areas');
    }

    public function show(string $slug)
    {
        $area = model(ServiceAreaModel::class)
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (! $area) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->render('public/service_area', [
            'area' => $area,
        ], $area['title']);
    }
}
