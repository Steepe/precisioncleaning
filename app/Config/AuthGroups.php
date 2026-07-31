<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'user';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        'superadmin' => [
            'title'       => 'Super Admin',
            'description' => 'Complete control of the site.',
        ],
        'admin' => [
            'title'       => 'Admin',
            'description' => 'Day to day administrators of the site.',
        ],
        'support' => [
            'title'       => 'Support',
            'description' => 'Handles quote requests and contact enquiries.',
        ],
        'content_manager' => [
            'title'       => 'Content Manager',
            'description' => 'Manages pages, services, media, and published content.',
        ],
        'developer' => [
            'title'       => 'Developer',
            'description' => 'Site programmers.',
        ],
        'user' => [
            'title'       => 'User',
            'description' => 'General users of the site. Often customers.',
        ],
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        'admin.access'             => 'Can access the admin area',
        'admin.dashboard'          => 'Can view the dashboard',
        'admin.homepage.manage'    => 'Can manage homepage content',
        'admin.pages.manage'       => 'Can manage pages and page sections',
        'admin.services.manage'    => 'Can manage services',
        'admin.serviceareas.manage'=> 'Can manage service areas',
        'admin.faqs.manage'        => 'Can manage FAQs',
        'admin.testimonials.manage'=> 'Can manage testimonials',
        'admin.media.manage'       => 'Can manage media uploads',
        'admin.navigation.manage'  => 'Can manage navigation',
        'admin.settings.manage'    => 'Can manage site settings',
        'admin.seo.manage'         => 'Can manage SEO metadata',
        'admin.quotes.manage'      => 'Can manage quote requests',
        'admin.contact.manage'     => 'Can manage contact enquiries',
        'admin.admins.manage'      => 'Can manage administrator accounts',
        'admin.audit.read'         => 'Can view audit logs',
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [
        'superadmin' => [
            'admin.*',
            'users.*',
        ],
        'admin' => [
            'admin.access',
            'admin.dashboard',
            'admin.homepage.manage',
            'admin.pages.manage',
            'admin.services.manage',
            'admin.serviceareas.manage',
            'admin.faqs.manage',
            'admin.testimonials.manage',
            'admin.media.manage',
            'admin.navigation.manage',
            'admin.settings.manage',
            'admin.seo.manage',
            'admin.quotes.manage',
            'admin.contact.manage',
            'admin.audit.read',
        ],
        'developer' => [
            'admin.access',
            'admin.dashboard',
            'admin.settings.manage',
            'admin.seo.manage',
            'admin.media.manage',
            'admin.audit.read',
        ],
        'user' => [],
        'support' => [
            'admin.access',
            'admin.dashboard',
            'admin.quotes.manage',
            'admin.contact.manage',
            'admin.media.manage',
            'admin.audit.read',
        ],
        'content_manager' => [
            'admin.access',
            'admin.dashboard',
            'admin.homepage.manage',
            'admin.pages.manage',
            'admin.services.manage',
            'admin.serviceareas.manage',
            'admin.faqs.manage',
            'admin.testimonials.manage',
            'admin.media.manage',
            'admin.navigation.manage',
            'admin.seo.manage',
            'admin.audit.read',
        ],
    ];
}
