<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check user logged in or not
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Please log in first.');
        }

        // Check user is admin
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
