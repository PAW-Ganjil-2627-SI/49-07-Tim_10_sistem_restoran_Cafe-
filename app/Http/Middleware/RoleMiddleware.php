<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Izinkan akses hanya untuk role yang disebut di route.
     * Contoh pemakaian: RoleMiddleware::class.':admin'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            return redirect()->route('meja.index')
                ->with('galat', 'Anda tidak punya hak akses untuk aksi ini.');
        }

        return $next($request);
    }
}
