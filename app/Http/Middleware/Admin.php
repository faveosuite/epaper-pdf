<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
        function handle($request, Closure $next)
        {
            if (Auth::check() && Auth::user()->authority == 'admin') {
                return $next($request);
            }
            else {
                return redirect('/');
            }
        } 
}
