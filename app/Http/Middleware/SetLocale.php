<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Set active application locale from session or cookie ('id' or 'en').
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('gearsense_locale', $request->cookie('gearsense_locale', 'id'));

        if (!in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
