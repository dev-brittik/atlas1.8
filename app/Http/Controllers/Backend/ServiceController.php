<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $service = Service::query();
        if (request()->has('search') && request('search')) {
            $service->where('title', 'like', '%' . request('search') . '%');
        }

        $page_data['services'] = $service->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::services.index', $page_data);
    }

    public function create()
    {
        return view('backend::services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|unique:services,title',
            'description' => 'required|string',
            'price'       => 'required|numeric',
        ]);

        Service::create($validated);
        return redirect()->back()->with('success', get_phrase('Service has been created.'));
    }

    public function edit($id)
    {
        $page_data['service']  = Service::findOrFail($id);
        return view('backend::services.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|unique:services,title,' . $id,
            'description' => 'required|string',
            'price'       => 'required|numeric',
        ]);

        $service->update($validated);
        return redirect()->back()->with('success', get_phrase('Service has been updated.'));
    }

    public function delete($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->back()->with('success', get_phrase('Service has been deleted.'));
    }
}
