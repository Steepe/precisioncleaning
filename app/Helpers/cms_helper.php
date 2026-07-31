<?php

declare(strict_types=1);

use App\Models\SiteSettingModel;
use Config\Cms;

if (! function_exists('cms_bool')) {
    function cms_bool(mixed $value, bool $default = false): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOL);
    }
}

if (! function_exists('cms_slug')) {
    function cms_slug(string $value): string
    {
        helper('text');

        return url_title(convert_accented_characters($value), '-', true);
    }
}

if (! function_exists('cms_excerpt')) {
    function cms_excerpt(?string $value, int $limit = 160): string
    {
        helper('text');

        return character_limiter(trim(strip_tags((string) $value)), $limit);
    }
}

if (! function_exists('cms_media_url')) {
    function cms_media_url(?int $id): string
    {
        if (empty($id)) {
            return site_url('media/0');
        }

        return site_url('media/' . $id);
    }
}

if (! function_exists('cms_setting')) {
    function cms_setting(string $key, mixed $default = null): mixed
    {
        static $cache = [];

        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        $value = model(SiteSettingModel::class)->getValue($key, $default);
        $cache[$key] = $value;

        return $value;
    }
}

if (! function_exists('cms_config')) {
    function cms_config(): Cms
    {
        return config(Cms::class);
    }
}
