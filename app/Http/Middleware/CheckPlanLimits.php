<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanLimits
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasActivePlan()) {
            return redirect()->route('pricing')
                ->with('warning', 'Your plan has expired. Please renew to continue.');
        }

        if (!$user->canUploadVideo()) {
            return redirect()->route('dashboard')
                ->with('warning', 'You have reached your monthly video limit. Please upgrade your plan.');
        }

        return $next($request);
    }
}
