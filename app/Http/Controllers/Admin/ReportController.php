<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ResearchTopic;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
        ]);

        $year  = $validated['year'] ?? now()->year;
        $month = $validated['month'] ?? null;

        $statusBreakdown = ConsultationRequest::selectRaw('status, COUNT(*) as count')
            ->whereYear('created_at', $year)
            ->when($month, fn($q) => $q->whereMonth('created_at', $month))
            ->groupBy('status')
            ->pluck('count', 'status');

        $urgencyBreakdown = ConsultationRequest::selectRaw('urgency_level, COUNT(*) as count')
            ->whereYear('created_at', $year)
            ->when($month, fn($q) => $q->whereMonth('created_at', $month))
            ->groupBy('urgency_level')
            ->pluck('count', 'urgency_level');

        $topicBreakdown = ConsultationRequest::selectRaw('research_topic_id, COUNT(*) as count')
            ->with('researchTopic:id,name')
            ->whereYear('created_at', $year)
            ->when($month, fn($q) => $q->whereMonth('created_at', $month))
            ->groupBy('research_topic_id')
            ->orderByDesc('count')
            ->get();

        $monthlyTrend = ConsultationRequest::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $completionRate = ConsultationSchedule::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = "no_show" THEN 1 ELSE 0 END) as no_show
        ')->first();

        return view('admin.reports.index', compact(
            'statusBreakdown',
            'urgencyBreakdown',
            'topicBreakdown',
            'monthlyTrend',
            'completionRate',
            'year',
            'month'
        ));
    }

    public function export(Request $request): Response
    {
        $request->validate([
            'format'     => ['required', 'in:csv'],
            'status'     => ['nullable', 'in:pending,under_review,approved,scheduled,completed,cancelled,no_show'],
            'date_from'  => ['nullable', 'date'],
            'date_to'    => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = ConsultationRequest::with(['student', 'researchTopic', 'schedule.slot'])
            ->when($request->filled('status'), fn($q) => $q->byStatus($request->status))
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->oldest();

        $rows = $query->get()->map(function ($req) {
            return [
                $req->reference_number,
                $req->student->full_name,
                $req->student->email,
                $req->student->matric_number,
                $req->student->program,
                $req->researchTopic->name,
                $req->research_title,
                $req->urgency_level,
                $req->status,
                optional($req->preferred_date)->format('Y-m-d'),
                optional($req->schedule?->slot?->slot_date)->format('Y-m-d'),
                $req->schedule?->slot?->time_range,
                $req->schedule?->slot?->location,
                $req->schedule?->status,
                $req->created_at->format('Y-m-d H:i'),
            ];
        });

        $headers = [
            'Reference', 'Student Name', 'Email', 'Matric No.', 'Program',
            'Research Topic', 'Research Title', 'Urgency', 'Status',
            'Preferred Date', 'Scheduled Date', 'Time', 'Location',
            'Schedule Status', 'Submitted At',
        ];

        $csv = implode(',', array_map(fn($h) => '"' . $h . '"', $headers)) . "\n";
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(fn($v) => '"' . str_replace('"', '""', (string) $v) . '"', $row)) . "\n";
        }

        $filename = 'wbs-consultations-' . now()->format('Y-m-d') . '.csv';

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
