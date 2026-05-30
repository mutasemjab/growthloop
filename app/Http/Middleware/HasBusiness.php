<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HasBusiness
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()?->business) {
            return redirect()->route('business.create')
                ->with('info', 'Please set up your business first.');
        }

        return $next($request);
    }
}
