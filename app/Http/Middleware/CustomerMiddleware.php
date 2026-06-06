<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: pastikan user sudah login (customer atau admin).
 * Digunakan untuk route checkout & chat.
 */
class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            // Simpan intended URL agar bisa redirect balik setelah login
            return redirect()->route('login')
                ->with('error', 'Silakan login atau daftar dulu untuk melanjutkan.');
        }

        return $next($request);
    }
}
