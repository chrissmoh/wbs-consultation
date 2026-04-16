<?php

namespace App\Http\Controllers\Api;

use App\Models\ConsultationRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class ConsultationRequestController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->query('page', 1);
        
        $requests = ConsultationRequest::orderByDesc('created_at')
            ->paginate(10, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $requests->items(),
            'total' => $requests->total(),
            'per_page' => $requests->perPage(),
            'current_page' => $requests->currentPage(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'topic' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $consultationRequest = ConsultationRequest::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'topic' => $request->topic,
                'message' => $request->message,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Consultation request submitted successfully',
                'data' => $consultationRequest
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error submitting request: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $consultationRequest = ConsultationRequest::find($id);

        if (!$consultationRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Request not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $consultationRequest
        ]);
    }
}
