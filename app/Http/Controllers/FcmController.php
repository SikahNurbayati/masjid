<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class FcmController extends Controller
{
	public function register(Request $request): JsonResponse
	{
		$validated = $request->validate([
			'token' => ['required','string','max:2048'],
		]);

		if (Auth::check()) {
			$user = Auth::user();
			$user->fcm_token = $validated['token'];
			$user->save();
		} else {
			DB::table('personal_access_tokens')->updateOrInsert(
				['name' => 'guest_fcm_'.substr(hash('sha256', $validated['token']),0,20)],
				['token' => hash('sha256', $validated['token']), 'abilities' => json_encode(['fcm'])]
			);
		}

		return response()->json(['ok' => true]);
	}
}


