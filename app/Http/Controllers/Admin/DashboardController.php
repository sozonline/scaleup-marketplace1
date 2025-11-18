<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Franchise;
use App\Models\Banner;
use App\Models\FranchiseApplication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'franchises' => Franchise::count(),
            'pending_franchises' => Franchise::where('status', 'pending')->count(),
            'applications' => FranchiseApplication::where('status', 'pending')->count(),
            'banners' => Banner::count(),
        ];

        $recentFranchises = Franchise::with('user')->orderBy('created_at', 'desc')->take(10)->get();
        $recentApplications = FranchiseApplication::with(['franchise', 'user'])->orderBy('created_at', 'desc')->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentFranchises', 'recentApplications'));
    }
}

