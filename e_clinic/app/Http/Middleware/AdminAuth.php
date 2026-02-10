<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // If the session key we set during login doesn't exist, kick them out
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Unauthorized access. Please login.');
        }
    
        return $next($request);
    }
}
