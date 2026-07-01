<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Product;
use App\Services\FileUploader;
use App\Services\DomContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CaseStudyController extends Controller
{
    public function index()
    {
        $page_data['case_studies'] = CaseStudy::with('product')->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::case_studies.index', $page_data);
    }

    public function create()
    {
        $page_data['products'] = Product::where('status', 1)->get();
        return view('backend::case_studies.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'       => 'required|string|unique:case_studies',
            'slug'        => 'required|string|unique:case_studies',
            'product_id'  => 'required|exists:products,id',
            'description' => 'required|string',
            'content'     => 'nullable|string',
            'thumbnail'   => 'nullable|file|mimes:jpg,png,jpeg,svg,webp',
        ]);

        if ($request->content) {
            $validated['content'] = DomContentService::processContent($request->content, "case_studies/{$validated['slug']}");
        }

        $validated['thumbnail'] = FileUploader::upload($request->thumbnail, 'case_studies/thumbnail');

        CaseStudy::create($validated);
        return to_route('case.studies')->with('success', get_phrase('Case study has been created.'));
    }

    public function edit($slug)
    {
        $page_data['case_study'] = CaseStudy::where('slug', $slug)->firstOrFail();
        $page_data['products'] = Product::where('status', 1)->get();


        return view('backend::case_studies.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $case_study = CaseStudy::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'       => 'required|string|unique:case_studies,title,' . $id,
            'slug'        => 'required|string|unique:case_studies,slug,' . $id,
            'product_id'  => 'required|numeric',
            'description' => 'required|string',
            'content'     => 'nullable|string',
            'thumbnail'   => 'nullable|file|mimes:jpg,png,jpeg,svg,webp',
        ]);

        if ($request->content) {
            $validated['content'] = DomContentService::processContent($request->content, "case_studies/{$validated['slug']}");
        }

        $validated['thumbnail'] = $request->hasFile('thumbnail') ? FileUploader::upload($request->thumbnail, 'case_studies/thumbnail') : $case_study->thumbnail;

        $case_study->update($validated);
        return to_route('case.studies')->with('success', get_phrase('Case study has been updated.'));
    }

    public function delete($id)
    {
        $case_study = CaseStudy::findOrFail($id);
        $case_study->delete();

        return redirect()->back()->with('success', get_phrase('Case study has been deleted.'));
    }
}
