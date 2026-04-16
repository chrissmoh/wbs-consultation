<?php

namespace App\Http\Controllers\Admin;

use App\Models\News;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsManagementController extends Controller
{
    public function index(): View
    {
        $news = News::orderBy('published_at', 'desc')->orderBy('created_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:news',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'author_name' => 'required|string|max:255',
            'author_title' => 'required|string|max:255',
            'category' => 'required|in:research,company news,events,announcements',
            'tags' => 'nullable|string',
            'image_url' => 'nullable|url|max:255',
            'image_alt' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'view_count' => 'integer|min:0',
            'meta_data' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Handle JSON fields
        $tags = [];
        if ($validated['tags']) {
            $tags = json_decode($validated['tags'], true) ?? [];
        }

        $metaData = [];
        if ($validated['meta_data']) {
            $metaData = json_decode($validated['meta_data'], true) ?? [];
        }

        // Create news article with processed data
        News::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author_name' => $validated['author_name'],
            'author_title' => $validated['author_title'],
            'category' => $validated['category'],
            'tags' => $tags,
            'image_url' => $validated['image_url'],
            'image_alt' => $validated['image_alt'],
            'is_featured' => $validated['is_featured'] ?? false,
            'is_published' => $validated['is_published'] ?? false,
            'published_at' => $validated['published_at'],
            'view_count' => $validated['view_count'] ?? 0,
            'meta_data' => $metaData,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'News article created successfully.');
    }

    public function show(News $news): View
    {
        return view('admin.news.show', compact('news'));
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:news,slug,' . $news->id,
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'author_name' => 'required|string|max:255',
            'author_title' => 'required|string|max:255',
            'category' => 'required|in:research,company news,events,announcements',
            'tags' => 'nullable|string',
            'image_url' => 'nullable|url|max:255',
            'image_alt' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'view_count' => 'integer|min:0',
            'meta_data' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Handle JSON fields
        $tags = [];
        if ($validated['tags']) {
            $tags = json_decode($validated['tags'], true) ?? [];
        }

        $metaData = [];
        if ($validated['meta_data']) {
            $metaData = json_decode($validated['meta_data'], true) ?? [];
        }

        // Update news article with processed data
        $news->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author_name' => $validated['author_name'],
            'author_title' => $validated['author_title'],
            'category' => $validated['category'],
            'tags' => $tags,
            'image_url' => $validated['image_url'],
            'image_alt' => $validated['image_alt'],
            'is_featured' => $validated['is_featured'] ?? false,
            'is_published' => $validated['is_published'] ?? false,
            'published_at' => $validated['published_at'],
            'view_count' => $validated['view_count'] ?? 0,
            'meta_data' => $metaData,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'News article updated successfully.');
    }

    public function destroy(News $news)
    {
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News article deleted successfully.');
    }
}
