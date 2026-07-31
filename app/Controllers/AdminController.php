<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\NavigationItemModel;
use App\Models\SiteSettingModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class AdminController extends BaseController
{
    protected array $adminMenu = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        if (! auth()->loggedIn()) {
            redirect()->to(site_url('login'))->send();
            exit;
        }

        $this->adminMenu = [
            ['label' => 'Dashboard', 'url' => site_url('admin/dashboard')],
            ['label' => 'Homepage', 'url' => site_url('admin/homepage')],
            ['label' => 'Pages', 'url' => site_url('admin/pages')],
            ['label' => 'Services', 'url' => site_url('admin/services')],
            ['label' => 'Service Areas', 'url' => site_url('admin/service-areas')],
            ['label' => 'FAQs', 'url' => site_url('admin/faqs')],
            ['label' => 'Testimonials', 'url' => site_url('admin/testimonials')],
            ['label' => 'Media', 'url' => site_url('admin/media')],
            ['label' => 'Navigation', 'url' => site_url('admin/navigation')],
            ['label' => 'Site Settings', 'url' => site_url('admin/site-settings')],
            ['label' => 'SEO', 'url' => site_url('admin/seo')],
            ['label' => 'Quotes', 'url' => site_url('admin/quote-requests')],
            ['label' => 'Enquiries', 'url' => site_url('admin/contact-enquiries')],
            ['label' => 'Admins', 'url' => site_url('admin/admin-accounts')],
            ['label' => 'Audit Logs', 'url' => site_url('admin/audit-logs')],
        ];
    }

    protected function requirePermission(string $permission): void
    {
        if (! auth()->user()?->can($permission)) {
            redirect()->to(site_url('admin/dashboard'))->with('error', 'You do not have access to that section.')->send();
            exit;
        }
    }

    protected function render(string $view, array $data = [], string $title = ''): string
    {
        $payload = array_merge([
            'adminMenu' => $this->adminMenu,
            'siteName'  => cms_setting('site.name', 'Precision Sparkle Cleaning'),
        ], $data, [
            'pageTitle' => $title !== '' ? $title : ($data['pageTitle'] ?? 'Administration'),
        ]);

        return view('layouts/admin', [
            'content' => view($view, $payload),
            ...$payload,
        ]);
    }
}
