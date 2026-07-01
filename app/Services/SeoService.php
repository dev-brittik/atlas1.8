<?php
namespace App\Services;

use App\Models\Page;
use App\Models\PageSeo;

class SeoService
{
    public static function generatePageSeo()
    {
        $url = request()->segments() ? implode('/', request()->segments()) : 'home';
        $seo = optional(Page::with('seo')->where('route', $url)->first()?->seo);

        return (object) [
            'meta_title'       => $seo->meta_title ? $seo->meta_title . ' | ' . config('app.name') : config('app.name'),
            'meta_keywords'    => ! empty($seo->meta_keywords) ? implode(',', array_column(json_decode($seo->meta_keywords, true) ?? [], 'value')) : '',
            'meta_description' => $seo->meta_description ?? '',
            'meta_robot'       => $seo->meta_robot ?? 'index, follow',
            'canonical_url'    => $seo->canonical_url ?? url()->current(),
            'custom_url'       => $seo->custom_url ?? '',
            'og_title'         => $seo->og_title ?? $seo->meta_title ?? '',
            'og_description'   => $seo->og_description ?? $seo->meta_description ?? '',
            'og_image'         => $seo->og_image ? get_image($seo->og_image) : get_image('empty'),
            'json_data'        => $seo->json_data ?? '',
        ];
    }
}
