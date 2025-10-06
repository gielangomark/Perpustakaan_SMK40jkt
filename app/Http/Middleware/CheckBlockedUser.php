<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckBlockedUser
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->is_blocked) {
            $blockedUntil = Auth::user()->blocked_until;
            $reason = Auth::user()->blocked_reason;
            
            Auth::logout();
            
            return redirect()->route('login')->with('error', 
                "Akun Anda diblokir sampai {$blockedUntil->format('d M Y')}. " .
                "Alasan: {$reason}"
            );
        }

        return $next($request);
    }
}