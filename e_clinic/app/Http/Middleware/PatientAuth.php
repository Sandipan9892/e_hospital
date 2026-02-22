<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PatientAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is logged in specifically via the 'patient' guard
        if (!Auth::guard('patient')->check()) {
            // Replace 'patient.login' with whatever your GET login route name is
            return redirect()->route('patient.login')->with('error', 'Secure uplink required. Please sign in.');
        }

        return $next($request);
    }
}