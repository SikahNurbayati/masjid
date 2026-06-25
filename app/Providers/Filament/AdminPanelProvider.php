<?php

namespace App\Providers\Filament;

use App\Http\Middleware\AdminBasicAuth;
use App\Http\Middleware\EnsurePanelAccess;
use App\Http\Middleware\FilamentBahasaIndonesia;
use App\Http\Middleware\RequirePanelEntryGate;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\AdminDashboard;
use App\Filament\Widgets\PanelOverviewWidget;
use App\Filament\Widgets\PanelWelcomeWidget;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path(trim((string) config('masjid.admin_panel_path', 'admin'), '/') ?: 'admin')
            ->brandName('Masjid Jami Arrahmah')
            ->login()
            ->subNavigationPosition(SubNavigationPosition::Top)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters')
            ->pages([
                AdminDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                PanelWelcomeWidget::class,
                PanelOverviewWidget::class,
            ])
            ->middleware([
                AdminBasicAuth::class,
                FilamentBahasaIndonesia::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                RequirePanelEntryGate::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsurePanelAccess::class,
            ])
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): string => <<<'HTML'
                <style>
                    .masjid-panel-back:hover { background-color: #1f2937 !important; }
                    .masjid-panel-back .fi-icon { color: #ffffff !important; }

                    @media (max-width: 639px) {
                        .fi-header:has(.masjid-panel-back) {
                            display: flex !important;
                            flex-direction: row !important;
                            flex-wrap: wrap !important;
                            align-items: center !important;
                            justify-content: space-between !important;
                            gap: 0.75rem !important;
                        }

                        .fi-header:has(.masjid-panel-back) > div:first-child {
                            flex: 1 1 auto;
                            min-width: 0;
                            order: 1;
                        }

                        .fi-header:has(.masjid-panel-back) .fi-header-heading {
                            padding-left: 0;
                            margin: 0;
                            line-height: 1.2;
                        }

                        .fi-header:has(.masjid-panel-back) .fi-header-actions-ctn {
                            display: flex !important;
                            flex: 0 0 auto !important;
                            width: auto !important;
                            align-items: center !important;
                            align-self: center !important;
                            order: 2;
                            margin: 0 !important;
                        }

                        .fi-header:has(.masjid-panel-back) .fi-header-actions-ctn > .fi-ac {
                            flex: 0 0 auto !important;
                            width: auto !important;
                            justify-content: flex-end !important;
                        }

                        .fi-header:has(.masjid-panel-back) .fi-header-actions-ctn > .fi-ac > *:not(.masjid-panel-back) {
                            flex-basis: 100%;
                            justify-content: flex-start;
                        }

                        .fi-header:has(.masjid-panel-back) .masjid-panel-back {
                            position: static;
                        }

                        .fi-ta-header-toolbar {
                            flex-wrap: nowrap;
                            gap: 0.75rem;
                        }

                        .fi-ta-header-toolbar > :nth-child(2) {
                            flex: 1 1 auto;
                            min-width: 0;
                        }
                    }
                </style>
                HTML);
    }
}
