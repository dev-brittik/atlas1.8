<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::query()->orderBy('order', 'asc');

        if (request()->has('search') && request('search')) {
            $product->where('title', 'like', '%' . request('search') . '%');
        }

        $page_data['products'] = $product->paginate(20)->appends(request()->query());
        return view('backend::products.index', $page_data);
    }

    public function create()
    {
        return view('backend::products.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'         => 'required|string|unique:products',
            'slug'          => 'required|string|unique:products',
            'sub_title'     => 'nullable|string',
            'price'         => 'nullable|numeric',
            'description'   => 'nullable|string',
            'icon'          => 'nullable|file|mimes:jpg,png,jpeg,svg,webp',
            'purchase_link' => 'nullable|string|unique:products',
            'demo_link'     => 'nullable|string|unique:products',
        ]);

        $validated['icon'] = FileUploader::upload($request->icon, 'products/icon');

        Product::create($validated);
        return redirect()->back()->with('success', get_phrase('Product has been created.'));
    }

    public function edit($id)
    {
        $page_data['product'] = Product::findOrFail($id);
        return view('backend::products.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'         => 'required|string|unique:products,title,' . $product->id,
            'slug'          => 'required|string|unique:products,slug,' . $product->id,
            'sub_title'     => 'nullable|string',
            'price'         => 'nullable|numeric',
            'description'   => 'nullable|string',
            'icon'          => 'nullable|file|mimes:jpg,png,jpeg,svg,webp',
            'purchase_link' => 'nullable|string|unique:products,purchase_link,' . $product->id,
            'demo_link'     => 'nullable|string|unique:products,demo_link,' . $product->id,
        ]);

        $validated['icon'] = $request->hasFile('icon') ? FileUploader::upload($request->icon, 'products/icon') : $product->icon;

        $product->update($validated);
        return redirect()->back()->with('success', get_phrase('Product has been updated.'));
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', get_phrase('Product has been deleted.'));
    }

    public function show($slug, $seo = null)
    {
        $product = Product::with(['topics', 'topics.articles'])->where('slug', $slug)->firstOrFail();

        if ($seo && $seo !== 'manage-seo') {
            abort(404);
        }

        $page_data = $seo
        ? [
            'reference_type' => 'product',
            'reference_id'   => $product->id,
            'title'          => $product->title,
            'route'          => Route::currentRouteName(),
        ]
        : ['product' => $product];

        $view = $seo ? 'backend::page_seo.create' : 'backend::products.show';

        return view($view, $page_data);
    }

    public function toggle($id = null, $type = null)
    {
        if (! $id && ! $type) {
            return response()->json(['error' => get_phrase('Something went wrong.')]);
        }

        $product = Product::find($id);
        if (! $product) {
            return response()->json(['error' => get_phrase('Data not found.')]);
        }

        if ($type == 'doc') {
            $product->is_doc_visible = ! $product->is_doc_visible;
        } elseif ($type == 'status') {
            $product->status = ! $product->status;
        }
        $product->save();

        return response()->json(['success' => get_phrase('Changes has been saved.')]);
    }
    
    public function sort()
    {
        $page_data['products'] = Product::orderBy('order', 'asc')->get();
        return view('backend::products.sort', $page_data);
    }
    
    public function sort_update(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:products,id'
        ]);
        
        foreach ($validated['ids'] as $key => $id) {
            Product::where('id', $id)->update(['order' => $key++]);
        }
        
        return response()->json([
            'success' => get_phrase('Changes has been saved.'),
            'reload' => true
        ]);
    }
}
