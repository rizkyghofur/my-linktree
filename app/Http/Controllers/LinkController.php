<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function index()
    {
        $links = Link::all();
        return view('links.index', compact('links'));
    }

    public function public()
    {
        $user = \App\Models\User::first();
        $links = Link::all();
        $buttonLinks = $links->where('type', 'button');
        $socialLinks = $links->where('type', 'social');
        return view('links.public', compact('user', 'buttonLinks', 'socialLinks'));
    }

    public function create()
    {
        return view('links.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'url' => 'required|url',
            'type' => 'required|in:button,social',
            'icon' => 'nullable|string'
        ]);

        Link::create($request->all());

        return redirect()->route('links.index')->with('success', 'Link created successfully.');
    }

    public function edit(Link $link)
    {
        return view('links.edit', compact('link'));
    }

    public function update(Request $request, Link $link)
    {
        $request->validate([
            'title' => 'required',
            'url' => 'required|url',
            'type' => 'required|in:button,social',
            'icon' => 'nullable|string'
        ]);

        $link->update($request->all());

        return redirect()->route('links.index')->with('success', 'Link updated successfully.');
    }

    public function destroy(Link $link)
    {
        $link->delete();

        return redirect()->route('links.index')->with('success', 'Link deleted successfully.');
    }
}
