<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class EnsureTokenIsValid
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Only validate when a search is attempted
        if ($request->has('search')) {
            $token = $request->input('token', '');
            if ($token !== '123456') {
                Log::info('Searching was rejected');
                if (Route::has('categories.index')) {
                    return redirect()->route('categories.index');
                }
                return redirect()->route('admin.categories.index');
            }
        }

        return $next($request);
    }
}
