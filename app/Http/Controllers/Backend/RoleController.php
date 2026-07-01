<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $role = Role::query()->with('permissions');

        if (request()->has('search') && request('search')) {
            $role->where('title', 'like', '%' . request('search') . '%');
        }

        $page_data['roles'] = $role->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::roles.index', $page_data);
    }

    public function create()
    {
        $page_data['permissions'] = Permission::get();
        return view('backend::roles.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => slugify($request->title)]);
        $validated = $request->validate([
            'title' => 'required|string|unique:roles',
            'slug'  => 'required|string|unique:roles',
        ]);

        $role = Role::create($validated);

        // update role permission
        $this->manageRolePermission($request->permissions, $role->id);

        return redirect()->back()->with('success', get_phrase('Role has been created.'));
    }

    public function edit($id)
    {
        $page_data['role']        = Role::with('permissions')->findOrFail($id);
        $page_data['permissions'] = Permission::get();

        return view('backend::roles.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->merge(['slug' => slugify($request->title)]);
        $validated = $request->validate([
            'title' => 'required|string|unique:roles,title,' . $id,
            'slug'  => 'required|string|unique:roles,slug,' . $id,
        ]);

        $role->update($validated);

        // update role permission
        $this->manageRolePermission($request->permissions, $role->id);

        return redirect()->back()->with('success', get_phrase('Role has been created.'));
    }

    private function manageRolePermission($permissions, $roleId): void
    {
        $role = Role::findOrFail($roleId);

        $permissions = $permissions ?? [];
        $role->permissions()->sync($permissions);
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->back()->with('success', get_phrase('Role has been deleted.'));
    }
}
