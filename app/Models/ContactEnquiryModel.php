<?php

declare(strict_types=1);

namespace App\Models;

class ContactEnquiryModel extends CmsModel
{
    protected $table = 'cms_contact_enquiries';

    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'source_url',
        'ip_address',
        'user_agent',
        'updated_by',
    ];
}
