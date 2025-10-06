<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdminOrPenjaga
{
    public function handle(Request $request, Closure $next)
    {
        if (!(Auth::user()->is_admin || Auth::user()->is_penjaga)) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}