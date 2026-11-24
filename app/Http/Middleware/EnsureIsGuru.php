<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsGuru
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('warning', 'Silakan login dengan Akun Guru untuk mengakses Dashboard Master.');
        }

        if (! auth()->user()->isGuru()) {
            return redirect()->route('login')->with('error', 'Akses ditolak. Akun Anda bukan Guru. Silakan login dengan Akun Guru.');
        }

        return $next($request);
    }
}
