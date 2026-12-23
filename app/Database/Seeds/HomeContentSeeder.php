<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds the flyer's services and the editable homepage content.
 *
 * Safe to re-run: services are upserted by slug, and homepage settings are
 * only written when they do not already exist (so admin edits are preserved).
 *
 *   php spark db:seed HomeContentSeeder
 */
class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // ---- Services (from the flyer) ----
        $services = [
            ['slug' => 'residential-cleaning',        'title' => 'Residential Cleaning',            'summary' => 'Regular, deep & move in/out cleaning for your home.'],
            ['slug' => 'commercial-cleaning',         'title' => 'Commercial Cleaning',             'summary' => 'Offices, retail spaces & commercial buildings.'],
            ['slug' => 'post-construction-cleaning',  'title' => 'Post-Construction Cleaning',       'summary' => 'Removing dust and debris from construction sites.'],
            ['slug' => 'airbnb-cleaning',             'title' => 'Airbnb & Short-Term Rental Cleaning', 'summary' => 'Impress your guests with spotless spaces.'],
            ['slug' => 'window-cleaning',             'title' => 'Window Cleaning',                 'summary' => 'Streak-free shine for a brighter view.'],
            ['slug' => 'floor-care',                  'title' => 'Floor Care',                      'summary' => 'Vacuuming, mopping, polishing & more.'],
        ];

        $svc  = $this->db->table('cms_services');
        $cols = array_map(static fn ($f) => $f->name, $this->db->getFieldData('cms_services'));
        $has  = static fn (string $c): bool => in_array($c, $cols, true);
        $slugs = [];

        foreach ($services as $i => $s) {
            $slugs[] = $s['slug'];
            $data = ['title' => $s['title'], 'summary' => $s['summary'], 'is_active' => 1, 'is_featured' => 1, 'sort_order' => $i + 1];
            if ($has('updated_at')) {
                $data['updated_at'] = $now;
            }

            $existing = $svc->getWhere(['slug' => $s['slug']])->getRow();
            if ($existing) {
                $this->db->table('cms_services')->where('id', $existing->id)->update($data);
            } else {
                $insert = array_merge($data, ['slug' => $s['slug']]);
                if ($has('body')) {
                    $insert['body'] = '';
                }
                if ($has('created_at')) {
                    $insert['created_at'] = $now;
                }
                $this->db->table('cms_services')->insert($insert);
            }
        }

        // Any other services should not appear in the homepage's featured set.
        $this->db->table('cms_services')->whereNotIn('slug', $slugs)->update(['is_featured' => 0]);

        // ---- Homepage content settings (only if not already set) ----
        $settings = [
            'social.facebook' => '#',
            'social.instagram' => '#',
            'social.linkedin' => '#',
            'contact.phone_tel' => '+14374486479',

            'home.hero_eyebrow' => 'Professional Cleaning · Toronto & the GTA',
            'home.hero_title' => 'Clean Spaces.',
            'home.hero_title_accent' => 'Better Places.',
            'home.hero_sub' => 'Professional Cleaning You Can Trust. Quality You Can See.',
            'home.hero_cta_label' => 'Free Quote Today',
            'home.hero_badge_title' => 'Spotless Results, Every Time!',
            'home.hero_badge_sub' => 'Homes · Offices · Rentals',

            'home.badge1_title' => 'Trusted & Reliable',   'home.badge1_sub' => 'On time, every time',
            'home.badge2_title' => 'Attention to Detail',  'home.badge2_sub' => 'The spots others skip',
            'home.badge3_title' => 'Eco-Friendly Products', 'home.badge3_sub' => 'Safe for your space',
            'home.badge4_title' => 'Satisfaction Guaranteed', 'home.badge4_sub' => 'We stand behind it',

            'home.services_eyebrow' => 'Our Services',
            'home.services_title' => 'The Services We Provide',

            'home.types_eyebrow' => 'Every Kind of Space',
            'home.types_title' => 'Trusted in Offices, Homes & Rentals',
            'home.type1_label' => 'Offices',
            'home.type2_label' => 'Homes',
            'home.type3_label' => 'Airbnb / Rentals',

            'home.why_eyebrow' => 'Why Choose Us',
            'home.why_title' => 'Clean Spaces. Better Places.',
            'home.stat1_num' => '6', 'home.stat1_label' => 'Cleaning Services',
            'home.stat2_num' => '6', 'home.stat2_label' => 'GTA Regions Served',
            'home.stat3_num' => '7', 'home.stat3_label' => 'Days a Week',
            'home.stat4_num' => '100%', 'home.stat4_label' => 'Satisfaction Guaranteed',

            'home.testimonials_eyebrow' => 'Love From Clients',
            'home.testimonials_title' => 'What Our Clients Say',

            'home.serving_eyebrow' => 'Proudly Serving',
            'home.serving_title' => 'Toronto & the GTA',
            'home.serving_areas' => 'Toronto, North York, Mississauga, Brampton, Vaughan, Scarborough',

            'home.cta_eyebrow' => 'Free Quote Today!',
            'home.cta_title' => 'Clean Spaces. Better Places.',
            'home.cta_copy' => 'Call or text for a free, no-pressure quote — professional cleaning you can trust, quality you can see.',

            'home.slogan' => 'Precision in Every Clean. Sparkle in Every Space.',
        ];

        $tbl  = $this->db->table('cms_site_settings');
        $scol = array_map(static fn ($f) => $f->name, $this->db->getFieldData('cms_site_settings'));
        foreach ($settings as $key => $value) {
            if ($tbl->getWhere(['setting_key' => $key])->getRow()) {
                continue; // preserve any existing / admin-edited value
            }
            $row = ['setting_key' => $key, 'setting_value' => $value];
            if (in_array('value_type', $scol, true)) {
                $row['value_type'] = 'text';
            }
            if (in_array('created_at', $scol, true)) {
                $row['created_at'] = $now;
            }
            if (in_array('updated_at', $scol, true)) {
                $row['updated_at'] = $now;
            }
            $this->db->table('cms_site_settings')->insert($row);
        }
    }
}
