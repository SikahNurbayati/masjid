<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ArismaController extends Controller
{
	public function __invoke(): View
	{
		return view('arisma', [
			'intro' => 'Arisma adalah wadah kreativitas dan kontribusi generasi muda masjid.',
			'programs' => [
				'Kelas Tahfidz Remaja',
				'Klub Desain & Media Dakwah',
				'Kegiatan Sosial Remaja',
			],
			'contactWa' => '+62 812-0000-1111',
			'contactEmail' => 'arisma@masjid.local',
			'mosqueName' => 'Masjid Al-Ikhlas',
			'addressShort' => 'Jakarta, Indonesia',
		]);
	}
}


