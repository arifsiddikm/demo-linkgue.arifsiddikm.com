<?php
namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;

class MaintenanceMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Always allow admin panel, login, logout, api routes
            if ($request->is('admin/*')
                || $request->is('admin')
                || $request->is('login')
                || $request->is('register')
                || $request->is('logout')
                || $request->is('forgot-password')
                || $request->is('reset-password*')
                || $request->is('up')
                || $request->is('track/*')
            ) {
                return $next($request);
            }

            // Always allow authenticated admins through
            if (auth()->check() && auth()->user()->isAdmin()) {
                return $next($request);
            }

            // Check maintenance mode from DB
            if (Setting::get('maintenance_mode', '0') === '1') {
                return response()->view('errors.maintenance', [], 503);
            }
        } catch (\Throwable $e) {
            // If anything fails (e.g. table not migrated yet), just continue normally
        }

        return $next($request);
    }
}
