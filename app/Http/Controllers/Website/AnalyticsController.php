<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website;
use App\Models\WebsiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard for a website.
     */
    public function index(Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Date range (default: last 30 days)
        $startDate = request()->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = request()->get('end_date', now()->format('Y-m-d'));

        // Overall statistics
        $totalViews = WebsiteAnalytics::where('website_id', $website->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $uniqueVisitors = WebsiteAnalytics::where('website_id', $website->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('is_unique_visitor', true)
            ->count();

        // Top pages
        $topPages = WebsiteAnalytics::where('website_id', $website->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('page_slug', DB::raw('count(*) as views'))
            ->groupBy('page_slug')
            ->orderBy('views', 'desc')
            ->limit(10)
            ->get();

        // Traffic sources
        $trafficSources = WebsiteAnalytics::where('website_id', $website->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select(
                DB::raw('CASE 
                    WHEN referrer IS NULL OR referrer = "" THEN "Direct"
                    WHEN referrer LIKE "%' . parse_url(config('app.url'), PHP_URL_HOST) . '%" THEN "Internal"
                    ELSE "Referral"
                END as source'),
                DB::raw('count(*) as visits')
            )
            ->groupBy('source')
            ->get();

        // UTM sources
        $utmSources = WebsiteAnalytics::where('website_id', $website->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereNotNull('utm_source')
            ->select('utm_source', DB::raw('count(*) as visits'))
            ->groupBy('utm_source')
            ->orderBy('visits', 'desc')
            ->limit(10)
            ->get();

        // Daily views chart data
        $dailyViews = WebsiteAnalytics::where('website_id', $website->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as views')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Form conversion rates
        $formSubmissions = $website->forms()
            ->withCount(['submissions' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            }])
            ->get();

        return view('website.analytics.index', compact(
            'website',
            'totalViews',
            'uniqueVisitors',
            'topPages',
            'trafficSources',
            'utmSources',
            'dailyViews',
            'formSubmissions',
            'startDate',
            'endDate'
        ));
    }
}
