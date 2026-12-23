<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WaliKelasMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            !$user ||
            $user->role !== 'Guru' ||
            !$user->guru ||
            !$user->guru->kelasWali()->exists()
        ) {
            abort(403, 'Anda tidak memiliki akses sebagai Wali Kelas.');
        }

        return $next($request);
    }
}