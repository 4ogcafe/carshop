<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $panel = $request->is('admin', 'admin/*', 'livewire/*');

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            $panel
                ? 'camera=(self), microphone=(), geolocation=()'
                : 'camera=(), microphone=(), geolocation=()'
        );
        $response->headers->set('Content-Security-Policy', $panel ? $this->panelPolicy() : $this->publicPolicy());

        if (! app()->environment('local') && $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    private function publicPolicy(): string
    {
        $script = ["'self'"];
        $style = ["'self'", "'unsafe-inline'", 'https://fonts.googleapis.com'];
        $connect = ["'self'"];

        if (app()->environment('local')) {
            $vite = [
                'http://127.0.0.1:5173',
                'http://localhost:5173',
            ];
            $script[] = "'unsafe-eval'";
            $script[] = "'unsafe-inline'";
            $script = array_merge($script, $vite);
            $style = array_merge($style, $vite);
            $connect = array_merge($connect, $vite, [
                'ws://127.0.0.1:5173',
                'ws://localhost:5173',
            ]);
        }

        $directives = [
            "default-src 'self'",
            'script-src '.implode(' ', $script),
            'style-src '.implode(' ', $style),
            "font-src 'self' https://fonts.gstatic.com data:",
            "img-src 'self' data: blob: https:",
            "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://maps.google.com https://www.google.com",
            'connect-src '.implode(' ', $connect),
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        if (! app()->environment('local')) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }

    private function panelPolicy(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net",
            "font-src 'self' https://fonts.gstatic.com https://fonts.bunny.net data:",
            "img-src 'self' data: blob: https:",
            "worker-src 'self' blob:",
            "connect-src 'self'",
            "frame-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }
}
