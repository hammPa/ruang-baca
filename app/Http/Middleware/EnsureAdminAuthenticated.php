<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    /**
     * Lindungi seluruh rute /admin/* kecuali halaman login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('admin')->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi pustakawan tidak ditemukan. Silakan masuk kembali.',
                ], 401);
            }

            return redirect()
                ->guest(route('admin.login'))
                ->with('warning', 'Silakan masuk terlebih dahulu untuk mengakses ruang pustakawan.');
        }

        return $next($request);
    }
}
