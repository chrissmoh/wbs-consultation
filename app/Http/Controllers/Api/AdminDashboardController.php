<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ConsultationSlot;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Get complete dashboard data
     */
    public function getDashboard(Request $request): JsonResponse
    {
        // Check if user is admin
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_requests' => ConsultationRequest::count(),
            'pending' => ConsultationRequest::byStatus('pending')->count(),
            'under_review' => ConsultationRequest::byStatus('under_review')->count(),
            'scheduled' => ConsultationRequest::byStatus('scheduled')->count(),
            'completed' => ConsultationRequest::byStatus('completed')->count(),
            'cancelled' => ConsultationRequest::byStatus('cancelled')->count(),
            'high_urgency' => ConsultationRequest::urgent()->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'total_students' => Student::count(),
            'available_slots' => ConsultationSlot::available()->count(),
        ];

        $recentRequests = ConsultationRequest::with(['student', 'researchTopic'])
            ->latest()
            ->take(10)
            ->get();

        $upcomingSchedules = ConsultationSchedule::with(['consultationRequest.student', 'slot'])
            ->join('consultation_slots', 'consultation_slots.id', '=', 'consultation_schedules.consultation_slot_id')
            ->where('consultation_schedules.status', 'scheduled')
            ->where('consultation_slots.slot_date', '>=', now()->toDateString())
            ->orderBy('consultation_slots.slot_date')
            ->orderBy('consultation_slots.start_time')
            ->select('consultation_schedules.*')
            ->take(5)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_requests' => $recentRequests,
            'upcoming_schedules' => $upcomingSchedules,
        ], 200);
    }

    /**
     * Get consultation requests
     */
    public function getConsultationRequests(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);
        $status = $request->query('status');

        $query = ConsultationRequest::with(['student', 'researchTopic'])
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $requests = $query->paginate($limit, ['*'], 'page', $page);

        return response()->json($requests, 200);
    }

    /**
     * Get schedules
     */
    public function getSchedules(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);
        $status = $request->query('status');

        $query = ConsultationSchedule::with([
            'consultationRequest.student',
            'slot'
        ])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $schedules = $query->paginate($limit, ['*'], 'page', $page);

        return response()->json($schedules, 200);
    }

    /**
     * Get statistics with monthly breakdown
     */
    public function getStatistics(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $monthlyStats = ConsultationRequest::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $statusBreakdown = ConsultationRequest::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return response()->json([
            'monthly_stats' => $monthlyStats,
            'status_breakdown' => $statusBreakdown,
        ], 200);
    }
}
