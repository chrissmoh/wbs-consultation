<?php

namespace App\Http\Controllers\Admin;

use App\Models\Training;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingManagementController extends Controller
{
    public function index(): View
    {
        $trainings = Training::orderBy('start_date')->orderBy('created_at', 'desc')->get();
        return view('admin.trainings.index', compact('trainings'));
    }

    public function create(): View
    {
        return view('admin.trainings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:trainings',
            'description' => 'required|string',
            'content' => 'required|string',
            'duration' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'modules' => 'required|string',
            'outcomes' => 'required|string',
            'instructor_name' => 'required|string|max:255',
            'instructor_bio' => 'required|string',
            'schedule' => 'required|string',
            'location' => 'required|string|max:255',
            'max_participants' => 'required|integer|min:1',
            'current_participants' => 'integer|min:0',
            'image_url' => 'nullable|url|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Handle JSON fields
        $modules = [];
        if ($validated['modules']) {
            $modules = json_decode($validated['modules'], true) ?? [];
        }

        $outcomes = [];
        if ($validated['outcomes']) {
            $outcomes = json_decode($validated['outcomes'], true) ?? [];
        }

        $schedule = [];
        if ($validated['schedule']) {
            $schedule = json_decode($validated['schedule'], true) ?? [];
        }

        // Create training with processed data
        Training::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'description' => $validated['description'],
            'content' => $validated['content'],
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'level' => $validated['level'],
            'modules' => $modules,
            'outcomes' => $outcomes,
            'instructor_name' => $validated['instructor_name'],
            'instructor_bio' => $validated['instructor_bio'],
            'schedule' => $schedule,
            'location' => $validated['location'],
            'max_participants' => $validated['max_participants'],
            'current_participants' => $validated['current_participants'] ?? 0,
            'image_url' => $validated['image_url'],
            'is_active' => $validated['is_active'] ?? true,
            'is_featured' => $validated['is_featured'] ?? false,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        return redirect()->route('admin.trainings.index')
            ->with('success', 'Training program created successfully.');
    }

    public function show(Training $training): View
    {
        return view('admin.trainings.show', compact('training'));
    }

    public function edit(Training $training): View
    {
        return view('admin.trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:trainings,slug,' . $training->id,
            'description' => 'required|string',
            'content' => 'required|string',
            'duration' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'modules' => 'required|string',
            'outcomes' => 'required|string',
            'instructor_name' => 'required|string|max:255',
            'instructor_bio' => 'required|string',
            'schedule' => 'required|string',
            'location' => 'required|string|max:255',
            'max_participants' => 'required|integer|min:1',
            'current_participants' => 'integer|min:0',
            'image_url' => 'nullable|url|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Handle JSON fields
        $modules = [];
        if ($validated['modules']) {
            $modules = json_decode($validated['modules'], true) ?? [];
        }

        $outcomes = [];
        if ($validated['outcomes']) {
            $outcomes = json_decode($validated['outcomes'], true) ?? [];
        }

        $schedule = [];
        if ($validated['schedule']) {
            $schedule = json_decode($validated['schedule'], true) ?? [];
        }

        // Update training with processed data
        $training->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'description' => $validated['description'],
            'content' => $validated['content'],
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'level' => $validated['level'],
            'modules' => $modules,
            'outcomes' => $outcomes,
            'instructor_name' => $validated['instructor_name'],
            'instructor_bio' => $validated['instructor_bio'],
            'schedule' => $schedule,
            'location' => $validated['location'],
            'max_participants' => $validated['max_participants'],
            'current_participants' => $validated['current_participants'] ?? 0,
            'image_url' => $validated['image_url'],
            'is_active' => $validated['is_active'] ?? true,
            'is_featured' => $validated['is_featured'] ?? false,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        return redirect()->route('admin.trainings.index')
            ->with('success', 'Training program updated successfully.');
    }

    public function destroy(Training $training)
    {
        $training->delete();

        return redirect()->route('admin.trainings.index')
            ->with('success', 'Training program deleted successfully.');
    }
}
