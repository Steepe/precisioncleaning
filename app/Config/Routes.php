<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('about', 'Pages::show/about');
$routes->get('contact', 'Contact::index');
$routes->post('contact', 'Contact::submit');
$routes->get('quote', 'QuoteRequests::index');
$routes->post('quote', 'QuoteRequests::submit');
$routes->get('services', 'Services::index');
$routes->get('services/(:segment)', 'Services::show/$1');
$routes->get('service-areas', 'ServiceAreas::index');
$routes->get('service-areas/(:segment)', 'ServiceAreas::show/$1');
$routes->get('faqs', 'Faqs::index');
$routes->get('pages/(:segment)', 'Pages::show/$1');
$routes->get('media/(:num)', 'Media::show/$1');

$routes->group('admin', ['filter' => 'permission:admin.access'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin\\Dashboard::index');
    $routes->get('dashboard', 'Admin\\Dashboard::index');

    $routes->get('homepage', 'Admin\\Homepage::index');
    $routes->post('homepage/update', 'Admin\\Homepage::update');

    $routes->get('pages', 'Admin\\Pages::index');
    $routes->get('pages/create', 'Admin\\Pages::create');
    $routes->post('pages/store', 'Admin\\Pages::store');
    $routes->get('pages/(:num)/edit', 'Admin\\Pages::edit/$1');
    $routes->post('pages/(:num)/update', 'Admin\\Pages::update/$1');
    $routes->post('pages/(:num)/delete', 'Admin\\Pages::delete/$1');

    $routes->get('services', 'Admin\\Services::index');
    $routes->get('services/create', 'Admin\\Services::create');
    $routes->post('services/store', 'Admin\\Services::store');
    $routes->get('services/(:num)/edit', 'Admin\\Services::edit/$1');
    $routes->post('services/(:num)/update', 'Admin\\Services::update/$1');
    $routes->post('services/(:num)/delete', 'Admin\\Services::delete/$1');

    $routes->get('service-areas', 'Admin\\ServiceAreas::index');
    $routes->get('service-areas/create', 'Admin\\ServiceAreas::create');
    $routes->post('service-areas/store', 'Admin\\ServiceAreas::store');
    $routes->get('service-areas/(:num)/edit', 'Admin\\ServiceAreas::edit/$1');
    $routes->post('service-areas/(:num)/update', 'Admin\\ServiceAreas::update/$1');
    $routes->post('service-areas/(:num)/delete', 'Admin\\ServiceAreas::delete/$1');

    $routes->get('faqs', 'Admin\\Faqs::index');
    $routes->get('faqs/create', 'Admin\\Faqs::create');
    $routes->post('faqs/store', 'Admin\\Faqs::store');
    $routes->get('faqs/(:num)/edit', 'Admin\\Faqs::edit/$1');
    $routes->post('faqs/(:num)/update', 'Admin\\Faqs::update/$1');
    $routes->post('faqs/(:num)/delete', 'Admin\\Faqs::delete/$1');

    $routes->get('testimonials', 'Admin\\Testimonials::index');
    $routes->get('testimonials/create', 'Admin\\Testimonials::create');
    $routes->post('testimonials/store', 'Admin\\Testimonials::store');
    $routes->get('testimonials/(:num)/edit', 'Admin\\Testimonials::edit/$1');
    $routes->post('testimonials/(:num)/update', 'Admin\\Testimonials::update/$1');
    $routes->post('testimonials/(:num)/delete', 'Admin\\Testimonials::delete/$1');

    $routes->get('navigation', 'Admin\\Navigation::index');
    $routes->get('navigation/create', 'Admin\\Navigation::create');
    $routes->post('navigation/store', 'Admin\\Navigation::store');
    $routes->get('navigation/(:num)/edit', 'Admin\\Navigation::edit/$1');
    $routes->post('navigation/(:num)/update', 'Admin\\Navigation::update/$1');
    $routes->post('navigation/(:num)/delete', 'Admin\\Navigation::delete/$1');

    $routes->get('site-settings', 'Admin\\SiteSettings::index');
    $routes->post('site-settings/update', 'Admin\\SiteSettings::update');
    $routes->get('seo', 'Admin\\Seo::index');
    $routes->post('seo/update', 'Admin\\Seo::update');

    $routes->get('media', 'Admin\\Media::index');
    $routes->post('media/upload', 'Admin\\Media::upload');
    $routes->post('media/(:num)/delete', 'Admin\\Media::delete/$1');

    $routes->get('quote-requests', 'Admin\\QuoteRequests::index');
    $routes->get('quote-requests/(:num)/edit', 'Admin\\QuoteRequests::edit/$1');
    $routes->post('quote-requests/(:num)/update', 'Admin\\QuoteRequests::update/$1');
    $routes->post('quote-requests/(:num)/delete', 'Admin\\QuoteRequests::delete/$1');

    $routes->get('contact-enquiries', 'Admin\\ContactEnquiries::index');
    $routes->get('contact-enquiries/(:num)/edit', 'Admin\\ContactEnquiries::edit/$1');
    $routes->post('contact-enquiries/(:num)/update', 'Admin\\ContactEnquiries::update/$1');
    $routes->post('contact-enquiries/(:num)/delete', 'Admin\\ContactEnquiries::delete/$1');

    $routes->get('admin-accounts', 'Admin\\AdminAccounts::index');
    $routes->get('admin-accounts/create', 'Admin\\AdminAccounts::create');
    $routes->post('admin-accounts/store', 'Admin\\AdminAccounts::store');

    $routes->get('audit-logs', 'Admin\\AuditLogs::index');
});

service('auth')->routes($routes, ['except' => ['register']]);
