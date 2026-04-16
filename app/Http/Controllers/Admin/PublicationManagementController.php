<?php

namespace App\Http\Controllers\Admin;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class PublicationManagementController extends Controller
{
    public function index()
    {
        $publications = Publication::orderByDesc('created_at')->get();
        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        return view('admin.publications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'pdf_url' => 'nullable|url',
            'price' => 'nullable|numeric',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('publications', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        Publication::create($validated);

        return redirect()->route('admin.publications.index')->with('success', 'Publication created successfully');
    }

    public function edit(Publication $publication)
    {
        return view('admin.publications.edit', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'pdf_url' => 'nullable|url',
            'price' => 'nullable|numeric',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('publications', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        $publication->update($validated);

        return redirect()->route('admin.publications.index')->with('success', 'Publication updated successfully');
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        return redirect()->route('admin.publications.index')->with('success', 'Publication deleted successfully');
    }
}
