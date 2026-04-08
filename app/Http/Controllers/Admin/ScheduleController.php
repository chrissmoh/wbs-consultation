<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreScheduleRequest;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSchedule;
use App\Models\ConsultationSlot;
use App\Services\ConsultationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(private readonly ConsultationService $service) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:scheduled,completed,cancelled,no_show'],
            'date' => ['nullable', 'date'],
        ]);

        $schedules = ConsultationSchedule::with(['consultationRequest.student', 'slot', 'scheduledBy'])
            ->when(! empty($validated['status']), fn($q) => $q->where('status', $validated['status']))
            ->when(! empty($validated['date']), fn($q) => $q->whereHas('slot', fn($sq) => $sq->where('slot_date', $validated['date'])))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create(ConsultationRequest $consultationRequest): View
    {
        if (! in_array($consultationRequest->status, ['pending', 'under_review', 'approved'], true)) {
            abort(422, 'This request cannot be scheduled in its current status.');
        }

        $availableSlots = ConsultationSlot::available()
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.schedules.create', compact('consultationRequest', 'availableSlots'));
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $consultationRequest = ConsultationRequest::findOrFail($request->consultation_request_id);

        if ($consultationRequest->schedule) {
            return back()->withErrors(['error' => 'This request is already scheduled.']);
        }

        try {
            $schedule = $this->service->scheduleRequest($consultationRequest, $request->validated());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['consultation_slot_id' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.schedules.show', $schedule)
            ->with('success', 'Consultation scheduled successfully.');
    }

    public function show(ConsultationSchedule $schedule): View
    {
        $schedule->load(['consultationRequest.student', 'consultationRequest.researchTopic', 'slot', 'scheduledBy']);

        return view('admin.schedules.show', compact('schedule'));
    }

    public function complete(Request $request, ConsultationSchedule $schedule): RedirectResponse
    {
        $request->validate([
            'session_notes' => ['nullable', 'string', 'max:3000'],
            'outcome'       => ['nullable', 'string', 'max:3000'],
        ]);

        try {
            $this->service->markCompleted($schedule, $request->only('session_notes', 'outcome'));
        } catch (\RuntimeException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.schedules.show', $schedule)
            ->with('success', 'Consultation marked as completed.');
    }

    public function noShow(ConsultationSchedule $schedule): RedirectResponse
    {
        if ($schedule->status !== 'scheduled') {
            return back()->withErrors(['error' => 'Only scheduled consultations can be marked no-show.']);
        }

        $schedule->update(['status' => 'no_show']);
        $schedule->consultationRequest->update(['status' => 'no_show']);

        return redirect()
            ->route('admin.schedules.show', $schedule)
            ->with('success', 'Marked as no-show.');
    }
}
