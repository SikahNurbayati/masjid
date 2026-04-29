<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ContactMessage;

class ContactController extends Controller
{
	public function index(): View
	{
		return view('contact', [
			'address' => 'Jl. Mawar No. 10, Jakarta',
			'phone' => '+62 812-3456-7890',
			'email' => 'info@masjid.local',
			'mapUrl' => 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed',
			'mosqueName' => 'Masjid Al-Ikhlas',
			'addressShort' => 'Jakarta, Indonesia',
		]);
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => ['required','string','max:255'],
			'email' => ['required','email','max:255'],
			'message' => ['required','string','max:5000'],
		]);

		ContactMessage::create($validated);
		return back()->with('status', 'Pesan Anda telah terkirim.');
	}
}


