<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\NavigationItemModel;
use App\Models\SiteSettingModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class FrontendController extends BaseController
{
    protected array $site = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->site = [
            'siteName'       => cms_setting('site.name', 'Precision Sparkle Cleaning'),
            'primaryNav'     => model(NavigationItemModel::class)
                ->where('menu_location', 'primary')
                ->where('is_visible', 1)
                ->orderBy('sort_order', 'ASC')
                ->findAll(),
            'footerNav'      => model(NavigationItemModel::class)
                ->where('menu_location', 'footer')
                ->where('is_visible', 1)
                ->orderBy('sort_order', 'ASC')
                ->findAll(),
            'contactEmail'   => cms_setting('contact.email', 'hello@precisionsparklecleaning.test'),
            'contactPhone'   => cms_setting('contact.phone', ''),
            'contactAddress' => cms_setting('contact.address', ''),
            'businessHours'  => cms_setting('contact.hours', ''),
        ];
    }

    protected function render(string $view, array $data = [], string $title = ''): string
    {
        $payload = array_merge($this->site, $data, [
            'pageTitle' => $title !== '' ? $title : ($data['pageTitle'] ?? $this->site['siteName']),
        ]);

        return view('layouts/public', [
            'content' => view($view, $payload),
            ...$payload,
        ]);
    }

    protected function siteSettings(): SiteSettingModel
    {
        return model(SiteSettingModel::class);
    }
}
