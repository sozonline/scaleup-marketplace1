<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class MultiLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);
        
        if (in_array($locale, ['ru', 'en', 'kz'])) {
            App::setLocale($locale);
        } else {
            App::setLocale('ru');
        }

        return $next($request);
    }
}

