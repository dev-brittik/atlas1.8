<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\HtmlBlock;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $query = Page::query();

        if (request()->has('search') && request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }

        if (request()->has('type') && request('type') && request('type') != 'all') {
            $query->where('reference_type', request('type'));
        }

        if (request()->has('content') && request('content') && request('content') != 'all') {
            $query->where('is_html_block', request('content') == 'html-block' ? true : false);
        }

        if (request()->has('product') && request('product') && request('product') != 'all') {
            $product = request()->query('product');
            $query->whereHas('product', function($q) use($product){
                $q->where('slug', $product);
            });
        }

        $page_data['pages'] = $query->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::pages.index', $page_data);
    }

    public function create()
    {
        $page_data['products'] = Product::where('status', 1)->orderBy('order', 'asc')->get();
        return view('backend::pages.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'          => 'required|string|unique:pages,title',
            'slug'           => 'required|string|unique:pages,slug',
            'route'          => 'required|string|unique:pages,route',
            'positions'      => 'nullable|array',
            'positions.*'    => 'nullable|string|in:header,footer',
            'reference_type' => 'required|string',
            'reference_id'   => 'required_if:reference_type,product,case_study|numeric',
            'is_html_block'  => 'required|in:general,html',
        ]);

        $validated['is_html_block']  = $validated['is_html_block'] == 'html' ? true : false;

        Page::create($validated);
        return redirect()->back()->with('success', get_phrase('Page has been created.'));
    }

    public function edit($id)
    {
        $page_data['page']         = Page::findOrFail($id);
        $page_data['products']     = Product::where('status', 1)->orderBy('order', 'asc')->get();
        $page_data['case_studies'] = CaseStudy::get();

        return view('backend::pages.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'          => 'required|string|unique:pages,title,' . $id,
            'slug'           => 'required|string|unique:pages,slug,' . $id,
            'route'          => 'required|string|unique:pages,route,' . $id,
            'positions'      => 'nullable|array',
            'positions.*'    => 'nullable|string|in:header,footer',
            'reference_type' => 'required|string',
            'reference_id'   => 'required_if:reference_type,product,case_study|numeric',
            'is_html_block'  => 'required|in:general,html',
        ]);

        $validated['is_html_block']  = $validated['is_html_block'] == 'html' ? true : false;

        $page->update($validated);
        return redirect()->back()->with('success', get_phrase('Page has been updated.'));
    }

    public function delete($id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        return redirect()->back()->with('success', get_phrase('Page has been deleted.'));
    }

    public function builder($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        if($page->reference_type != 'product'){
            return redirect()->back()->with('warning', get_phrase("Page Builder option is only for product pages."));
        }

        $page_data['page'] = $page;
        $page_data['blocks'] = HtmlBlock::orderBy('title', 'asc')->get();

        return view('backend::pages.builder', $page_data);
    }

    public function builder_store(Request $request, $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'description' => 'required|string',
        ]);

        $page->update(['description' => $validated['description']]);
        return back()->with('success', get_phrase('Page has been updated.'));
    }

    public function fetch_reference(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reference_type' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => get_phrase('Reference type is required.')]);
        }

        $model = "App\\Models\\" . Str::studly($request->reference_type);

        if (! class_exists($model)) {
            return response()->json(['error' => get_phrase('Reference type not found.')]);
        }

        $references = Product::where('status', 1)->orderBy('order', 'asc')->latest('id')->get();
        $content    = $references->map(fn($reference) => "<option value=\"{$reference->id}\">{$reference->title}</option>")->implode('');

        return response()->json([
            'append' => [
                'elem'    => '#reference_id',
                'content' => $content,
                'empty'   => true,
            ],
            'fn'     => "refreshReferences()",
        ]);
    }
}
