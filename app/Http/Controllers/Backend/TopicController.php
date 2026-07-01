<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Topic;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TopicController extends Controller
{
    public function create()
    {
        $page_data['products']     = Product::get();
        $page_data['product_slug'] = request()->query('product');

        return view('backend::topics.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $data = $request->validate([
            'title'       => 'required|string|unique:topics,title',
            'slug'        => 'required|string|unique:topics,slug',
            'product_id'  => 'required|exists:products,id',
            'description' => 'nullable|string',
            'icon'        => 'nullable|file|mimes:jpg,jpeg,png,svg,webp',
            'status'      => 'required|boolean',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = FileUploader::upload($request->icon, 'topics');
        }

        Topic::create($data);
        return redirect()->back()->with('success', get_phrase('Topic created successfully'));
    }

    public function edit($id)
    {
        $page_data['topic']    = Topic::findOrFail($id);
        $page_data['products'] = Product::get();

        return view('backend::topics.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $topic = Topic::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $data = $request->validate([
            'title'       => 'required|string|unique:topics,title,' . $id,
            'slug'        => 'required|string|unique:topics,slug,' . $id,
            'product_id'  => 'required|exists:products,id',
            'description' => 'nullable|string',
            'icon'        => 'nullable|file|mimes:jpg,jpeg,png,svg,webp',
            'status'      => 'required|boolean',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = FileUploader::upload($request->icon, 'topics');
        }

        $topic->update($data);
        return redirect()->back()->with('success', get_phrase('Topic updated successfully'));
    }

    public function delete($id)
    {
        $topic = Topic::findOrFail($id);
        $topic->delete();

        return redirect()->back()->with('success', get_phrase('Topic deleted successfully'));
    }
    
    public function sort()
    {
        $page_data['topics'] = Topic::where('product_id', request()->query('product_id'))->orderBy('order', 'asc')->get();
        return view('backend::topics.sort', $page_data);
    }
    
    public function sort_update(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:topics,id'
        ]);
        
        foreach ($validated['ids'] as $key => $id) {
            Topic::where('id', $id)->update(['order' => $key++]);
        }
        
        return response()->json([
            'success' => get_phrase('Changes has been saved.'),
            'reload' => true
        ]);
    }
}