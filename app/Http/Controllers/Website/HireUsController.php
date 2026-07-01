<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class HireUsController extends Controller
{
    public function index()
    {
        $page_data['products'] = Product::where('status', 1)->pluck('title')?->toArray() ?? [];
        $page_data['packages'] = Package::where('status', 1)->get();
        $page_data['services'] = Service::get();

        return view('website::hire_us.index', $page_data);
    }

    public function fetch_services(Request $request)
    {
        $product = Product::with(['packages', 'services'])->find($request->product_id);
        if (! $product) {
            return response()->json(['error' => get_phrase('Failed to load content.')]);
        }

        return response()->json([
            'html' => [
                'elem'    => '.our-services',
                'content' => view('website::hire_us.packages_and_services',
                    ['packages' => $product->packages, 'product' => $product]
                )->render(),
            ],
        ]);
    }
}
