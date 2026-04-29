<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminBasicAuth
{
	public function handle(Request $request, Closure $next): Response
	{
		$user = env('ADMIN_USER');
		$pass = env('ADMIN_PASS');
		if (! $user || ! $pass) {
			return new Response('Admin credentials not configured.', 503);
		}

		$providedUser = $request->getUser();
		$providedPass = $request->getPassword();

		if ($providedUser !== $user || $providedPass !== $pass) {
			$headers = ['WWW-Authenticate' => 'Basic realm="Admin"'];
			return new Response('Unauthorized.', 401, $headers);
		}

		return $next($request);
	}
}


