<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveAnnouncementRequest;
use App\Models\AdminActionLog;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->orderByDesc('publish_on_home')
            ->orderBy('sort_order')
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(SaveAnnouncementRequest $request): RedirectResponse
    {
        Announcement::create([
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'category' => $request->validated('category'),
            'publish_on_home' => $request->boolean('publish_on_home'),
            'sort_order' => $request->integer('sort_order', 0),
            'starts_at' => $request->validated('starts_at'),
            'ends_at' => $request->validated('ends_at'),
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement created.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(SaveAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update([
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'category' => $request->validated('category'),
            'publish_on_home' => $request->boolean('publish_on_home'),
            'sort_order' => $request->integer('sort_order', 0),
            'starts_at' => $request->validated('starts_at'),
            'ends_at' => $request->validated('ends_at'),
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $id = $announcement->id;
        $announcement->delete();
        AdminActionLog::record('announcement_deleted', Announcement::class, $id, 'Announcement deleted');

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement deleted.');
    }

    public function toggleHome(Announcement $announcement): RedirectResponse
    {
        $announcement->update([
            'publish_on_home' => ! $announcement->publish_on_home,
        ]);
        AdminActionLog::record(
            'announcement_home_toggled',
            Announcement::class,
            $announcement->id,
            $announcement->publish_on_home ? 'Published on home' : 'Removed from home'
        );

        return back()->with('success', $announcement->publish_on_home
            ? 'Announcement is now visible on the home page.'
            : 'Announcement removed from the home page.');
    }
}
