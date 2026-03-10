<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Session::get('user');

        if (!$user || $user['role'] !== 'admin') {
            return redirect()->route('home')->withErrors(['msg' => 'Access Denied. Admins only.']);
        }

        return $next($request);
    }
}
