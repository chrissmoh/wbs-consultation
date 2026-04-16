<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    /**
     * Get analytics dashboard (Admin only)
     */
    public function dashboard(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_requests' => ConsultationRequest::count(),
            'total_scheduled' => ConsultationSchedule::where('status', 'scheduled')->count(),
            'total_completed' => ConsultationSchedule::where('status', 'completed')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('amount'),
        ];

        $monthlyData = ConsultationRequest::selectRaw('MONTH(created_at) as month, COUNT(*) as count, COUNT(CASE WHEN status = "completed" THEN 1 END) as completed')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $consultantPerformance = ConsultationSchedule::selectRaw('consultant_id, COUNT(*) as total, COUNT(CASE WHEN status = "completed" THEN 1 END) as completed')
            ->with('consultant')
            ->groupBy('consultant_id')
            ->orderByDesc('completed')
            ->limit(10)
            ->get();

        $revenueByMonth = Payment::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'stats' => $stats,
            'monthly_data' => $monthlyData,
            'consultant_performance' => $consultantPerformance,
            'revenue_by_month' => $revenueByMonth,
        ], 200);
    }

    /**
     * Get detailed report (Admin only)
     */
    public function report(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $startDate = $request->query('start_date', now()->startOfMonth());
        $endDate = $request->query('end_date', now()->endOfMonth());

        $requests = ConsultationRequest::whereBetween('created_at', [$startDate, $endDate])
            ->with(['student', 'researchTopic', 'schedule', 'payments'])
            ->get();

        $totalValue = Payment::whereHas('consultationRequest', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        })->where('status', 'paid')->sum('amount');

        $completionRate = ConsultationRequest::whereBetween('created_at', [$startDate, $endDate])
            ->count() > 0
            ? (ConsultationSchedule::whereHas('consultationRequest', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })->where('status', 'completed')->count() / ConsultationRequest::whereBetween('created_at', [$startDate, $endDate])->count()) * 100
            : 0;

        return response()->json([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'total_requests' => $requests->count(),
            'total_value' => $totalValue,
            'completion_rate' => round($completionRate, 2),
            'requests' => $requests,
        ], 200);
    }

    /**
     * Get export data (Admin only)
     */
    public function export(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $startDate = $request->query('start_date', now()->startOfMonth());
        $endDate = $request->query('end_date', now()->endOfMonth());

        $requests = ConsultationRequest::whereBetween('created_at', [$startDate, $endDate])
            ->with(['student', 'researchTopic', 'schedule', 'payments'])
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'student' => $req->student?->name,
                    'email' => $req->student?->email,
                    'topic' => $req->researchTopic?->title,
                    'status' => $req->status,
                    'created_at' => $req->created_at,
                    'scheduled_date' => $req->schedule?->slot?->slot_date,
                    'total_paid' => $req->payments?->where('status', 'paid')->sum('amount'),
                ];
            });

        return response()->json([
            'data' => $requests,
            'export_date' => now(),
        ], 200);
    }
}
