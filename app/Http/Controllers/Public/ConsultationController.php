<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ConsultationRequestForm;
use App\Models\ConsultationRequest;
use App\Models\ResearchTopic;
use App\Services\ConsultationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function __construct(private readonly ConsultationService $service) {}

    public function create(): View
    {
        $topics = ResearchTopic::active()->orderBy('name')->get();
        $tzRegions = config('tanzania_locations.regions', []);

        return view('public.consultation.create', compact('topics', 'tzRegions'));
    }

    public function store(ConsultationRequestForm $request): RedirectResponse
    {
        $consultation = $this->service->submitRequest($request->validated());

        return redirect()
            ->route('consultation.confirmation', $consultation->reference_number)
            ->with('success', 'Your consultation request has been submitted successfully.');
    }

    public function confirmation(string $reference): View
    {
        $request = ConsultationRequest::with(['student', 'researchTopic', 'schedule.slot'])
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('public.consultation.confirmation', compact('request'));
    }

    public function track(string $reference): View
    {
        $request = ConsultationRequest::with(['student', 'researchTopic', 'schedule.slot'])
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('public.consultation.track', compact('request'));
    }

    public function trackForm(): View
    {
        return view('public.consultation.track-form');
    }

    /**
     * Accept the reference number from the track form (POST) and
     * redirect to the canonical track URL.
     */
    public function trackLookup(Request $request): RedirectResponse
    {
        $request->validate([
            'reference' => ['required', 'string', 'max:20'],
        ]);

        $ref = strtoupper(trim($request->reference));

        if (! ConsultationRequest::where('reference_number', $ref)->exists()) {
            return back()
                ->withInput()
                ->withErrors(['reference' => 'No consultation request found for reference "'.$ref.'". Please check and try again.']);
        }

        return redirect()->route('consultation.track', $ref);
    }
}
