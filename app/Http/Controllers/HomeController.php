<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Franchise;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $topBanners = Banner::active()->position('top')->orderBy('sort_order')->get();
        $centerBanners = Banner::active()->position('center')->orderBy('sort_order')->get();
        $sideBanners = Banner::active()->position('side')->orderBy('sort_order')->get();
        $footerBanners = Banner::active()->position('footer')->orderBy('sort_order')->get();

        $goldFranchises = Franchise::approved()->gold()->recommended()->take(2)->get();
        $silverFranchises = Franchise::approved()->silver()->take(9)->get();
        $economFranchises = Franchise::approved()->econom()->take(18)->get();
        $catalogFranchises = Franchise::approved()->catalog()->take(24)->get();

        return view('home', compact(
            'topBanners',
            'centerBanners',
            'sideBanners',
            'footerBanners',
            'goldFranchises',
            'silverFranchises',
            'economFranchises',
            'catalogFranchises'
        ));
    }
}

