<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LogAllRequests
{
    /**
     * Handle an incoming request and log method, URI and date.
     */
    public function handle(Request $request, Closure $next)
    {
        $method = strtoupper($request->method());
        $uri = $request->getRequestUri();
        $date = Carbon::now()->format('d/m/Y H:i');

        Log::info("{$method}, {$uri}, ({$date})");

        return $next($request);
    }
}
