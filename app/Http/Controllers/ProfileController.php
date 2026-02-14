<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'description' => 'nullable|string',
            'public_theme' => 'required|string|in:default,ocean,sunset,dark,minimal',
            'site_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048', // 2MB Max
            'favicon' => 'nullable|image|mimes:ico,png,jpg,svg|max:1024', // 1MB Max
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->description = $request->description;
        $user->public_theme = $request->public_theme;
        $user->site_title = $request->site_title;
        $user->meta_description = $request->meta_description;

        if ($request->hasFile('favicon')) {
            $path = $request->file('favicon')->store('favicons', 'public');
            $user->favicon_path = $path;
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $user->photo_path = $path;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}
