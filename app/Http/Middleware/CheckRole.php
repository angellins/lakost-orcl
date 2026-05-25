<?php

/**
 * ============================================================
 * NAMA FILE : CheckRole.php
 * LOKASI    : app/Http/Middleware/CheckRole.php
 * AKSI      : TIMPA SELURUH ISI FILE INI
 * ============================================================
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Cek apakah user yang login punya role yang diizinkan.
     *
     * Cara pakai di routes/web.php:
     *   middleware(['auth', 'role:owner'])
     *   middleware(['auth', 'role:admin,owner'])   ← boleh lebih dari satu
     *
     * @param  string  ...$roles  Daftar role yang diizinkan masuk
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login → ke halaman pilih role
        if (! Auth::check()) {
            return redirect()->route('login.role')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Role tidak sesuai → redirect ke dashboard role yang sesuai
        if (! in_array($user->role, $roles)) {
            return redirect()->route($user->getDashboardRoute())
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
