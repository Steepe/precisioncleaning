<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Models\PageModel;
use App\Models\ServiceAreaModel;
use App\Models\ServiceModel;
use App\Models\SiteSettingModel;
use CodeIgniter\Database\Seeder;

/**
 * Applies the approved flyer content to an existing CMS installation.
 *
 * This is intentionally idempotent so it can be rerun safely during setup.
 */
class FlyerContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = model(SiteSettingModel::class);

        foreach ([
            'site.name' => 'Precision Sparkle Cleaning Services',
            'site.footer_tagline' => 'Clean spaces. Better places.',
            'contact.email' => 'info@precisionsparklecleaning.ca',
            'contact.phone' => '437-448-6479',
            'contact.phone_tel' => '+14374486479',
            'contact.address' => 'Toronto & the GTA',
            'contact.hours' => 'Flexible scheduling across Toronto and the GTA',
            'seo.description' => 'Professional residential, commercial, Airbnb, post-construction, window, and floor care cleaning across Toronto and the GTA.',
            'seo.title_suffix' => ' | Precision Sparkle Cleaning Services',
            'home.hero_eyebrow' => 'Professional Cleaning · Toronto & the GTA',
            'home.hero_title' => 'Clean Spaces.',
            'home.hero_title_accent' => 'Better Places.',
            'home.hero_sub' => 'Professional Cleaning You Can Trust. Quality You Can See.',
            'home.hero_cta_label' => 'Free Quote Today',
            'home.hero_badge_title' => 'Spotless Results, Every Time!',
            'home.hero_badge_sub' => 'Homes · Offices · Rentals',
            'home.services_eyebrow' => 'Our Services',
            'home.services_title' => 'The Services We Provide',
            'home.types_eyebrow' => 'Every Kind of Space',
            'home.types_title' => 'Trusted in Offices, Homes & Rentals',
            'home.why_eyebrow' => 'Why Choose Us',
            'home.why_title' => 'Clean Spaces. Better Places.',
            'home.serving_areas' => 'Toronto, North York, Mississauga, Brampton, Vaughan, Scarborough',
            'home.badge1_title' => 'Trusted & Reliable',
            'home.badge1_sub' => 'Dependable service',
            'home.badge2_title' => 'Attention to Detail',
            'home.badge2_sub' => 'The spots others skip',
            'home.badge3_title' => 'Eco-Friendly Products',
            'home.badge3_sub' => 'Safe for your space',
            'home.badge4_title' => 'Satisfaction Guaranteed',
            'home.badge4_sub' => 'We stand behind it',
            'home.stat1_num' => '6',
            'home.stat1_label' => 'Cleaning Services',
            'home.stat2_num' => '6',
            'home.stat2_label' => 'GTA Regions Served',
            'home.stat3_num' => '7',
            'home.stat3_label' => 'Days a Week',
            'home.stat4_num' => '100%',
            'home.stat4_label' => 'Satisfaction Guaranteed',
        ] as $key => $value) {
            $settings->setValue($key, $value, 'text');
        }

        $services = model(ServiceModel::class);
        foreach ([
            [
                'slug' => 'residential-cleaning',
                'legacy_slug' => 'recurring-cleaning',
                'title' => 'Residential Cleaning',
                'summary' => 'Regular, deep, and move-in/move-out cleaning for your home.',
                'body' => 'Keep your home fresh, comfortable, and ready for everyday life with dependable residential cleaning tailored to your routine.',
                'price_label' => 'Residential',
                'sort_order' => 1,
            ],
            [
                'slug' => 'commercial-cleaning',
                'legacy_slug' => 'deep-cleaning',
                'title' => 'Commercial Cleaning',
                'summary' => 'Professional cleaning for offices, retail spaces, and commercial buildings.',
                'body' => 'Create a clean, welcoming workplace with reliable commercial cleaning for offices, retail spaces, and commercial buildings.',
                'price_label' => 'Commercial',
                'sort_order' => 2,
            ],
            [
                'slug' => 'post-construction-cleaning',
                'legacy_slug' => 'move-in-move-out-cleaning',
                'title' => 'Post-Construction Cleaning',
                'summary' => 'Remove dust and debris so newly completed spaces are ready to use.',
                'body' => 'We remove construction dust, debris, and finishing residue so your newly completed space presents at its best.',
                'price_label' => 'Specialty Clean',
                'sort_order' => 3,
            ],
            [
                'slug' => 'airbnb-cleaning',
                'title' => 'Airbnb & Short-Term Rental Cleaning',
                'summary' => 'Impress your guests with spotless, check-in-ready spaces.',
                'body' => 'Keep short-term rentals guest-ready with dependable turnover cleaning that supports your check-in schedule.',
                'price_label' => 'Short-Term Rentals',
                'sort_order' => 4,
            ],
            [
                'slug' => 'window-cleaning',
                'title' => 'Window Cleaning',
                'summary' => 'Streak-free shine for a brighter view.',
                'body' => 'Bring more light into your space with careful window cleaning and a streak-free finish.',
                'price_label' => 'Window Care',
                'sort_order' => 5,
            ],
            [
                'slug' => 'floor-care',
                'title' => 'Floor Care',
                'summary' => 'Vacuuming, mopping, polishing, and more for floors that look their best.',
                'body' => 'Give high-traffic floors the care they need with a practical combination of vacuuming, mopping, polishing, and detail work.',
                'price_label' => 'Floor Care',
                'sort_order' => 6,
            ],
        ] as $row) {
            $existing = $services->resetQuery()->where('slug', $row['slug'])->first();
            if (! $existing && isset($row['legacy_slug'])) {
                $existing = $services->resetQuery()->where('slug', $row['legacy_slug'])->first();
            }

            unset($row['legacy_slug']);
            $payload = array_merge($row, [
                'is_featured' => 1,
                'is_active' => 1,
            ]);

            if ($existing) {
                $services->update($existing['id'], $payload);
            } else {
                $services->insert($payload);
            }
        }

        foreach (['recurring-cleaning', 'deep-cleaning', 'move-in-move-out-cleaning'] as $legacySlug) {
            $legacy = $services->resetQuery()->where('slug', $legacySlug)->first();
            if ($legacy) {
                $services->update($legacy['id'], [
                    'is_active' => 0,
                    'is_featured' => 0,
                ]);
            }
        }

        $areas = model(ServiceAreaModel::class);
        foreach ([
            ['slug' => 'toronto', 'legacy_slug' => 'lagos-mainland', 'title' => 'Toronto', 'city' => 'Toronto', 'summary' => 'Residential and commercial cleaning across Toronto.', 'body' => 'Serving homes, offices, and rental properties across Toronto with flexible scheduling.', 'sort_order' => 1],
            ['slug' => 'north-york', 'legacy_slug' => 'lagos-island', 'title' => 'North York', 'city' => 'North York', 'summary' => 'Reliable cleaning service for North York homes and businesses.', 'body' => 'Careful scheduling for apartments, homes, offices, and commercial spaces throughout North York.', 'sort_order' => 2],
            ['slug' => 'mississauga', 'title' => 'Mississauga', 'city' => 'Mississauga', 'summary' => 'Professional cleaning for Mississauga homes, offices, and rentals.', 'body' => 'Supporting homes, workplaces, and short-term rentals across Mississauga.', 'sort_order' => 3],
            ['slug' => 'brampton', 'title' => 'Brampton', 'city' => 'Brampton', 'summary' => 'Dependable cleaning coverage for Brampton properties.', 'body' => 'Flexible residential and commercial cleaning for Brampton and surrounding neighborhoods.', 'sort_order' => 4],
            ['slug' => 'vaughan', 'title' => 'Vaughan', 'city' => 'Vaughan', 'summary' => 'Polished cleaning service for Vaughan homes and businesses.', 'body' => 'Reliable service for households, offices, retail spaces, and rental properties in Vaughan.', 'sort_order' => 5],
            ['slug' => 'scarborough', 'title' => 'Scarborough', 'city' => 'Scarborough', 'summary' => 'Responsive cleaning schedules across Scarborough.', 'body' => 'Serving Scarborough homes, workplaces, and short-term rentals with clear communication.', 'sort_order' => 6],
        ] as $row) {
            $existing = $areas->resetQuery()->where('slug', $row['slug'])->first();
            if (! $existing && isset($row['legacy_slug'])) {
                $existing = $areas->resetQuery()->where('slug', $row['legacy_slug'])->first();
            }

            unset($row['legacy_slug']);
            $payload = array_merge($row, [
                'state' => 'Ontario',
                'postcode' => '',
                'is_active' => 1,
            ]);

            if ($existing) {
                $areas->update($existing['id'], $payload);
            } else {
                $areas->insert($payload);
            }
        }

        $pages = model(PageModel::class);
        $about = $pages->where('slug', 'about')->first();
        if ($about) {
            $pages->update($about['id'], [
                'title' => 'About Precision Sparkle',
                'summary' => 'Professional cleaning you can trust across Toronto and the GTA.',
                'body' => 'Precision Sparkle Cleaning Services delivers professional residential, commercial, Airbnb, post-construction, window, and floor care cleaning across Toronto and the GTA. We focus on reliable service, attention to detail, eco-friendly products, and results you can see.',
                'seo_title' => 'About Precision Sparkle Cleaning Services',
                'seo_description' => 'Learn about Precision Sparkle Cleaning Services and our cleaning coverage across Toronto and the GTA.',
            ]);
        }
    }
}
