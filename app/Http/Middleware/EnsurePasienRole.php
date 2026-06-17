<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePasienRole
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->hasRole('Pasien')) {
            return redirect('/pasien/dashboard');
        }

        return $next($request);
    }
}