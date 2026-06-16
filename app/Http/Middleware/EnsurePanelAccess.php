<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        $panel = Filament::getCurrentOrDefaultPanel();

        if ($user->canAccessPanel($panel)) {
            return $next($request);
        }

        Auth::guard($panel->getAuthGuard())->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        abort(403, 'Akun ini tidak memiliki akses ke panel admin.');
    }
}
