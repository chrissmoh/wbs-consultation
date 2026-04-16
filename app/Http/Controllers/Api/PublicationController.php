<?php

namespace App\Http\Controllers\Api;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::where('is_active', true)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $publications
        ]);
    }

    public function show($slug)
    {
        $publication = Publication::where('slug', $slug)->first();

        if (!$publication) {
            return response()->json([
                'success' => false,
                'message' => 'Publication not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $publication
        ]);
    }
}
