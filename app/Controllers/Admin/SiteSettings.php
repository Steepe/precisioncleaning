<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\SiteSettingModel;

class SiteSettings extends AdminController
{
    /**
     * @return array<string, array<string, string>>
     */
    protected function definitions(): array
    {
        return [
            // General
            'site.name' => ['label' => 'Site Name', 'type' => 'text', 'group' => 'General'],
            'site.footer_tagline' => ['label' => 'Footer Tagline', 'type' => 'text', 'group' => 'General', 'width' => 'col-12'],

            // Contact
            'contact.email' => ['label' => 'Contact Email', 'type' => 'text', 'group' => 'Contact'],
            'contact.phone' => ['label' => 'Contact Phone', 'type' => 'text', 'group' => 'Contact'],
            'contact.phone_tel' => ['label' => 'Phone (tel: link, e.g. +14374486479)', 'type' => 'text', 'group' => 'Contact'],
            'contact.address' => ['label' => 'Contact Address', 'type' => 'textarea', 'group' => 'Contact'],
            'contact.hours' => ['label' => 'Business Hours', 'type' => 'textarea', 'group' => 'Contact'],

            // Social
            'social.facebook' => ['label' => 'Facebook URL', 'type' => 'text', 'group' => 'Social'],
            'social.instagram' => ['label' => 'Instagram URL', 'type' => 'text', 'group' => 'Social'],
            'social.linkedin' => ['label' => 'LinkedIn URL', 'type' => 'text', 'group' => 'Social'],

            // Homepage — Hero
            'home.hero_eyebrow' => ['label' => 'Hero — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Hero', 'width' => 'col-12'],
            'home.hero_title' => ['label' => 'Hero — Headline', 'type' => 'text', 'group' => 'Homepage · Hero'],
            'home.hero_title_accent' => ['label' => 'Hero — Headline (accent line)', 'type' => 'text', 'group' => 'Homepage · Hero'],
            'home.hero_sub' => ['label' => 'Hero — Sub-headline', 'type' => 'textarea', 'group' => 'Homepage · Hero', 'width' => 'col-12'],
            'home.hero_cta_label' => ['label' => 'Hero — Button label', 'type' => 'text', 'group' => 'Homepage · Hero'],
            'home.hero_badge_title' => ['label' => 'Hero — Badge title', 'type' => 'text', 'group' => 'Homepage · Hero'],
            'home.hero_badge_sub' => ['label' => 'Hero — Badge sub', 'type' => 'text', 'group' => 'Homepage · Hero'],

            // Homepage — Trust badges
            'home.badge1_title' => ['label' => 'Badge 1 — Title', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge1_sub' => ['label' => 'Badge 1 — Sub', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge2_title' => ['label' => 'Badge 2 — Title', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge2_sub' => ['label' => 'Badge 2 — Sub', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge3_title' => ['label' => 'Badge 3 — Title', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge3_sub' => ['label' => 'Badge 3 — Sub', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge4_title' => ['label' => 'Badge 4 — Title', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],
            'home.badge4_sub' => ['label' => 'Badge 4 — Sub', 'type' => 'text', 'group' => 'Homepage · Trust Badges'],

            // Homepage — Services heading
            'home.services_eyebrow' => ['label' => 'Services — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Services'],
            'home.services_title' => ['label' => 'Services — Heading', 'type' => 'text', 'group' => 'Homepage · Services'],

            // Homepage — Property types
            'home.types_eyebrow' => ['label' => 'Property Types — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Property Types'],
            'home.types_title' => ['label' => 'Property Types — Heading', 'type' => 'text', 'group' => 'Homepage · Property Types', 'width' => 'col-12'],
            'home.type1_label' => ['label' => 'Type 1 — Label', 'type' => 'text', 'group' => 'Homepage · Property Types'],
            'home.type2_label' => ['label' => 'Type 2 — Label', 'type' => 'text', 'group' => 'Homepage · Property Types'],
            'home.type3_label' => ['label' => 'Type 3 — Label', 'type' => 'text', 'group' => 'Homepage · Property Types'],

            // Homepage — Why / Stats
            'home.why_eyebrow' => ['label' => 'Why Us — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.why_title' => ['label' => 'Why Us — Heading', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat1_num' => ['label' => 'Stat 1 — Number', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat1_label' => ['label' => 'Stat 1 — Label', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat2_num' => ['label' => 'Stat 2 — Number', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat2_label' => ['label' => 'Stat 2 — Label', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat3_num' => ['label' => 'Stat 3 — Number', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat3_label' => ['label' => 'Stat 3 — Label', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat4_num' => ['label' => 'Stat 4 — Number', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],
            'home.stat4_label' => ['label' => 'Stat 4 — Label', 'type' => 'text', 'group' => 'Homepage · Why & Stats'],

            // Homepage — Testimonials heading
            'home.testimonials_eyebrow' => ['label' => 'Testimonials — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Testimonials'],
            'home.testimonials_title' => ['label' => 'Testimonials — Heading', 'type' => 'text', 'group' => 'Homepage · Testimonials'],

            // Homepage — Serving
            'home.serving_eyebrow' => ['label' => 'Serving — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Serving'],
            'home.serving_title' => ['label' => 'Serving — Heading', 'type' => 'text', 'group' => 'Homepage · Serving'],
            'home.serving_areas' => ['label' => 'Serving — Areas (comma separated)', 'type' => 'textarea', 'group' => 'Homepage · Serving', 'width' => 'col-12'],

            // Homepage — CTA
            'home.cta_eyebrow' => ['label' => 'CTA — Eyebrow', 'type' => 'text', 'group' => 'Homepage · Call To Action'],
            'home.cta_title' => ['label' => 'CTA — Heading', 'type' => 'text', 'group' => 'Homepage · Call To Action'],
            'home.cta_copy' => ['label' => 'CTA — Copy', 'type' => 'textarea', 'group' => 'Homepage · Call To Action', 'width' => 'col-12'],

            // Homepage — Slogan (also used in footer)
            'home.slogan' => ['label' => 'Slogan (hero band + footer)', 'type' => 'text', 'group' => 'Homepage · Slogan', 'width' => 'col-12'],
        ];
    }

    public function index()
    {
        $this->requirePermission('admin.settings.manage');

        $model = model(SiteSettingModel::class);
        $values = [];
        foreach (array_keys($this->definitions()) as $key) {
            $values[$key] = $model->getValue($key, '');
        }

        return $this->render('admin/settings/form', [
            'definitions' => $this->definitions(),
            'values'      => $values,
            'action'      => site_url('admin/site-settings/update'),
            'title'       => 'Site Settings',
        ], 'Site Settings');
    }

    public function update()
    {
        $this->requirePermission('admin.settings.manage');

        $model = model(SiteSettingModel::class);
        foreach ($this->definitions() as $key => $definition) {
            $value = $this->request->getPost($key);
            $type = $definition['type'] ?? 'text';
            if ($type === 'textarea') {
                $value = trim((string) $value);
            } else {
                $value = trim((string) $value);
            }

            $model->setValue($key, $value, 'text');
        }

        service('auditLogger')->record('Site Settings', 'site_settings', null, 'updated', [], $this->request->getPost());

        return redirect()->to(site_url('admin/site-settings'))->with('success', 'Site settings updated.');
    }
}
