<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pakai locale Indonesia untuk validasi form Filament agar pesan max/mimetypes jelas.
 */
final class FilamentBahasaIndonesia
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('id');

        return $next($request);
    }
}
