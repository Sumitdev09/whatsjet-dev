<?php
namespace App\Http\Middleware;

final class ReviewAccess
{
    public function handle($request, \Closure $next)
    {
        if (!$request->is('up', 'auth/login', 'custom-styles.css', 'server-compiled.js', 'favicon.ico') && !auth()->check()) {
            return redirect('/auth/login');
        }
        return $next($request);
    }
}
