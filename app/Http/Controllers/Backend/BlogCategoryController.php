<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::query()->with('blogs');

        if (request()->has('search') && request('search')) {
            $categories->where('name', 'like', '%' . request('search') . '%');
        }

        $page_data['categories'] = $categories->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::blog_categories.index', $page_data);
    }

    public function create()
    {
        return view('backend::blog_categories.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title' => 'required|string|unique:blog_categories',
            'slug'  => 'nullable|string|unique:blog_categories',
        ]);

        BlogCategory::create($validated);
        return redirect()->back()->with('success', get_phrase('Category has been created.'));
    }

    public function edit($id)
    {
        $page_data['category'] = BlogCategory::findOrFail($id);
        return view('backend::blog_categories.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title' => 'required|string|unique:blog_categories,title,' . $id,
            'slug'  => 'nullable|string|unique:blog_categories,slug,' . $id,
        ]);

        $category->update($validated);
        return redirect()->back()->with('success', get_phrase('Category has been updated.'));
    }

    public function delete($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', get_phrase('Blog category has been deleted.'));
    }
}
