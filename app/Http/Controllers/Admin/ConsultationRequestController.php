<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateRequestStatus;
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
        $query = ConsultationRequest::with(['student', 'researchTopic']);

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('urgency')) {
            $query->where('urgency_level', $request->urgency);
        }

        if ($request->filled('topic')) {
            $query->where('research_topic_id', $request->topic);
        }

        if ($request->filled('search')) {
            $search = $request->search;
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

            $this->service->logNotification($consultationRequest->fresh(), 'status_update');
        }

        return redirect()
            ->route('admin.requests.show', $consultationRequest)
            ->with('success', 'Status updated successfully.');
    }

    public function destroy(ConsultationRequest $consultationRequest): RedirectResponse
    {
        $consultationRequest->delete();

        return redirect()
            ->route('admin.requests.index')
            ->with('success', 'Consultation request deleted.');
    }
}
