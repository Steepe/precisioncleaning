<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\QuoteRequestModel;
use App\Models\ServiceModel;

class QuoteRequests extends FrontendController
{
    public function index()
    {
        return $this->render('public/quote', [
            'services' => model(ServiceModel::class)->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
        ], 'Request a Quote');
    }

    public function submit()
    {
        $throttler = service('throttler');
        $key = 'quote:' . $this->request->getIPAddress();
        if (! $throttler->check($key, 5, HOUR)) {
            return redirect()->back()->withInput()->with('error', 'Too many quote requests. Please try again later.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[50]',
            'postcode' => 'permit_empty|max_length[20]',
            'service_id' => 'permit_empty|is_natural_no_zero',
            'property_type' => 'permit_empty|max_length[100]',
            'preferred_date' => 'permit_empty|valid_date',
            'message' => 'permit_empty|max_length[5000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(QuoteRequestModel::class)->insert([
            'name'         => trim((string) $this->request->getPost('name')),
            'email'        => trim((string) $this->request->getPost('email')),
            'phone'        => trim((string) $this->request->getPost('phone')),
            'postcode'     => trim((string) $this->request->getPost('postcode')),
            'service_id'   => $this->request->getPost('service_id') ?: null,
            'property_type'=> trim((string) $this->request->getPost('property_type')),
            'preferred_date'=> $this->request->getPost('preferred_date') ?: null,
            'message'      => trim((string) $this->request->getPost('message')),
            'source_url'   => current_url(),
            'ip_address'   => $this->request->getIPAddress(),
            'user_agent'   => (string) $this->request->getUserAgent(),
        ]);

        return redirect()->to(site_url('quote'))->with('success', 'Thanks. Your request has been sent.');
    }
}
