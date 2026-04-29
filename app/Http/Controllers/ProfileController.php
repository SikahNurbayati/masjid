<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProfileController extends Controller
{
	public function __invoke(): View
	{
		return view('profile', [
			'heroImage' => asset('img/hero1.jpg'),
			'history' => str_repeat("Masjid didirikan untuk memfasilitasi ibadah umat. ", 20),
			'historyTimeline' => [
				[
					'year' => '1990',
					'title' => 'Awal Berdiri',
					'desc' => 'Masjid mulai dibangun sebagai pusat ibadah dan pembinaan jamaah di lingkungan sekitar.',
				],
				[
					'year' => '2005',
					'title' => 'Perluasan Fasilitas',
					'desc' => 'Penambahan ruang serbaguna, perbaikan sanitasi, dan peningkatan kenyamanan jamaah.',
				],
				[
					'year' => '2018',
					'title' => 'Program Sosial & Pendidikan',
					'desc' => 'Mulai berjalan kelas tahsin, kajian rutin, santunan yatim, dan pemberdayaan warga.',
				],
				[
					'year' => 'Sekarang',
					'title' => 'Modernisasi Pengelolaan',
					'desc' => 'Pengelolaan yang lebih transparan, rapi, dan terintegrasi dengan informasi digital.',
				],
			],
			'vision' => 'Menjadi pusat ibadah, ilmu, dan kemaslahatan.',
			'missions' => [
				'Menyelenggarakan ibadah yang khusyuk dan tertib',
				'Meningkatkan literasi keislaman',
				'Memberdayakan masyarakat sekitar',
			],
			'structure' => [
				['role' => 'Ketua DKM', 'name' => 'H. Abdullah', 'group' => 'Inti'],
				['role' => 'Wakil Ketua', 'name' => 'Bpk. Rizwan', 'group' => 'Inti'],
				['role' => 'Sekretaris', 'name' => 'Bpk. Salman', 'group' => 'Inti'],
				['role' => 'Bendahara', 'name' => 'Ibu Aisyah', 'group' => 'Inti'],
				['role' => 'Seksi Ibadah', 'name' => 'Ust. Ali', 'group' => 'Bidang'],
				['role' => 'Seksi Pendidikan', 'name' => 'Ust. Yusuf', 'group' => 'Bidang'],
				['role' => 'Seksi Sosial', 'name' => 'Bpk. Fajar', 'group' => 'Bidang'],
				['role' => 'Seksi Humas', 'name' => 'Sdr. Hendra', 'group' => 'Bidang'],
			],
			'mosqueName' => 'Masjid Al-Ikhlas',
			'addressShort' => 'Jakarta, Indonesia',
		]);
	}
}


