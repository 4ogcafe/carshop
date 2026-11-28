<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (in_array($locale, ['ja', 'en'])) {
            app()->setLocale($locale);
        } else {
            app()->setLocale('ja');
        }

        return $next($request);
    }
}
