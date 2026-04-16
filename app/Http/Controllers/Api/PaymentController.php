<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ConsultationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Invoice;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create payment for consultation request
     */
    public function createPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'consultation_request_id' => ['required', 'exists:consultation_requests,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'in:usd,eur,gbp,tzs'],
            'payment_method' => ['required', 'in:stripe,card,bank_transfer'],
        ]);

        $consultationRequest = ConsultationRequest::findOrFail($validated['consultation_request_id']);

        // Check if user owns this request
        if ($consultationRequest->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $payment = Payment::create([
            'consultation_request_id' => $validated['consultation_request_id'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
        ]);

        return response()->json([
            'message' => 'Payment created',
            'payment' => $payment,
        ], 201);
    }

    /**
     * Process Stripe payment
     */
    public function processStripePayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_id' => ['required', 'exists:payments,id'],
            'stripe_token' => ['required', 'string'],
        ]);

        $payment = Payment::findOrFail($validated['payment_id']);

        try {
            $charge = Charge::create([
                'amount' => intval($payment->amount * 100), // Convert to cents
                'currency' => $payment->currency,
                'source' => $validated['stripe_token'],
                'description' => 'Consultation Payment - ' . $payment->consultation_request_id,
                'metadata' => [
                    'payment_id' => $payment->id,
                    'consultation_request_id' => $payment->consultation_request_id,
                ],
            ]);

            $payment->update([
                'status' => 'paid',
                'stripe_payment_id' => $charge->id,
                'paid_at' => now(),
            ]);

            return response()->json([
                'message' => 'Payment processed successfully',
                'payment' => $payment,
            ], 200);
        } catch (\Exception $e) {
            $payment->update(['status' => 'failed']);

            return response()->json([
                'message' => 'Payment failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get payment receipt
     */
    public function getReceipt($paymentId): JsonResponse
    {
        $payment = Payment::findOrFail($paymentId);

        return response()->json([
            'payment' => $payment,
            'consultation_request' => $payment->consultationRequest,
            'receipt_number' => 'RCP-' . $payment->id . '-' . now()->format('YmdHis'),
            'issued_date' => now(),
        ], 200);
    }

    /**
     * Get user payments
     */
    public function userPayments(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);

        $payments = Payment::whereHas('consultationRequest', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with('consultationRequest')
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);

        return response()->json($payments, 200);
    }

    /**
     * Get payment statistics (Admin only)
     */
    public function statistics(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('amount'),
            'failed_payments' => Payment::where('status', 'failed')->count(),
            'avg_payment' => Payment::where('status', 'paid')->avg('amount'),
            'total_transactions' => Payment::where('status', 'paid')->count(),
        ];

        return response()->json($stats, 200);
    }
}
