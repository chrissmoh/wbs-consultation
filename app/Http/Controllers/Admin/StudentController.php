<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $students = Student::withCount('consultationRequests')
            ->when(! empty($validated['search']), function ($q) use ($validated) {
                $search = $validated['search'];
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('matric_number', 'like', "%{$search}%");
            })
            ->orderBy('full_name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function show(Student $student): View
    {
        $student->load(['consultationRequests.researchTopic', 'consultationRequests.schedule.slot']);

        return view('admin.students.show', compact('student'));
    }
}
