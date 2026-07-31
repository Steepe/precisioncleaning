<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ContactEnquiryModel;

class Contact extends FrontendController
{
    public function index()
    {
        return $this->render('public/contact', [], 'Contact');
    }

    public function submit()
    {
        $throttler = service('throttler');
        $key = 'contact:' . $this->request->getIPAddress();
        if (! $throttler->check($key, 8, HOUR)) {
            return redirect()->back()->withInput()->with('error', 'Too many contact enquiries. Please try again later.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[50]',
            'subject' => 'permit_empty|max_length[255]',
            'message' => 'required|min_length[10]|max_length[5000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(ContactEnquiryModel::class)->insert([
            'name'       => trim((string) $this->request->getPost('name')),
            'email'      => trim((string) $this->request->getPost('email')),
            'phone'      => trim((string) $this->request->getPost('phone')),
            'subject'    => trim((string) $this->request->getPost('subject')),
            'message'    => trim((string) $this->request->getPost('message')),
            'status'     => 'new',
            'source_url' => current_url(),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string) $this->request->getUserAgent(),
        ]);

        return redirect()->to(site_url('contact'))->with('success', 'Thanks. Your message has been sent.');
    }
}
