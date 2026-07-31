<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Cms extends BaseConfig
{
    /**
     * Allowed image MIME types and their preferred file extensions.
     *
     * @var array<string, string>
     */
    public array $allowedImageMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public int $maxImageBytes = 5_242_880;
    public int $maxImageWidth = 6000;
    public int $maxImageHeight = 6000;

    /**
     * Rich text is limited to this allowlist.
     *
     * @var list<string>
     */
    public array $allowedRichTextTags = [
        'p',
        'br',
        'strong',
        'em',
        'ul',
        'ol',
        'li',
        'a',
        'blockquote',
        'h2',
        'h3',
        'h4',
        'span',
    ];

    /**
     * Admin form section types for structured content builders.
     *
     * @var array<string, string>
     */
    public array $sectionTypes = [
        'hero'            => 'Hero',
        'feature-grid'    => 'Feature Grid',
        'copy-image'      => 'Copy + Image',
        'stats'           => 'Stats',
        'cta'             => 'Call To Action',
        'testimonial'     => 'Testimonial',
        'faq-preview'     => 'FAQ Preview',
        'service-grid'    => 'Service Grid',
        'service-area'    => 'Service Area',
        'text-block'      => 'Text Block',
    ];

    /**
     * Navigation menus exposed in the admin area.
     *
     * @var array<string, string>
     */
    public array $navigationLocations = [
        'primary' => 'Primary',
        'footer'  => 'Footer',
        'utility' => 'Utility',
    ];

    /**
     * General SEO defaults.
     *
     * @var array<string, string>
     */
    public array $seoDefaults = [
        'site_name'       => 'Precision Sparkle Cleaning',
        'title_suffix'    => ' | Precision Sparkle Cleaning',
        'default_robots'  => 'index,follow',
        'default_author'  => 'Precision Sparkle Cleaning',
        'default_locale'  => 'en_US',
    ];
}
