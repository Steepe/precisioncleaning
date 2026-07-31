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
            'site.name' => 'Precision Sparkle Cleaning',
            'site.footer_tagline' => 'Reliable cleaning with a polished finish.',
            'contact.email' => 'hello@precisionsparklecleaning.test',
            'contact.phone' => '+234 800 000 0000',
            'contact.address' => 'Lagos, Nigeria',
            'contact.hours' => 'Mon-Sat: 8:00am - 6:00pm',
            'seo.description' => 'Professional residential and commercial cleaning with structured service options.',
            'seo.robots' => 'index,follow',
            'seo.title_suffix' => ' | Precision Sparkle Cleaning',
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
                'title' => 'About',
                'slug' => 'about',
                'summary' => 'A cleaning team built on consistency, structure, and clear communication.',
                'body' => 'Precision Sparkle Cleaning delivers premium cleaning with attention to detail and dependable scheduling.',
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
                    'heading' => 'A better standard of clean',
                    'subheading' => 'Built for busy households and teams',
                    'body' => 'We plan each visit with the same care we would use in our own spaces.',
                    'is_enabled' => 1,
                    'sort_order' => 1,
                ],
                [
                    'page_id' => $aboutId,
                    'section_key' => 'text-block',
                    'heading' => 'Why clients stay',
                    'subheading' => 'The details matter',
                    'body' => 'We keep communication simple, show up prepared, and track work in a way that makes it easy to review.',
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
                    'title' => 'Recurring Cleaning',
                    'slug' => 'recurring-cleaning',
                    'summary' => 'Weekly or biweekly cleaning for homes and workspaces.',
                    'body' => 'A reliable maintenance schedule that keeps your property polished.',
                    'price_label' => 'Most Popular',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Deep Cleaning',
                    'slug' => 'deep-cleaning',
                    'summary' => 'A more detailed clean for seasonal resets and special occasions.',
                    'body' => 'We focus on high-touch areas, buildup, and hard-to-reach spots.',
                    'price_label' => 'Detailed Reset',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Move-In / Move-Out Cleaning',
                    'slug' => 'move-in-move-out-cleaning',
                    'summary' => 'A complete clean for transition days.',
                    'body' => 'Great for preparing a property for handover or new occupants.',
                    'price_label' => 'Transition Service',
                    'is_featured' => 1,
                    'is_active' => 1,
                    'sort_order' => 3,
                ],
            ]);
        }

        if (model(ServiceAreaModel::class)->countAllResults() === 0) {
            model(ServiceAreaModel::class)->insertBatch([
                [
                    'title' => 'Lagos Mainland',
                    'slug' => 'lagos-mainland',
                    'summary' => 'Coverage for central and surrounding mainland neighborhoods.',
                    'city' => 'Lagos',
                    'state' => 'Lagos',
                    'postcode' => '',
                    'body' => 'Fast response times and service coverage across major mainland locations.',
                    'is_active' => 1,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Lagos Island',
                    'slug' => 'lagos-island',
                    'summary' => 'Serving island-based homes and offices.',
                    'city' => 'Lagos',
                    'state' => 'Lagos',
                    'postcode' => '',
                    'body' => 'Careful scheduling for apartment blocks, offices, and residential buildings.',
                    'is_active' => 1,
                    'sort_order' => 2,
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
