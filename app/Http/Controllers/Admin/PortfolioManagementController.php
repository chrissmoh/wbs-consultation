<?php

namespace App\Http\Controllers\Admin;

use App\Models\Portfolio;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioManagementController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        return view('admin.portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:portfolios',
            'description' => 'required|string',
            'content' => 'required|string',
            'client_name' => 'required|string|max:255',
            'project_date' => 'required|string|max:255',
            'technologies' => 'required|string',
            'images' => 'nullable|string',
            'project_url' => 'nullable|url|max:255',
            'category' => 'required|in:research,consulting,training,publication',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        // Handle JSON fields
        $technologies = [];
        if ($validated['technologies']) {
            $technologies = json_decode($validated['technologies'], true) ?? [];
        }

        $images = [];
        if ($validated['images']) {
            $images = json_decode($validated['images'], true) ?? [];
        }

        // Create portfolio item with processed data
        Portfolio::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'description' => $validated['description'],
            'content' => $validated['content'],
            'client_name' => $validated['client_name'],
            'project_date' => $validated['project_date'],
            'technologies' => $technologies,
            'images' => $images,
            'project_url' => $validated['project_url'],
            'category' => $validated['category'],
            'is_featured' => $validated['is_featured'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio item created successfully.');
    }

    public function show(Portfolio $portfolio): View
    {
        return view('admin.portfolios.show', compact('portfolio'));
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:portfolios,slug,' . $portfolio->id,
            'description' => 'required|string',
            'content' => 'required|string',
            'client_name' => 'required|string|max:255',
            'project_date' => 'required|string|max:255',
            'technologies' => 'required|array',
            'images' => 'nullable|array',
            'project_url' => 'nullable|url|max:255',
            'category' => 'required|in:research,consulting,training,publication',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio item updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio item deleted successfully.');
    }
}
