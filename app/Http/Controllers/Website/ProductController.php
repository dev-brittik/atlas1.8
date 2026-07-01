<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $page_data['products'] = Product::with('pages')->where('status', 1)->orderBy('order', 'asc')->paginate(10)->appends(request()->query());
        return view('website::products.index', $page_data);
    }
}