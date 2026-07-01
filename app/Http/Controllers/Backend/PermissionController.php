<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permission = Permission::query();

        if (request()->has('search') && request('search')) {
            $permission->where('title', 'like', '%' . request('search') . '%')
                ->where('route', 'like', '%' . request('search') . '%');
        }

        $page_data['permissions'] = $permission->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::permissions.index', $page_data);
    }

    public function create()
    {
        return view('backend::permissions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:permissions',
            'route' => 'required|string|unique:permissions',
        ]);

        Permission::create($validated);

        return redirect()->back()->with('success', get_phrase(('Permission has bee created.')));
    }

    public function edit($id)
    {
        $page_data['permission'] = Permission::findOrFail($id);
        return view('backend::permissions.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|unique:permissions,title,' . $id,
            'route' => 'required|string|unique:permissions,route,' . $id,
        ]);

        $permission->update($validated);

        return redirect()->back()->with('success', get_phrase(('Permission has bee updated.')));
    }

    public function delete($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->back()->with('success', get_phrase(('Permission has bee deleted.')));
    }
}
