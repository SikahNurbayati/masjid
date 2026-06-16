<?php

namespace App\Http\Middleware;

use App\Support\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminRole
{
	public function handle(Request $request, Closure $next): Response
	{
		if (! UserRole::canAccessPanel($request->user())) {
			abort(403);
		}

		return $next($request);
	}
}


