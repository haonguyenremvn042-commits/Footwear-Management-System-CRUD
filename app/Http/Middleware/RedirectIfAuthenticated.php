<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * This middleware is used to prevent authenticated users
     * from accessing guest-only pages (like the login page).
     *
     * @param  \Illuminate\Http\Request  $request   The incoming request
     * @param  \Closure  $next                    The next middleware/action
     * @param  mixed ...$guards                   Guards (optional, not used here)
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // If the user is already logged in,
        // redirect them to the admin dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        // Otherwise, allow request to proceed (e.g., to login page)
        return $next($request);
    }
}
