<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request   The current HTTP request
     * @param  \Closure  $next                    The next middleware/action in the pipeline
     * @param  mixed ...$roles                    Allowed roles for this route
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // If the user is not authenticated → redirect to login page
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Get the logged-in user's role
        $userRole = Auth::user()->role;

        // If the user's role is NOT in the list of allowed roles
        // → force logout the current user and require login with an allowed account
        if (!in_array($userRole, $roles)) {
            // Logout current user to force re-login as admin/staff
            Auth::logout();

            // Invalidate session and regenerate token for security
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Redirect to login with a clear error message
            return redirect()->route('login')->with('error', 'Bạn không có quyền truy cập khu vực quản trị. Vui lòng đăng nhập bằng tài khoản admin hoặc staff.');
        }

        // Allow request to continue if the role is valid
        return $next($request);
    }
}
