<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        $userRole = Auth::user()->role;
        if ($userRole >= $role) {
            return $next($request);
        }

        return redirect('/home')->with('error', "Anda tidak memiliki izin untuk mengakses halaman ini.");
    }
}