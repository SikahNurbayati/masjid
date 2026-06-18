<?php

namespace App\Providers;

use App\Models\SiteSettings;
use App\Support\IslamicDate;
use App\Support\MapEmbedUrl;
use App\Support\PanelEntry;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Logout::class, function (): void {
            PanelEntry::revoke();
        });

        /*
         * Jangan paksa https dari APP_URL saja: php artisan serve hanya HTTP — forceScheme
         * akan membuat asset()/url() https://127.0.0.1:8000/... sehingga gambar gagal & ERR_CONNECTION_CLOSED.
         * Aktifkan hanya di server yang benar-benar beda TLS (mis. nginx) dengan FORCE_HTTPS=true.
         */
        if (filter_var(env('FORCE_HTTPS', false), FILTER_VALIDATE_BOOLEAN)) {
            URL::forceScheme('https');
        }

        // Livewire FileUpload memakai nama state seperti data.hero_image.<uuid>; jangan tampilkan itu ke pengguna.
        $this->app->make(Translator::class)->handleMissingKeysUsing(
            function (string $key, array $replace, ?string $locale, bool $fallback): ?string {
                if (! preg_match(
                    '/^validation\.attributes\.(.+)\.[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
                    $key,
                    $m
                )) {
                    return null;
                }

                $base = $m[1];
                /** @var Translator $translator */
                $translator = app(Translator::class);
                $candidate = 'validation.attributes.'.$base;
                $line = $translator->get($candidate, [], $locale);
                if ($line !== $candidate) {
                    return $line;
                }

                return 'Berkas unggah';
            }
        );

        View::composer('*', function ($view): void {
            $site = SiteSettings::instance();
            $phone = $site->phone ?: '+62 812-3456-7890';
            $email = $site->email ?: 'info@masjid.local';
            $now = now()->timezone((string) config('app.timezone', 'Asia/Jakarta'))->locale('id');

            $view->with([
                'site' => $site,
                'mosqueName' => $site->mosqueDisplayName(),
                'headerGregorianDate' => $now->translatedFormat('D, d M Y'),
                'headerIslamicDate' => IslamicDate::todayLabel(),
                'phoneTop' => $phone,
                'emailTop' => $email,
                /** @deprecated Gunakan phoneTop — disamakan untuk blade kontak */
                'phone' => $phone,
                /** @deprecated Gunakan emailTop */
                'email' => $email,
                'addressShort' => $site->address_short ?: 'Kota',
                'address' => $site->address_full ?: ($site->address_short ?: ''),
                'mapUrl' => MapEmbedUrl::forIframe($site),
                'footerTagline' => $site->footer_tagline ?: 'Informasi kegiatan, donasi, dan layanan jamaah.',
                'arismaContactWa' => $site->arisma_whatsapp ?: $phone,
                'arismaContactEmail' => $site->arisma_email ?: $email,
            ]);
        });
    }
}
