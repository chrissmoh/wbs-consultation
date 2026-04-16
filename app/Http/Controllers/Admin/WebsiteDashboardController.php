<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Models\Publication;
use App\Models\Program;
use App\Models\Admission;
use App\Models\Announcement;
use App\Models\InternshipApplication;
use App\Models\ConsultationRequest;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services_count' => Service::count(),
            'publications_count' => Publication::count(),
            'programs_count' => Program::count(),
            'internship_applications' => InternshipApplication::count(),
            'consultation_requests' => ConsultationRequest::count(),
            'pending_applications' => InternshipApplication::where('status', 'pending')->count(),
            'pending_requests' => ConsultationRequest::where('status', 'pending')->count(),
        ];

        $recent_applications = InternshipApplication::orderByDesc('created_at')->limit(5)->get();
        $recent_requests = ConsultationRequest::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_applications', 'recent_requests'));
    }
}
