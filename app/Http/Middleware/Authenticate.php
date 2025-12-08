<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * This method is triggered automatically when a route requires authentication
     * (using the "auth" middleware) but the user is not logged in.
     *
     * If the request expects JSON (for example, an API request),
     * return null so Laravel will return a 401 response instead of redirecting.
     *
     * If the request is a normal web page, redirect the user
     * to the login page route.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request): ?string
    {
        // For API requests expecting JSON → do not redirect
        if ($request->expectsJson()) {
            return null;
        }

        // For normal web requests → redirect to login page
        return route('login');
    }
}
