<?php

namespace App\Http\Controllers\Api;

use App\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class InternshipApplicationController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->query('page', 1);
        
        $applications = InternshipApplication::orderByDesc('created_at')
            ->paginate(10, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $applications->items(),
            'total' => $applications->total(),
            'per_page' => $applications->perPage(),
            'current_page' => $applications->currentPage(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'university' => 'required|string|max:255',
            'course_of_study' => 'required|string|max:255',
            'year_of_study' => 'required|string|max:50',
            'cv_path' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'cover_message' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $validator->validated();

            if ($request->hasFile('cv_path')) {
                $path = $request->file('cv_path')->store('internship-cvs', 'public');
                $data['cv_path'] = $path;
            }

            $application = InternshipApplication::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully',
                'data' => $application
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error submitting application: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $application = InternshipApplication::find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function update(Request $request, $id)
    {
        $application = InternshipApplication::find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,accepted,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $application->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Application updated successfully',
            'data' => $application
        ]);
    }
}
