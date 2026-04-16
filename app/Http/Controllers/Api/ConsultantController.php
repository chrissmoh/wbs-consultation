<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsultantController extends Controller
{
    /**
     * Get all consultants
     */
    public function index(): JsonResponse
    {
        $consultants = Consultant::where('is_active', true)
            ->get(['id', 'name', 'email', 'specialties', 'bio', 'hourly_rate']);

        return response()->json($consultants, 200);
    }

    /**
     * Get consultant by ID
     */
    public function show($id): JsonResponse
    {
        $consultant = Consultant::findOrFail($id);
        return response()->json($consultant, 200);
    }

    /**
     * Create consultant (Admin only)
     */
    public function store(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:consultants'],
            'phone' => ['required', 'phone'],
            'specialties' => ['required', 'array'],
            'bio' => ['nullable', 'string'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'availability_notes' => ['nullable', 'string'],
        ]);

        $consultant = Consultant::create($validated);

        return response()->json([
            'message' => 'Consultant created successfully',
            'consultant' => $consultant,
        ], 201);
    }

    /**
     * Update consultant (Admin only)
     */
    public function update(Request $request, $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $consultant = Consultant::findOrFail($id);

        $validated = $request->validate([
            'name' => ['string', 'max:255'],
            'email' => ['email', 'unique:consultants,email,' . $id],
            'phone' => ['phone'],
            'specialties' => ['array'],
            'bio' => ['nullable', 'string'],
            'hourly_rate' => ['numeric', 'min:0'],
            'availability_notes' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $consultant->update($validated);

        return response()->json([
            'message' => 'Consultant updated successfully',
            'consultant' => $consultant,
        ], 200);
    }

    /**
     * Delete consultant (Admin only)
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $consultant = Consultant::findOrFail($id);
        $consultant->delete();

        return response()->json([
            'message' => 'Consultant deleted successfully',
        ], 200);
    }

    /**
     * Get consultant availability
     */
    public function availability($id): JsonResponse
    {
        $consultant = Consultant::findOrFail($id);
        $slots = $consultant->slots()->where('is_available', true)->get();

        return response()->json([
            'consultant' => $consultant,
            'available_slots' => $slots,
        ], 200);
    }
}
