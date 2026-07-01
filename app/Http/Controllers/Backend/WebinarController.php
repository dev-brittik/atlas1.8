<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class WebinarController extends Controller
{
    public function index()
    {
        $page_data['webinars'] = Webinar::paginate(12)->appends(request()->query());
        return view('backend::webinar.index', $page_data);
    }

    public function create()
    {
        return view('backend::webinar.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => slugify($request->title)]);

        $validated = $request->validate([
            'title'        => 'required|string|unique:webinars',
            'slug'         => 'required|string|unique:webinars',
            'host'         => 'required|string',
            'link'         => 'required|string|url',
            'description'  => 'required|string',
            'publish_date' => 'nullable|date',
            'status'       => 'required|in:private,upcoming,completed',
            'thumbnail'    => 'required|file|mimes:jpg,jpeg,png,webp',
        ]);

        $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'webinar/thumbnail');

        Webinar::create($validated);
        return redirect()->back()->with('success', get_phrase('Webinar has been created.'));
    }

    public function edit($id)
    {
        $page_data['webinar'] = Webinar::findOrFail($id);
        return view('backend::webinar.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $webinar = Webinar::findOrFail($id);

        $request->merge(['slug' => slugify($request->title)]);

        $validated = $request->validate([
            'title'        => 'required|string|unique:webinars,title,' . $id,
            'slug'         => 'required|string|unique:webinars,slug,' . $id,
            'host'         => 'required|string',
            'link'         => 'required|string|url',
            'description'  => 'required|string',
            'publish_date' => 'nullable|date',
            'status'       => 'required|in:private,upcoming,completed',
            'thumbnail'    => 'nullable|file|mimes:jpg,jpeg,png,webp',
        ]);

        if ($request->hasFile('recording_path')) {
            $validated['recording_path'] = FileUploader::upload($request->recording_path, 'webinar/recording');
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'webinar/thumbnail');
        }

        $webinar->update($validated);
        return redirect()->back()->with('success', get_phrase('Webinar has been updated.'));
    }

    public function delete($id)
    {
        $webinar = Webinar::findOrFail($id);
        $webinar->delete();

        return redirect()->back()->with('success', get_phrase('Webinar has been deleted.'));
    }
}
