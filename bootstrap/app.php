<?php

use App\Http\Middleware\AdminBasicAuth;
use App\Http\Middleware\AdminRole;
use App\Http\Middleware\BlockLegacyAdminPath;
use App\Http\Middleware\RequirePanelEntryGate;
use App\Http\Middleware\RevokePanelEntryOnPublicSite;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin.basic' => AdminBasicAuth::class,
            'admin.role' => AdminRole::class,
            'panel.entry' => RequirePanelEntryGate::class,
        ]);

        $middleware->web(prepend: [
            BlockLegacyAdminPath::class,
        ]);

        $middleware->web(append: [
            RevokePanelEntryOnPublicSite::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        /*
         * Livewire hanya meneruskan isi error unggah jika status HTTP = 422.
         * PostTooLargeException bawaan memakai 413, sehingga klien jatuh ke
         * validation.uploaded (pesan generik). Untuk endpoint unggah Livewire,
         * kembalikan 422 + errors.files.0 agar penyebabnya satu dan jelas.
         */
        $exceptions->renderable(function (PostTooLargeException $e, Request $request) {
            $path = $request->path();
            // Aplikasi di subpath (mis. /masjid/...) → path "masjid/livewire-…/upload-file"
            if (! preg_match('#(^|/)livewire-[a-f0-9]+/upload-file$#', $path)) {
                return null;
            }

            $message = __('validation.upload_post_too_large');

            return response()->json([
                'message' => $message,
                'errors' => [
                    'files.0' => [$message],
                ],
            ], 422);
        });

        $exceptions->renderable(function (TokenMismatchException $e, Request $request) {
            if ($request->is('contact') && $request->isMethod('POST')) {
                return redirect()
                    ->route('contact')
                    ->withInput($request->except('_token'))
                    ->with('session_expired', true);
            }

            if ($request->is('donation') && $request->isMethod('POST')) {
                return redirect()
                    ->route('donation')
                    ->withInput($request->except('_token'))
                    ->with('session_expired', true);
            }

            return null;
        });
    })->create();
