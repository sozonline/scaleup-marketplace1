<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function marketplace()
    {
        return redirect()->route('franchises.index');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function contacts()
    {
        return view('pages.contacts');
    }
}

