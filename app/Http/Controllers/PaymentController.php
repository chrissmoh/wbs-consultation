<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentPlan;
use App\Models\ConsultationRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Webhook;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['index', 'show']);
    }

    /**
     * Show payment plans selection page
     */
    public function selectPlan(Request $request): View
    {
        $consultationRequestId = $request->query('consultation_request_id');
        $consultationRequest = null;

        if ($consultationRequestId) {
            $consultationRequest = ConsultationRequest::find($consultationRequestId);
        }

        $plans = PaymentPlan::active()->orderByPrice()->get();

        return view('payment.select-plan', compact('plans', 'consultationRequest'));
    }

    /**
     * Create Stripe checkout session
     */
    public function createCheckoutSession(Request $request): RedirectResponse
    {
        $request->validate([
            'payment_plan_id' => 'required|exists:payment_plans,id',
            'consultation_request_id' => 'nullable|exists:consultation_requests,id',
        ]);

        $plan = PaymentPlan::findOrFail($request->payment_plan_id);
        
        // Initialize Stripe with secret key
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $sessionData = [
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => $plan->currency,
                            'product_data' => [
                                'name' => $plan->name,
                                'description' => $plan->description,
                            ],
                            'unit_amount' => $plan->price * 100, // Convert to cents
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.cancel'),
                'metadata' => [
                    'payment_plan_id' => $plan->id,
                    'consultation_request_id' => $request->consultation_request_id,
                ],
            ];

            // Add customer email if consultation request exists
            if ($request->consultation_request_id) {
                $consultationRequest = ConsultationRequest::find($request->consultation_request_id);
                if ($consultationRequest && $consultationRequest->email) {
                    $sessionData['customer_email'] = $consultationRequest->email;
                }
            }

            $session = Session::create($sessionData);

            // Create payment record
            $payment = Payment::create([
                'consultation_request_id' => $request->consultation_request_id,
                'payment_plan_id' => $plan->id,
                'stripe_session_id' => $session->id,
                'amount' => $plan->price,
                'currency' => $plan->currency,
                'status' => 'pending',
                'payment_method' => 'stripe',
                'metadata' => [
                    'session_id' => $session->id,
                    'created_at' => now(),
                ],
            ]);

            return redirect()->away($session->url);

        } catch (\Exception $e) {
            Log::error('Stripe checkout session creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Payment processing failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Handle successful payment
     */
    public function success(Request $request): View
    {
        $sessionId = $request->get('session_id');
        
        if (!$sessionId) {
            return redirect()->route('payment.select-plan')
                ->with('error', 'Payment session not found.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status !== 'paid') {
                return redirect()->route('payment.select-plan')
                    ->with('error', 'Payment was not successful.');
            }

            // Update payment record
            $payment = Payment::where('stripe_session_id', $sessionId)->firstOrFail();
            $payment->update([
                'stripe_payment_id' => $session->payment_intent,
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            // Update consultation request if linked
            if ($payment->consultationRequest) {
                $payment->consultationRequest->update([
                    'payment_status' => 'paid',
                    'status' => 'scheduled',
                ]);
            }

            return view('payment.success', compact('payment', 'session'));

        } catch (\Exception $e) {
            Log::error('Payment success handling failed: ' . $e->getMessage());
            return redirect()->route('payment.select-plan')
                ->with('error', 'Payment verification failed.');
        }
    }

    /**
     * Handle cancelled payment
     */
    public function cancel(): View
    {
        return view('payment.cancel');
    }

    /**
     * Handle Stripe webhooks
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handleCompletedSession($session);
                break;
            case 'payment_intent.payment_failed':
                $paymentIntent = $event->data->object;
                $this->handleFailedPayment($paymentIntent);
                break;
        }

        return response()->json(['status' => 'success']);
    }

    private function handleCompletedSession($session)
    {
        $payment = Payment::where('stripe_session_id', $session->id)->first();
        
        if ($payment && $payment->status !== 'completed') {
            $payment->update([
                'stripe_payment_id' => $session->payment_intent,
                'status' => 'completed',
                'paid_at' => now(),
            ]);
        }
    }

    private function handleFailedPayment($paymentIntent)
    {
        $payment = Payment::where('stripe_payment_id', $paymentIntent->id)->first();
        
        if ($payment && $payment->status !== 'failed') {
            $payment->update([
                'status' => 'failed',
            ]);
        }
    }

    /**
     * Show payment history for authenticated users
     */
    public function index(): View
    {
        $payments = Payment::where('user_id', auth()->id())
            ->with(['consultationRequest', 'paymentPlan'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('payment.history', compact('payments'));
    }

    /**
     * Show payment details
     */
    public function show(Payment $payment): View
    {
        if ($payment->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $payment->load(['consultationRequest', 'paymentPlan']);
        return view('payment.show', compact('payment'));
    }

    /**
     * Get payment plans for API
     */
    public function getPlansApi()
    {
        $plans = PaymentPlan::active()->orderByPrice()->get();
        
        return response()->json($plans->map(function ($plan) {
            return [
                'id' => $plan->id,
                'name' => $plan->name,
                'description' => $plan->description,
                'price' => $plan->price,
                'currency' => $plan->currency,
                'duration_minutes' => $plan->duration_minutes,
                'features' => $plan->features,
                'is_featured' => $plan->is_featured,
            ];
        }));
    }
}
