<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $package = Package::query();
        if (request()->has('search') && request('search')) {
            $package->where('title', 'like', '%' . request('search') . '%');
        }

        $page_data['packages'] = $package->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::packages.index', $page_data);
    }

    public function show($id)
    {
        $page_data['package']  = Package::with('services')->findOrFail($id);
        $page_data['services'] = Service::get();

        return view('backend::packages.show', $page_data);
    }

    public function create()
    {
        return view('backend::packages.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'      => 'required|string|unique:products,title',
            'slug'       => 'required|string|unique:products,slug',
            'sub_title'  => 'nullable|string',
            'price'      => 'required|numeric',
            'discount'   => 'nullable|numeric',
        ]);

        Package::create($validated);
        return redirect()->back()->with('success', get_phrase('Product has been created.'));
    }

    public function edit($id)
    {
        $page_data['package']  = Package::findOrFail($id);
        return view('backend::packages.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->merge(['slug' => Str::slug($request->title)]);
        $validated = $request->validate([
            'title'      => 'required|string|unique:products,title,' . $id,
            'slug'       => 'required|string|unique:products,slug,' . $id,
            'sub_title'  => 'nullable|string',
            'price'      => 'required|numeric',
            'discount'   => 'nullable|numeric',
        ]);

        $package->update($validated);
        return redirect()->back()->with('success', get_phrase('Product has been updated.'));
    }

    public function delete($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return redirect()->back()->with('success', get_phrase('Product has been deleted.'));
    }

    public function include_services(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $services = $request->services ?? [];
        $package->services()->sync($services);

        return redirect()->back()->with('success', get_phrase('Service has been included.'));
    }
}
