<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsPenjaga
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->role === 'penjaga') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}