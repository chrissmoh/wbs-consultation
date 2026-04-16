<?php

namespace App\Http\Controllers\Admin;

use App\Models\HomePage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomePageManagementController extends Controller
{
    public function index(): View
    {
        $homePages = HomePage::orderBy('created_at', 'desc')->get();
        return view('admin.home-pages.index', compact('homePages'));
    }

    public function create(): View
    {
        return view('admin.home-pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'hero_button_text' => 'required|string|max:255',
            'hero_button_link' => 'required|string|max:255',
            'about_section_title' => 'required|string|max:255',
            'about_section_content' => 'required|string',
            'services_title' => 'required|string|max:255',
            'services_items' => 'required|array',
            'testimonials_title' => 'required|string|max:255',
            'testimonials' => 'required|array',
            'stats_title' => 'required|string|max:255',
            'stats_items' => 'required|array',
            'cta_title' => 'required|string|max:255',
            'cta_content' => 'required|string',
            'cta_button_text' => 'required|string|max:255',
            'cta_button_link' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        HomePage::create($validated);

        return redirect()->route('admin.home-pages.index')
            ->with('success', 'Home page created successfully.');
    }

    public function show(HomePage $homePage): View
    {
        return view('admin.home-pages.show', compact('homePage'));
    }

    public function edit(HomePage $homePage): View
    {
        return view('admin.home-pages.edit', compact('homePage'));
    }

    public function update(Request $request, HomePage $homePage)
    {
        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'hero_button_text' => 'required|string|max:255',
            'hero_button_link' => 'required|string|max:255',
            'about_section_title' => 'required|string|max:255',
            'about_section_content' => 'required|string',
            'services_title' => 'required|string|max:255',
            'services_items' => 'required|array',
            'testimonials_title' => 'required|string|max:255',
            'testimonials' => 'required|array',
            'stats_title' => 'required|string|max:255',
            'stats_items' => 'required|array',
            'cta_title' => 'required|string|max:255',
            'cta_content' => 'required|string',
            'cta_button_text' => 'required|string|max:255',
            'cta_button_link' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $homePage->update($validated);

        return redirect()->route('admin.home-pages.index')
            ->with('success', 'Home page updated successfully.');
    }

    public function destroy(HomePage $homePage)
    {
        $homePage->delete();

        return redirect()->route('admin.home-pages.index')
            ->with('success', 'Home page deleted successfully.');
    }
}
