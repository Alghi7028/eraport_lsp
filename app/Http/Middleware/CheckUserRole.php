<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;


class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Il\Component\HttpFoundation\Response)  $next
     * @return \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
       $userRole = ['murid', 'walas'];
        if (!in_array(session('role'), $userRole))
        {
            dd($roles);
        }else{
            return $next($request);
        }
    }
}
