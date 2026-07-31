<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\ContactEnquiryModel;
use App\Models\MediaAssetModel;
use App\Models\PageModel;
use App\Models\QuoteRequestModel;
use App\Models\ServiceModel;

class Dashboard extends AdminController
{
    public function index()
    {
        $stats = [
            'pages'    => model(PageModel::class)->countAllResults(),
            'services'  => model(ServiceModel::class)->countAllResults(),
            'media'     => model(MediaAssetModel::class)->countAllResults(),
            'quotes'    => model(QuoteRequestModel::class)->countAllResults(),
            'enquiries' => model(ContactEnquiryModel::class)->countAllResults(),
        ];

        $quotes = model(QuoteRequestModel::class)
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        $enquiries = model(ContactEnquiryModel::class)
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        return $this->render('admin/dashboard', [
            'stats'     => $stats,
            'quotes'    => $quotes,
            'enquiries' => $enquiries,
        ], 'Dashboard');
    }
}
