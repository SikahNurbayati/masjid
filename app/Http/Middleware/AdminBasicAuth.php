<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $config = config('masjid.admin_basic_auth', []);
        $enabled = (bool) ($config['enabled'] ?? false);
        $user = $config['user'] ?? null;
        $pass = $config['pass'] ?? null;

        if (! $enabled || ! filled($user) || ! filled($pass)) {
            return $next($request);
        }

        $providedUser = $request->getUser();
        $providedPass = $request->getPassword();

        if ($providedUser !== $user || $providedPass !== $pass) {
            return new Response('Unauthorized.', 401, [
                'WWW-Authenticate' => 'Basic realm="Panel Admin Masjid"',
            ]);
        }

        return $next($request);
    }
}
