<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     * This middleware sanitizes all inputs to prevent XSS and other injection attacks.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();

        array_walk_recursive($input, function (&$item) {
            if (is_string($item)) {
                // 1. Trim whitespace
                $item = trim($item);
                // 2. Strip HTML tags to prevent XSS
                $item = strip_tags($item);
                // 3. Escape special characters
                $item = htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
            }
        });

        $request->merge($input);

        return $next($request);
    }
}
