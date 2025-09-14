<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // return $request->expectsJson() ? null : route('login');
        if (!$request->expectsJson()) {
            if ($request->routeIs('super.*')) {
                return redirect()->route('super.admin.login')->getTargetUrl();
            }
            if ($request->routeIs('admin.*')) {
                return redirect()->route('admin.login')->getTargetUrl();
            }
            return redirect()->route('login')->getTargetUrl();
        }

        return null; // Return null if no conditions are met
    }
}
