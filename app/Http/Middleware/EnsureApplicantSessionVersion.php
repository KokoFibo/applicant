<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Menolak sesi yang dibuat sebelum password pelamar diubah.
 *
 * Login menyimpan versi autentikasi pelamar di session. Reset password menaikkan
 * versi di database, sehingga semua sesi lama otomatis tidak berlaku lagi.
 */
class EnsureApplicantSessionVersion
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user('applicant');
        $sessionVersion = $request->session()->get('applicant.auth_version');
        $currentVersion = $user?->newQuery()
            ->whereKey($user->getAuthIdentifier())
            ->value('auth_version');

        if ($user && ($currentVersion === null || (int) $sessionVersion !== (int) $currentVersion)) {
            Auth::guard('applicant')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json(['message' => 'Sesi tidak valid. Silakan login kembali.'], 401);
        }

        return $next($request);
    }
}
