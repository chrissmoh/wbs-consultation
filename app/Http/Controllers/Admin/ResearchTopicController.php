<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreResearchTopicRequest;
use App\Models\AdminActionLog;
use App\Models\ResearchTopic;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ResearchTopicController extends Controller
{
    public function index(): View
    {
        $topics = ResearchTopic::withCount('consultationRequests')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.topics.index', compact('topics'));
    }

    public function create(): View
    {
        return view('admin.topics.create');
    }

    public function store(StoreResearchTopicRequest $request): RedirectResponse
    {
        ResearchTopic::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Research topic created successfully.');
    }

    public function edit(ResearchTopic $researchTopic): View
    {
        return view('admin.topics.edit', compact('researchTopic'));
    }

    public function update(StoreResearchTopicRequest $request, ResearchTopic $researchTopic): RedirectResponse
    {
        $researchTopic->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Research topic updated.');
    }

    public function destroy(ResearchTopic $researchTopic): RedirectResponse
    {
        if ($researchTopic->consultationRequests()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete topic with existing consultation requests.']);
        }

        $id = $researchTopic->id;
        $researchTopic->delete();
        AdminActionLog::record('research_topic_deleted', ResearchTopic::class, $id, 'Topic deleted');

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Research topic deleted.');
    }
}
