<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $announcements = Announcement::forHomePage()->get();

        return view('welcome', compact('announcements'));
    }
}
