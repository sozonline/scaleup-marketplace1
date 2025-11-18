<?php

namespace App\Http\Controllers\Franchisor;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\FranchiseApplication;
use App\Models\FranchiseView;
use App\Models\FranchiseClick;
use App\Models\FranchiseLike;
use App\Models\PriceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $franchises = $user->franchises()->with(['category', 'niche'])->get();

        // Аналитика
        $totalViews = FranchiseView::whereIn('franchise_id', $franchises->pluck('id'))->count();
        $totalLikes = FranchiseLike::whereIn('franchise_id', $franchises->pluck('id'))->count();
        $totalApplications = FranchiseApplication::whereIn('franchise_id', $franchises->pluck('id'))->count();
        $totalClicks = FranchiseClick::whereIn('franchise_id', $franchises->pluck('id'))->count();

        // Динамика просмотров за последние 30 дней
        $viewsData = FranchiseView::whereIn('franchise_id', $franchises->pluck('id'))
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Динамика заявок за последние 30 дней
        $applicationsData = FranchiseApplication::whereIn('franchise_id', $franchises->pluck('id'))
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('franchisor.dashboard', compact(
            'franchises',
            'totalViews',
            'totalLikes',
            'totalApplications',
            'totalClicks',
            'viewsData',
            'applicationsData'
        ));
    }

    public function analytics($id)
    {
        $franchise = Franchise::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $views = FranchiseView::where('franchise_id', $id)
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $clicks = FranchiseClick::where('franchise_id', $id)
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $priceHistory = PriceHistory::where('franchise_id', $id)
            ->orderBy('changed_at', 'desc')
            ->get();

        return view('franchisor.analytics', compact('franchise', 'views', 'clicks', 'priceHistory'));
    }
}

