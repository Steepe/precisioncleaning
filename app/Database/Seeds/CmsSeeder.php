<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Models\FaqModel;
use App\Models\HomeSectionModel;
use App\Models\NavigationItemModel;
use App\Models\PageModel;
use App\Models\PageSectionModel;
use App\Models\ServiceAreaModel;
use App\Models\ServiceModel;
use App\Models\SiteSettingModel;
use App\Models\TestimonialModel;
use CodeIgniter\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = model(SiteSettingModel::class);
        $siteSettings = [
            'site.name' => 'Precision Sparkle Cleaning Services',
            'site.footer_tagline' => 'Clean spaces. Better places.',
            'contact.email' => 'info@precisionsparklecleaning.ca',
            'contact.phone' => '437-448-6479',
            'contact.phone_tel' => '+14374486479',
            'contact.address' => 'Toronto & the GTA',
            'contact.hours' => 'Flexible scheduling across Toronto and the GTA',
            'seo.description' => 'Professional residential, commercial, Airbnb, post-construction, window, and floor care cleaning across Toronto and the GTA.',
            'seo.robots' => 'index,follow',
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
        ];

        foreach ($siteSettings as $key => $value) {
            $settings->setValue($key, $value, 'text');
        }

        if (model(NavigationItemModel::class)->countAllResults() === 0) {
            $nav = model(NavigationItemModel::class);
            $items = [
                ['menu_location' => 'primary', 'label' => 'Home', 'url' => site_url('/'), 'sort_order' => 1],
                ['menu_location' => 'primary', 'label' => 'Services', 'url' => site_url('services'), 'sort_order' => 2],
                ['menu_location' => 'primary', 'label' => 'Service Areas', 'url' => site_url('service-areas'), 'sort_order' => 3],
                ['menu_location' => 'primary', 'label' => 'FAQs', 'url' => site_url('faqs'), 'sort_order' => 4],
                ['menu_location' => 'primary', 'label' => 'Contact', 'url' => site_url('contact'), 'sort_order' => 5],
                ['menu_location' => 'primary', 'label' => 'Request a Quote', 'url' => site_url('quote'), 'sort_order' => 6],
                ['menu_location' => 'footer', 'label' => 'Privacy', 'url' => site_url('pages/privacy-policy'), 'sort_order' => 1],
            ];

            foreach ($items as $item) {
                $nav->insert($item);
            }
        }

        if (model(HomeSectionModel::class)->countAllResults() === 0) {
            $home = model(HomeSectionModel::class);
            foreach ([
                [
                    'section_key' => 'hero',
                    'heading' => 'Bright spaces, dependable service.',
                    'subheading' => 'Precision Sparkle Cleaning',
                    'body' => 'Structured cleaning programs for homes, offices, and special projects.',
                    'cta_label' => 'Request a Quote',
                    'cta_url' => site_url('quote'),
                    'is_enabled' => 1,
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'service-grid',
                    'heading' => 'Popular services',
                    'subheading' => 'Reliable options for every property',
                    'body' => 'Recurring upkeep, deep cleans, and move-related services are all available.',
                    'is_enabled' => 1,
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'cta',
                    'heading' => 'Need a tailored plan?',
                    'subheading' => 'We can scope the work quickly.',
                    'body' => 'Tell us the size of the property, the frequency you need, and the areas to focus on.',
                    'cta_label' => 'Contact Us',
                    'cta_url' => site_url('contact'),
                    'is_enabled' => 1,
                    'sort_order' => 3,
                ],
            ] as $row) {
                $home->insert($row);
            }
        }

        if (model(PageModel::class)->countAllResults() === 0) {
            $pages = model(PageModel::class);
            $aboutId = $pages->insert([
                'title' => 'About Precision Sparkle',
                'slug' => 'about',
                'summary' => 'Professional cleaning you can trust across Toronto and the GTA.',
                'body' => 'Precision Sparkle Cleaning Services delivers professional residential, commercial, Airbnb, post-construction, window, and floor care cleaning across Toronto and the GTA. We focus on reliable service, attention to detail, eco-friendly products, and results you can see.',
                'layout_variant' => 'default',
                'is_active' => 1,
                'sort_order' => 1,
                'seo_title' => 'About Precision Sparkle Cleaning',
                'seo_description' => 'Learn how our cleaning team works, what we value, and how we structure service delivery.',
                'seo_robots' => 'index,follow',
            ], true);

            model(PageSectionModel::class)->insertBatch([
                [
                    'page_id' => $aboutId,
                    'section_key' => 'hero',
                    'heading' => 'Clean spaces. Better places.',
                    'subheading' => 'Professional cleaning you can trust',
                    'body' => 'We deliver quality you can see across homes, workplaces, and short-term rentals in Toronto and the GTA.',
                    'is_enabled' => 1,
                    'sort_order' => 1,
                ],
                [
                    'page_id' => $aboutId,
                    'section_key' => 'text-block',
                    'heading' => 'Why choose us',
                    'subheading' => 'The details matter',
                    'body' => 'We combine trusted and reliable service, attention to detail, eco-friendly products, and a satisfaction guarantee.',
                    'is_enabled' => 1,
                    'sort_order' => 2,
                ],
            ]);

            $pages->insert([
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'summary' => 'How we handle customer data and contact details.',
                'body' => 'We only use submitted information to respond to enquiries and provide the requested service.',
                'layout_variant' => 'default',
                'is_active' => 1,
                'sort_order' => 2,
                'seo_title' => 'Privacy Policy',
                'seo_description' => 'Privacy policy for Precision Sparkle Cleaning.',
                'seo_robots' => 'index,follow',
            ]);
        }

        if (model(ServiceModel::class)->countAllResults() === 0) {
            model(ServiceModel::class)->insertBatch([
                [
                    'title' => 'Residential Cleaning',
                    'slug' => 'residential-cleaning',
                    'summary' => 'Regular, deep, and move-in/move-out cleaning for your home.',
                    'body' => 'Keep your home fresh, comfortable, and ready for everyday life with dependable residential cleaning tailored to your routine.',
                    'price_label' => 'Residential',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Commercial Cleaning',
                    'slug' => 'commercial-cleaning',
                    'summary' => 'Professional cleaning for offices, retail spaces, and commercial buildings.',
                    'body' => 'Create a clean, welcoming workplace with reliable commercial cleaning for offices, retail spaces, and commercial buildings.',
                    'price_label' => 'Commercial',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Post-Construction Cleaning',
                    'slug' => 'post-construction-cleaning',
                    'summary' => 'Remove dust and debris so newly completed spaces are ready to use.',
                    'body' => 'We remove construction dust, debris, and finishing residue so your newly completed space presents at its best.',
                    'price_label' => 'Specialty Clean',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Airbnb & Short-Term Rental Cleaning',
                    'slug' => 'airbnb-cleaning',
                    'summary' => 'Impress your guests with spotless, check-in-ready spaces.',
                    'body' => 'Keep short-term rentals guest-ready with dependable turnover cleaning that supports your check-in schedule.',
                    'price_label' => 'Short-Term Rentals',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 4,
                ],
                [
                    'title' => 'Window Cleaning',
                    'slug' => 'window-cleaning',
                    'summary' => 'Streak-free shine for a brighter view.',
                    'body' => 'Bring more light into your space with careful window cleaning and a streak-free finish.',
                    'price_label' => 'Window Care',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 5,
                ],
                [
                    'title' => 'Floor Care',
                    'slug' => 'floor-care',
                    'summary' => 'Vacuuming, mopping, polishing, and more for floors that look their best.',
                    'body' => 'Give high-traffic floors the care they need with a practical combination of vacuuming, mopping, polishing, and detail work.',
                    'price_label' => 'Floor Care',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 6,
                ],
            ]);
        }

        if (model(ServiceAreaModel::class)->countAllResults() === 0) {
            model(ServiceAreaModel::class)->insertBatch([
                [
                    'title' => 'Toronto',
                    'slug' => 'toronto',
                    'summary' => 'Residential and commercial cleaning across Toronto.',
                    'city' => 'Toronto',
                    'state' => 'Ontario',
                    'postcode' => '',
                    'body' => 'Serving homes, offices, and rental properties across Toronto with flexible scheduling.',
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'North York',
                    'slug' => 'north-york',
                    'summary' => 'Reliable cleaning service for North York homes and businesses.',
                    'city' => 'North York',
                    'state' => 'Ontario',
                    'postcode' => '',
                    'body' => 'Careful scheduling for apartments, homes, offices, and commercial spaces throughout North York.',
                    'is_active' => 1,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Mississauga',
                    'slug' => 'mississauga',
                    'summary' => 'Professional cleaning for Mississauga homes, offices, and rentals.',
                    'city' => 'Mississauga',
                    'state' => 'Ontario',
                    'postcode' => '',
                    'body' => 'Supporting homes, workplaces, and short-term rentals across Mississauga.',
                    'is_active' => 1,
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Brampton',
                    'slug' => 'brampton',
                    'summary' => 'Dependable cleaning coverage for Brampton properties.',
                    'city' => 'Brampton',
                    'state' => 'Ontario',
                    'postcode' => '',
                    'body' => 'Flexible residential and commercial cleaning for Brampton and surrounding neighborhoods.',
                    'is_active' => 1,
                    'sort_order' => 4,
                ],
                [
                    'title' => 'Vaughan',
                    'slug' => 'vaughan',
                    'summary' => 'Polished cleaning service for Vaughan homes and businesses.',
                    'city' => 'Vaughan',
                    'state' => 'Ontario',
                    'postcode' => '',
                    'body' => 'Reliable service for households, offices, retail spaces, and rental properties in Vaughan.',
                    'is_active' => 1,
                    'sort_order' => 5,
                ],
                [
                    'title' => 'Scarborough',
                    'slug' => 'scarborough',
                    'summary' => 'Responsive cleaning schedules across Scarborough.',
                    'city' => 'Scarborough',
                    'state' => 'Ontario',
                    'postcode' => '',
                    'body' => 'Serving Scarborough homes, workplaces, and short-term rentals with clear communication.',
                    'is_active' => 1,
                    'sort_order' => 6,
                ],
            ]);
        }

        if (model(FaqModel::class)->countAllResults() === 0) {
            model(FaqModel::class)->insertBatch([
                [
                    'question' => 'Do you bring your own supplies?',
                    'answer' => 'Yes. We can supply the equipment and products required for the job.',
                    'category' => 'General',
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Can I set a recurring schedule?',
                    'answer' => 'Yes. We support weekly, biweekly, and custom recurring plans.',
                    'category' => 'Scheduling',
                    'is_active' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'How do quote requests work?',
                    'answer' => 'Send the property details and we will respond with a tailored estimate.',
                    'category' => 'Quotes',
                    'is_active' => 1,
                    'sort_order' => 3,
                ],
            ]);
        }

        if (model(TestimonialModel::class)->countAllResults() === 0) {
            model(TestimonialModel::class)->insertBatch([
                [
                    'customer_name' => 'A. Johnson',
                    'company_name' => 'Homeowner',
                    'rating' => 5,
                    'quote' => 'They left our space spotless and kept every communication clear.',
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
                [
                    'customer_name' => 'M. Bello',
                    'company_name' => 'Office Manager',
                    'rating' => 5,
                    'quote' => 'Reliable, organized, and responsive from the first quote to the final clean.',
                    'is_active' => 1,
                    'sort_order' => 2,
                ],
            ]);
        }
    }
}
