<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyProfileController extends Controller
{
    public function index()
    {
        $page_data['auth'] = Auth::user();
        return view('backend::my_profile.index', $page_data);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string',
            'address' => 'nullable|string',
            'about'   => 'nullable|string',
            'photo'   => 'nullable|file|mimes:jpg,png,jpeg',
        ]);

        if($request->hasFile('photo')){
            $validated['photo'] = FileUploader::upload($request->photo, 'users/photo');
        }

        $user->update($validated);

        return back()->with('success', get_phrase('Profile has been updated'));
    }
}