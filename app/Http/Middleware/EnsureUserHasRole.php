<?php

namespace App\Http\Middleware;

use App\Http\Controllers\CustomerController;
use Closure;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next, $role)
    {


        if (!$request->user()->hasRole($role)) {
            return redirect()->action([CustomerController::class, 'profile']);
        }

        return $next($request);
    }
}
