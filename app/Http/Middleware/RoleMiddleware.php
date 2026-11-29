<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Periksa apakah pengguna sudah terautentikasi (login)
        if (!Auth::check()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi login telah berakhir atau Anda belum terautentikasi.',
                ], 401);
            }

            return redirect()->guest(route('login'))
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses menu ini.');
        }

        $user = Auth::user();

        // 2. Periksa apakah role pengguna ada di daftar role yang diizinkan
        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin role yang memadai.',
                ], 403);
            }

            abort(403, 'Akses Ditolak: Anda tidak memiliki izin hak akses (' . implode('/', $roles) . ') untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
