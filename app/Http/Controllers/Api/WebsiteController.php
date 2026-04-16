<?php

namespace App\Http\Controllers\Api;

use App\Models\HomePage;
use App\Models\AboutPage;
use App\Models\Portfolio;
use App\Models\Training;
use App\Models\News;
use App\Models\Admission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    // Home Page API
    public function getHomePage()
    {
        $homePage = HomePage::where('is_active', true)->first();
        
        if (!$homePage) {
            return response()->json([
                'success' => false,
                'message' => 'Home page content not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $homePage,
        ]);
    }

    // About Page API
    public function getAboutPage()
    {
        $aboutPage = AboutPage::where('is_active', true)->first();
        
        if (!$aboutPage) {
            return response()->json([
                'success' => false,
                'message' => 'About page content not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $aboutPage,
        ]);
    }

    // Portfolio API
    public function getPortfolios()
    {
        $portfolios = Portfolio::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $portfolios,
        ]);
    }

    // Training API
    public function getTrainings()
    {
        $trainings = Training::where('is_active', true)
            ->orderBy('start_date')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $trainings,
        ]);
    }

    // News API
    public function getNews()
    {
        $news = News::where('is_active', true)
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $news,
        ]);
    }

    // Admissions API
    public function getAdmissions()
    {
        $admissions = Admission::where('is_active', true)
            ->orderBy('application_start_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $admissions,
        ]);
    }

    // Featured Content API
    public function getFeaturedContent()
    {
        $featuredPortfolios = Portfolio::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $featuredTrainings = Training::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('start_date')
            ->take(3)
            ->get();

        $featuredNews = News::where('is_active', true)
            ->where('is_published', true)
            ->where('is_featured', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'portfolios' => $featuredPortfolios,
                'trainings' => $featuredTrainings,
                'news' => $featuredNews,
            ],
        ]);
    }
}
