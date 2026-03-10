<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class UserAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user session doesn't exist, redirect to login
        if (!Session::has('user')) {
            return redirect()->route('login')->withErrors(['msg' => 'Please login to access the tutorial.']);
        }

        return $next($request);
    }
}
