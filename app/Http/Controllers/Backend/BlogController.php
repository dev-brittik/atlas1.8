<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Services\DomContentService;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::query()->with('category', 'author');

        if (request()->has('search') && request('search')) {
            $blogs->where('title', 'like', '%' . request('search') . '%');
        }

        $page_data['blogs'] = $blogs->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::blogs.index', $page_data);
    }

    public function create()
    {
        $page_data['categories'] = BlogCategory::get();
        return view('backend::blogs.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'             => 'required|string|unique:blogs,title',
            'slug'              => 'required|string|unique:blogs,slug',
            'short_description' => 'nullable|string',
            'category_id'       => 'required|exists:blog_categories,id',
            'is_featured'       => 'nullable|boolean',
            'is_commentable'    => 'nullable|boolean',
            'read_time'         => 'required|numeric',
            'thumbnail'         => 'nullable|file|mimes:jpg,png,svg,webp',
            'tags'              => 'nullable|json',
            'content'           => 'required',
            'status'            => 'nullable|boolean',
        ]);

        $validated['author_id'] = auth()->user()->id;
        $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'blogs/thumbnail');

        if ($request->content) {
            $validated['content'] = DomContentService::processContent($request->content, "blogs/{$validated['slug']}");
        }

        Blog::create($validated);
        return to_route('manage.blogs')->with('success', get_phrase('Blog has been created.'));
    }

    public function edit($slug)
    {
        $page_data['blog']       = Blog::where('slug', $slug)->firstOrFail();
        $page_data['categories'] = BlogCategory::get();

        return view('backend::blogs.edit', $page_data);
    }

    public function update(Request $request, $slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'             => 'required|string|unique:blogs,title,' . $blog->id,
            'slug'              => 'required|string|unique:blogs,slug,' . $blog->id,
            'short_description' => 'nullable|string',
            'category_id'       => 'required|exists:blog_categories,id',
            'is_featured'       => 'nullable|boolean',
            'is_commentable'    => 'nullable|boolean',
            'read_time'         => 'required|numeric',
            'thumbnail'         => 'nullable|file|mimes:jpg,png,svg,webp',
            'tags'              => 'nullable|json',
            'content'           => 'required',
            'status'            => 'nullable|boolean',
        ]);

        $validated['author_id']      = auth()->user()->id;
        $validated['is_featured']    = isset($validated['is_featured']) ? 1 : 0;
        $validated['is_commentable'] = isset($validated['is_commentable']) ? 1 : 0;
        $validated['status']         = isset($validated['status']) ? 1 : 0;

        if ($request->content) {
            $validated['content'] = DomContentService::processContent($request->content, "blogs/{$validated['slug']}");
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'blogs/thumbnail');
        }

        $blog->update($validated);
        return to_route('manage.blogs')->with('success', get_phrase('Blog has been created.'));
    }

    public function delete($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->back()->with('success', get_phrase('Blog has been deleted.'));
    }

    public function toggle($id = null)
    {
        if (! $id) {
            return response()->json(['error' => get_phrase('Something went wrong.')]);
        }

        $blog = Blog::find($id);
        if (! $blog) {
            return response()->json(['error' => get_phrase('Data not found.')]);
        }

        $blog->update(['status' => ! $blog->status]);
        return response()->json(['success' => get_phrase('Changes has been saved.')]);
    }
}