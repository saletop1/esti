<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visit;

class VisitLogger
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && !$request->ajax() && !$request->wantsJson() && !$request->is('admin/*')) {
            Visit::create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'session_id' => session()->getId(),
                'visited_at' => now(),
            ]);
        }
        return $next($request);
    }
}