<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorAuth
{
    /**
     * Handle an incoming request for Medical Practitioners.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check for the specific doctor session key
        if (!session()->has('doctor_logged_in')) {
            return redirect()
                ->route('doctor.login')
                ->with('error', 'Clinical access restricted. Please authenticate.');
        }

        return $next($request);
    }
}