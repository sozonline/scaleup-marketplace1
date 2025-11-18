<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\FranchiseLike;
use App\Models\FranchiseApplication;
use App\Models\FranchiseQuestion;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $likedFranchises = $user->likes()->with('franchise.category', 'franchise.niche')->paginate(10);
        $applications = $user->applications()->with('franchise')->orderBy('created_at', 'desc')->paginate(10);
        $questions = $user->questions()->with('franchise')->orderBy('created_at', 'desc')->paginate(10);

        return view('investor.dashboard', compact('likedFranchises', 'applications', 'questions'));
    }
}

