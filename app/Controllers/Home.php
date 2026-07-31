<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FaqModel;
use App\Models\ServiceModel;
use App\Models\TestimonialModel;

class Home extends FrontendController
{
    public function index()
    {
        $homeSections = model(\App\Models\HomeSectionModel::class)
            ->where('is_enabled', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $services = model(ServiceModel::class)
            ->where('is_active', 1)
            ->where('is_featured', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll(6);

        $testimonials = model(TestimonialModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll(3);

        $faqs = model(FaqModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll(4);

        return $this->render('public/home', [
            'homeSections' => $homeSections,
            'services'     => $services,
            'testimonials' => $testimonials,
            'faqs'         => $faqs,
        ], 'Precision Sparkle Cleaning');
    }
}
