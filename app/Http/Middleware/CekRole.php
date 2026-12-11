<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatasan hak akses berdasarkan role (SRS 5.3 & 5.5).
 * Pemakaian di route: ->middleware('role:admin')
 */
class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> arahkan ke login admin.
        if (! $user) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        // Sudah login tetapi role tidak sesuai -> ditolak.
        abort_unless($user->hasRole(...$roles), 403, 'Anda tidak memiliki hak akses ke halaman ini.');

        return $next($request);
    }
}
