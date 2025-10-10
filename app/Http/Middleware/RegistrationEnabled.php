<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrationEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if registration is enabled in the environment configuration
        if (!config('app.registration_enabled', false)) {
            // Redirect to login page with an error message
            return redirect()->route('login')
                ->with('status', __('auth.registration_disabled'));
        }

        return $next($request);
    }
}

