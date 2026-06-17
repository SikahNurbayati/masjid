<?php

namespace App\Http\Middleware;

use App\Support\PanelEntry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePanelEntryGate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! PanelEntry::isRequired()) {
            return $next($request);
        }

        // Kalau user sudah login, izinkan masuk admin.
        // Gate hanya untuk mencegah guest membuka /admin langsung.
        if ($request->user()) {
            return $next($request);
        }

        if (PanelEntry::isGranted()) {
            return $next($request);
        }

        return redirect()->to('/');
    }
}
