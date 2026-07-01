<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;

class PageController extends Controller
{
    public function show($segments)
    {
        $page_data['page'] = Page::where('route', $segments)->firstOrFail();
        return view('website::pages.show', $page_data);
    }
}
