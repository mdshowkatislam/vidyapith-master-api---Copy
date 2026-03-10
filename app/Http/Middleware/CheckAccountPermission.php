<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permissionTitle = null)
    {
        // যদি কোনো permission title না দেওয়া থাকে, তাহলে ধরে নেই open/public route
        if (!$permissionTitle) {
            return $next($request);
        }

        $userAccount = app('sso-auth')->user();

        if (!$userAccount) {
            abort(403, 'No associated user account');
        }

        $hasPermission = $userAccount->roles()->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten()
            ->pluck('title')
            ->contains($permissionTitle);

        if (!$hasPermission) {
            abort(403, 'Permission denied');
        }

        return $next($request);
    }
}
