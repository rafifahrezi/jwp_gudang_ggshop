<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah user sudah login dan role-nya sesuai dengan parameter (contoh: 'owner')
        if (!auth()->check() || auth()->user()->role !== $role) {
            // Jika ini request dari fetch/AJAX (Alpine.js), kembalikan JSON 403
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['message' => 'Akses ditolak. Hanya Owner yang diizinkan.'], 403);
            }
            // Jika request biasa, abort 403
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
