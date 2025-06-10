<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    // Cek apakah user sudah login DAN user adalah admin
    if (auth()->user() && auth()->user()->is_admin) {
        // Jika ya, izinkan masuk ke halaman selanjutnya
        return $next($request);
    }

    // Jika tidak, tendang kembali ke halaman utama
    return redirect('/');
}
}
