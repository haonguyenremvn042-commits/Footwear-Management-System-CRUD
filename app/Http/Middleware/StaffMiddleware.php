<?php


namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StaffMiddleware
{
public function handle(Request $request, Closure $next)
{
if (! Auth::check()) {
return redirect()->route('login');
}


$user = Auth::user();
if ($user->role !== 'staff') {
abort(403, 'Unauthorized.');
}


return $next($request);
}
}