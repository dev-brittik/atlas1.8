<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->with('role');

        if (request()->has('search') && request('search')) {
            $users->where('name', 'like', '%' . request('search') . '%')
                ->orWhere('email', 'like', '%' . request('search') . '%');
        }

        $page_data['users'] = $users->latest('id')->paginate(20)->appends(request()->query());
        return view('backend::users.index', $page_data);
    }

    public function create()
    {
        $page_data['roles'] = Role::whereNot('slug', 'super-admin')->get();
        return view('backend::users.create', $page_data);
    }

    public function store(Request $request)
    {
        $super_admin_id = Role::where('title', 'super-admin')->value('id');

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', Password::defaults()],
            'role_id'  => 'required|exists:roles,id|not_in:' . $super_admin_id,
        ]);

        User::create($validated);
        return redirect()->route('users')->with('success', get_phrase('User has been created.'));
    }

    public function edit($id)
    {
        $page_data['user']  = User::findOrFail($id);
        $page_data['roles'] = Role::whereNot('slug', 'super-admin')->get();

        return view('backend::users.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $user           = User::findOrFail($id);
        $super_admin_id = Role::where('title', 'super-admin')->value('id');

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|string|lowercase|email|max:255|unique:users,email,' . $id,
            'role_id' => 'required|exists:roles,id|not_in:' . $super_admin_id,
        ]);

        $user->update($validated);
        return redirect()->route('users')->with('success', get_phrase('User has been updated.'));
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users')->with('success', get_phrase('User has been deleted.'));
    }

}
