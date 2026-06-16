<?php

namespace App\Http\Middleware;

use App\Support\PanelEntry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tutup pintu masuk panel hanya saat pengguna benar-benar di halaman publik.
 * Jangan cabut pada request Livewire/Filament (login admin memakai Livewire).
 */
class RevokePanelEntryOnPublicSite
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! PanelEntry::isRequired()) {
            return $response;
        }

        if ($this->shouldRevoke($request)) {
            PanelEntry::revoke();
        }

        return $response;
    }

    private function shouldRevoke(Request $request): bool
    {
        if ($request->is('livewire/*')) {
            return false;
        }

        $panelPath = trim((string) config('masjid.admin_panel_path', 'admin'), '/') ?: 'admin';

        if ($request->is($panelPath, "{$panelPath}/*")) {
            return false;
        }

        return $request->routeIs(
            'home',
            'profile',
            'activities',
            'activities.show',
            'arisma',
            'donation',
            'donation.store',
            'contact',
            'api.prayer-times',
            'fcm.config',
            'fcm.register',
        ) || $request->is('/', 'profile', 'activities', 'activities/*', 'arisma', 'donation', 'contact');
    }
}
