<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Metric;
use App\Models\Post;

class DashboardController extends Controller
{
    public function show()
    {
        $brand = Brand::first();

        // Overall sentiment
        $todaySentiment = $brand->metrics()
            ->where('name', 'sentiment:day:average')
            ->where('key', today()->format('Y-m-d'))
            ->first();

        // Breakdown
        $todayNegatives = $brand->metrics()
            ->where('name', 'sentiment:day:negatives')
            ->where('key', today()->format('Y-m-d'))
            ->get();
        $todayNeutrals = $brand->metrics()
            ->where('name', 'sentiment:day:neutrals')
            ->where('key', today()->format('Y-m-d'))
            ->get();
        $todayPositives = $brand->metrics()
            ->where('name', 'sentiment:day:positives')
            ->where('key', today()->format('Y-m-d'))
            ->get();

        // Fetch the latest 30 daily metrics
        $metrics = Metric::where('name', 'sentiment:day:average')
            ->orderBy('key', 'desc')
            ->take(30)
            ->get();

        // Sort metrics ascending again for display
        $metrics = $metrics->sort(fn($a, $b) => $a->key <=> $b->key);

        // Fetch the latest 30 positive metrics
        $positiveMetrics = $brand->metrics()
            ->where('name', 'sentiment:day:positives')
            ->orderBy('key', 'desc')
            ->take(30)
            ->get();

        // Sort metrics ascending again for display
        $positiveMetrics = $positiveMetrics->sort(fn($a, $b) => $a->key <=> $b->key);

        // Fetch the latest 30 negative metrics
        $negativeMetrics = $brand->metrics()
            ->where('name', 'sentiment:day:negatives')
            ->orderBy('key', 'desc')
            ->take(30)
            ->get();

        // Sort metrics ascending again for display
        $negativeMetrics = $negativeMetrics->sort(fn($a, $b) => $a->key <=> $b->key);

        // Fetch the latest 30 neutral metrics
        $neutralMetrics = $brand->metrics()
            ->where('name', 'sentiment:day:neutrals')
            ->orderBy('key', 'desc')
            ->take(30)
            ->get();

        // Sort metrics ascending again for display
        $neutralMetrics = $neutralMetrics->sort(fn($a, $b) => $a->key <=> $b->key);

        return view('dashboard.show', [
            'todaySentiment' => $todaySentiment,

            'todayNegatives' => $todayNegatives,
            'todayNeutrals' => $todayNeutrals,
            'todayPositives' => $todayPositives,

            'metrics' => $metrics,
            'positiveMetrics' => $positiveMetrics,
            'negativeMetrics' => $negativeMetrics,
            'neutralMetrics' => $neutralMetrics,
        ]);
    }

    public function critical()
    {
        $posts = Post::where('content', 'like', '%down%')
            ->orWhere('content', 'like', '%hacked%')
            ->orWhere('content', 'like', '%outage%')
            ->orderByDesc('posted_at')
            ->paginate(10);

        return view('dashboard.critical', [
            'posts' => $posts,
        ]);
    }

    public function api()
    {
        $weeklyPosts = Post::where('posted_at', '>', now()->subDays(7))
            ->where('status', '!=', 'hidden')
            ->get();

        return [
            'weekly_posts_count' => $weeklyPosts->count(),
        ];
    }
}
