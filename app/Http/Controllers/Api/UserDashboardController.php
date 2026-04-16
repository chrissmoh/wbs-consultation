<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    /**
     * Get user dashboard data
     */
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $stats = [
            'total_requests' => ConsultationRequest::where('user_id', $user->id)->count(),
            'pending' => ConsultationRequest::where('user_id', $user->id)->where('status', 'pending')->count(),
            'scheduled' => ConsultationRequest::where('user_id', $user->id)->where('status', 'scheduled')->count(),
            'completed' => ConsultationRequest::where('user_id', $user->id)->where('status', 'completed')->count(),
            'total_paid' => Payment::whereHas('consultationRequest', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'paid')->sum('amount'),
        ];

        $recentRequests = ConsultationRequest::where('user_id', $user->id)
            ->with(['researchTopic', 'schedule'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingSchedules = ConsultationSchedule::whereHas('consultationRequest', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['consultationRequest', 'slot', 'consultant'])
            ->where('status', 'scheduled')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_requests' => $recentRequests,
            'upcoming_schedules' => $upcomingSchedules,
        ], 200);
    }

    /**
     * Get user consultation requests
     */
    public function userRequests(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);

        $requests = ConsultationRequest::where('user_id', $user->id)
            ->with(['researchTopic', 'schedule', 'payments'])
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);

        return response()->json($requests, 200);
    }

    /**
     * Get user schedules
     */
    public function userSchedules(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);

        $schedules = ConsultationSchedule::whereHas('consultationRequest', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['consultationRequest', 'slot', 'consultant'])
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);

        return response()->json($schedules, 200);
    }

    /**
     * Get user payments
     */
    public function userPayments(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);

        $payments = Payment::whereHas('consultationRequest', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with('consultationRequest')
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);

        return response()->json($payments, 200);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['string', 'max:255'],
            'phone' => ['nullable', 'phone'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user,
        ], 200);
    }
}
