<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $page_data['blogs'] = Blog::where('status', 1)->latest('id')->paginate('9')->appends(request()->query());
        return view('website::blog.index', $page_data);
    }

    public function show($slug)
    {
        $blog = Blog::where('status', 1)->with('category')->where('slug', $slug)->firstOrFail();

        $page_data['blog']          = $blog;
        $page_data['related_blogs'] = BlogCategory::find($blog->category_id)->blogs()->where('id', '!=', $blog->id)->take(3)->get();

        return view('website::blog.show', $page_data);
    }
}
