<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateRequestStatus;
use App\Models\AdminActionLog;
use App\Models\ConsultationRequest;
use App\Models\ResearchTopic;
use App\Services\ConsultationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ConsultationRequestController extends Controller
{
    public function __construct(private readonly ConsultationService $service) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,under_review,approved,scheduled,completed,cancelled,no_show'],
            'urgency' => ['nullable', 'in:low,medium,high'],
            'topic' => ['nullable', 'integer', 'exists:research_topics,id'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $query = ConsultationRequest::with(['student', 'researchTopic']);

        if (! empty($validated['status'])) {
            $query->byStatus($validated['status']);
        }

        if (! empty($validated['urgency'])) {
            $query->where('urgency_level', $validated['urgency']);
        }

        if (! empty($validated['topic'])) {
            $query->where('research_topic_id', $validated['topic']);
        }

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('research_title', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->latest()->paginate(15)->withQueryString();
        $topics   = ResearchTopic::active()->orderBy('name')->get();

        return view('admin.requests.index', compact('requests', 'topics'));
    }

    public function show(ConsultationRequest $consultationRequest): View
    {
        $consultationRequest->load([
            'student',
            'researchTopic',
            'reviewer',
            'schedule.slot',
            'schedule.scheduledBy',
            'notificationLogs',
        ]);

        return view('admin.requests.show', compact('consultationRequest'));
    }

    public function updateStatus(UpdateRequestStatus $request, ConsultationRequest $consultationRequest): RedirectResponse
    {
        $current = $consultationRequest->status;
        $target = $request->status;
        $allowedTransitions = [
            'pending' => ['under_review', 'approved', 'cancelled'],
            'under_review' => ['approved', 'scheduled', 'cancelled'],
            'approved' => ['scheduled', 'cancelled'],
            'scheduled' => ['completed', 'no_show', 'cancelled'],
            'completed' => [],
            // Allow admins to reopen a cancelled request when it was cancelled by mistake.
            'cancelled' => ['under_review', 'approved'],
            'no_show' => [],
        ];

        if ($target !== $current && ! in_array($target, $allowedTransitions[$current] ?? [], true)) {
            return back()->withErrors(['status' => "Invalid status transition: {$current} -> {$target}."]);
        }

        if ($request->status === 'cancelled') {
            // cancelRequest wraps everything in a single transaction —
            // do NOT do a separate update() outside the transaction first.
            $this->service->cancelRequest($consultationRequest, $request->admin_notes);
        } else {
            $consultationRequest->update([
                'status'      => $request->status,
                'admin_notes' => $request->admin_notes,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $this->service->sendLoggedNotification($consultationRequest->fresh(), 'status_update');
        }

        return redirect()
            ->route('admin.requests.show', $consultationRequest)
            ->with('success', 'Status updated successfully.');
    }

    public function destroy(ConsultationRequest $consultationRequest): RedirectResponse
    {
        $this->service->deleteRequestSafely($consultationRequest);
        AdminActionLog::record(
            'consultation_request_deleted',
            ConsultationRequest::class,
            $consultationRequest->id,
            'Request deleted via admin panel'
        );

        return redirect()
            ->route('admin.requests.index')
            ->with('success', 'Consultation request deleted.');
    }
}
