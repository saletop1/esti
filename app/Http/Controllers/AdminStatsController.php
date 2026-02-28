<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use Illuminate\Support\Facades\DB;

class AdminStatsController extends Controller
{
    public function index()
    {
        $totalVisits = Visit::count();
        $visitsToday = Visit::whereDate('visited_at', today())->count();
        $uniqueVisitorsToday = Visit::whereDate('visited_at', today())->distinct('ip_address')->count('ip_address');
        $popularPages = Visit::select('url', DB::raw('count(*) as total'))
                            ->groupBy('url')
                            ->orderByDesc('total')
                            ->limit(5)
                            ->get();
        $recentVisits = Visit::latest()->limit(10)->get();

        return view('admin.stats', compact('totalVisits', 'visitsToday', 'uniqueVisitorsToday', 'popularPages', 'recentVisits'));
    }
}
