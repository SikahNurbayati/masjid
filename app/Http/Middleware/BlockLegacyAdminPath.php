<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengembalikan 404 untuk /admin/* bila panel dipindah ke path lain.
 */
class BlockLegacyAdminPath
{
    public function handle(Request $request, Closure $next): Response
    {
        $panelPath = trim((string) config('masjid.admin_panel_path', 'admin'), '/');

        if ($panelPath !== 'admin' && $request->is('admin', 'admin/*')) {
            abort(404);
        }

        return $next($request);
    }
}
