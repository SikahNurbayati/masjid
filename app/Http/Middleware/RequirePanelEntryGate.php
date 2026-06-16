<?php

namespace App\Http\Middleware;

use App\Support\PanelEntry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Panel hanya boleh dibuka setelah pengguna menekan Sign in di beranda
 * (bukan dengan mengetik /admin di address bar).
 */
class RequirePanelEntryGate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! PanelEntry::isRequired()) {
            return $next($request);
        }

        if (PanelEntry::isGranted()) {
            return $next($request);
        }

        return redirect()->route('home');
    }
}
