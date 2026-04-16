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

    public function store(ConsultationRequestForm $request)
    {
        $consultation = $this->service->submitRequest($request->validated());

        // Check if this is an AJAX request
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $consultation,
                'message' => 'Consultation request submitted successfully'
            ]);
        }

        return redirect()
            ->route('consultation.confirmation', $consultation->public_token)
            ->with('success', 'Your consultation request has been submitted successfully.');
    }

    public function confirmation(string $token): View
    {
        $request = ConsultationRequest::with(['student', 'researchTopic', 'schedule.slot'])
            ->where('public_token', $token)
            ->firstOrFail();

        return view('public.consultation.confirmation', compact('request'));
    }

    public function track(string $token): View
    {
        $request = ConsultationRequest::where('public_token', $token)->firstOrFail();

        if (!$request) {
            abort(404);
        }

        return view('public.consultation.track', compact('request'));
    }

    public function success(): View
    {
        return view('public.consultation.success');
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

        $requestRecord = ConsultationRequest::query()
            ->where('reference_number', $ref)
            ->firstOrFail(['public_token']);

        return redirect()->route('consultation.track', $requestRecord->public_token);
    }
}
