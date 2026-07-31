<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FaqModel;

class Faqs extends FrontendController
{
    public function index()
    {
        $faqs = model(FaqModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $this->render('public/faqs', [
            'faqs' => $faqs,
        ], 'FAQs');
    }
}
