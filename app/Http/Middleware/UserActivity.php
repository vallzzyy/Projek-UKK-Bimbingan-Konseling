<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next) {
        if (Auth::check()) {
            // Update waktu terakhir terlihat
            Auth::user()->update(['last_seen' => now()]);
        }
        return $next($request);
    }
}
