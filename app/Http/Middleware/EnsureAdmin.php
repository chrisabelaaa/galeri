<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Stop request kalau user bukan admin.
        if (! $request->user() || ! $request->user()->is_admin) {
            abort(403, 'Akses hanya untuk admin.');
        }

        // Lanjut ke controller kalau lolos cek admin.
        return $next($request);
    }
}
