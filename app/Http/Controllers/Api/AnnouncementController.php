<?php

namespace App\Http\Controllers\Api;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        try {
            $announcements = Announcement::where('is_active', true)
                ->orderByDesc('updated_at')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching announcements: ' . $e->getMessage()
            ], 500);
        }
    }
}
