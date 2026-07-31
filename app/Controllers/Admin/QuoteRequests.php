<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\QuoteRequestModel;

class QuoteRequests extends CrudController
{
    protected function module(): array
    {
        return [
            'slug' => 'quote-requests',
            'title' => 'Quote Requests',
            'entity' => 'quote request',
            'permission' => 'admin.quotes.manage',
            'model' => QuoteRequestModel::class,
            'redirect' => 'admin/quote-requests',
            'readOnly' => false,
            'fields' => [
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => [
                    'new' => 'New',
                    'in_review' => 'In Review',
                    'quoted' => 'Quoted',
                    'won' => 'Won',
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
