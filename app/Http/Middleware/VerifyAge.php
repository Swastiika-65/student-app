<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // make sure to import Auth

class VerifyAge
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {    
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login first.');
        }

        $user = Auth::user();

        // Check age from logged-in user
        if ($user->age < 18) {
            return redirect('/show')->with('error', 'You must be 18 or older to access accounts page.');
        }

        // Age is valid, allow request
        return $next($request);
    }
}
