<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek Login & Role
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/admin/login')->with('error', 'Silakan login sebagai Admin dulu.');
        }

        return $next($request);
    }
}