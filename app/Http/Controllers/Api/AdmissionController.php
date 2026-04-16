<?php

namespace App\Http\Controllers\Api;

use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::where('is_active', true)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $admissions
        ]);
    }
}
