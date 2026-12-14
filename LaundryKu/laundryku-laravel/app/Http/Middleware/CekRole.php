<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // 1. Periksa apakah pengguna sudah login
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // 2. Periksa apakah role pengguna diizinkan
        if (!$user->hasRole(...$roles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        // 3. Jika role sesuai, lanjutkan ke controller
        return $next($request);
    }
}
