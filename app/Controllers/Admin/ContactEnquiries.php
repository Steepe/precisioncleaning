<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ContactEnquiryModel;

class ContactEnquiries extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'contact-enquiries',
            'title' => 'Contact Enquiries',
            'entity' => 'contact enquiry',
            'permission' => 'admin.contact.manage',
            'model' => ContactEnquiryModel::class,
            'redirect' => 'admin/contact-enquiries',
            'fields' => [
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => [
                    'new' => 'New',
                    'in_review' => 'In Review',
                    'replied' => 'Replied',
                    'closed' => 'Closed',
                ], 'rules' => 'required|max_length[50]'],
            ],
            'listFields' => [
                ['name' => 'name', 'label' => 'Name'],
                ['name' => 'email', 'label' => 'Email'],
                ['name' => 'status', 'label' => 'Status'],
                ['name' => 'created_at', 'label' => 'Date'],
            ],
        ];
    }
}
