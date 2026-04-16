<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ContactRequest;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ConsultationSlot;
use App\Models\InternshipApplication;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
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
            // Website data
            'contact_requests' => ContactRequest::count(),
            'pending_contacts' => ContactRequest::where('status', 'pending')->count(),
            'internship_applications' => InternshipApplication::count(),
            'pending_internships' => InternshipApplication::where('status', 'pending')->count(),
        ];

        $recentRequests = ConsultationRequest::with(['student', 'researchTopic'])
            ->latest()
            ->take(10)
            ->get();

        // Website data
        $recentContactRequests = ContactRequest::latest()->take(5)->get();
        $recentInternshipApplications = InternshipApplication::latest()->take(5)->get();

        // Join to consultation_slots for reliable ordering — avoids subquery issues in strict MySQL modes
        $upcomingSchedules = ConsultationSchedule::with(['consultationRequest.student', 'slot'])
            ->join('consultation_slots', 'consultation_slots.id', '=', 'consultation_schedules.consultation_slot_id')
            ->where('consultation_schedules.status', 'scheduled')
            ->where('consultation_slots.slot_date', '>=', now()->toDateString())
            ->orderBy('consultation_slots.slot_date')
            ->orderBy('consultation_slots.start_time')
            ->select('consultation_schedules.*')
            ->take(5)
            ->get();

        $monthlyStats = ConsultationRequest::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $announcementsOnHome = Announcement::forHomePage()->count();
        $announcementsTotal = Announcement::count();

        return view('admin.dashboard', compact(
            'stats',
            'recentRequests',
            'upcomingSchedules',
            'monthlyStats',
            'announcementsOnHome',
            'announcementsTotal',
            'recentContactRequests',
            'recentInternshipApplications',
        ));
    }
}
