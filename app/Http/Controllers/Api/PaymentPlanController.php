<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentPlan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentPlanController extends Controller
{
    /**
     * Get all active payment plans
     */
    public function index(): JsonResponse
    {
        try {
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
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to load payment plans',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
