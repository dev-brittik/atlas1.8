<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\Http\Request;

class CaseStudyController extends Controller
{
    public function index()
    {
        $page_data['case_studies'] = CaseStudy::latest('id')->paginate(9)->appends(request()->query());
        return view('website::case_study.index', $page_data);
    }

    public function show($slug)
    {
        $page_data['case_study'] = CaseStudy::where('slug', $slug)->firstOrFail();
        return view('website::case_study.show', $page_data);
    }
}
