<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSeo;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class PageSeoController extends Controller
{
    public function index($slug)
    {
        $page = Page::with('seo')->where('slug', $slug)->firstOrFail();

        $page_data['seo']  = $page->seo ?? null;
        $page_data['page'] = $page;

        return view($page->seo ? 'backend::pages.seo_edit' : 'backend::pages.seo', $page_data);
    }

    public function update(Request $request, $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'meta_title'       => 'required|string',
            'meta_keywords'    => 'nullable|json',
            'meta_keywords.*'  => 'required|string',
            'meta_description' => 'nullable|string',
            'meta_robot'       => 'nullable|string',
            'json_data'        => 'nullable|json',
            'canonical_url'    => 'nullable|string',
            'custom_url'       => 'nullable|string',
            'og_title'         => 'nullable|string',
            'og_description'   => 'nullable|string',
            'og_image'         => 'nullable|file|mimes:jpg,png,webp,jpeg,svg',
        ]);

        $validated['page_id'] = $page->id;

        if ($request->hasFile('og_image')) {
            $validated['og_image'] = FileUploader::upload($request->file('og_image'), 'page_seo/icon');
        }

        PageSeo::updateOrCreate(['page_id' => $page->id], $validated);
        return redirect()->back()->with('success', get_phrase('Page seo has been set.'));
    }
}
