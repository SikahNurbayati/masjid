<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
	public function __invoke(): View
	{
		// Saya menyusun data yang dikirim ke view 'home'.
		// Catatan untuk tim:
		// - Data ini sementara bersifat mock/static supaya view bisa langsung dirender.
		// - Jika nantinya data diambil dari DB/API, ganti array ini dengan query/servis yang sesuai.
		return view('home', [
			'heroTitle' => 'Selamat Datang di Masjid Jami Arrahmah',
			'heroSubtitle' => 'Pusat ibadah, kajian, dan kegiatan sosial umat.',
			'heroImage' => 'https://images.unsplash.com/photo-1583860927863-8b9f1f7284a1?q=80&w=1600&auto=format&fit=crop',
			'prayerTimesHeader' => [
				'subuh' => '04:35', 'dzuhur' => '11:58', 'ashar' => '15:12', 'maghrib' => '17:52', 'isya' => '19:02'
			],
			'briefInfo' => 'Masjid Jami Arrahmah bukan sekadar tempat bersujud, melainkan pusat peradaban dan syiar Islam di lingkungan Kelurahan Pasir Putih, Sawangan. Kami berkomitmen untuk menghadirkan pengelolaan masjid yang modern, transparan, dan akuntabel, menjadikan masjid ini sebagai rumah yang nyaman bagi jamaah untuk beribadah serta mempererat ukhuwah Islamiyah.',
			'constructionProgressPercent' => 55,
			'prayerTimes' => [
				'subuh' => '04:35',
				'dzuhur' => '11:58',
				'ashar' => '15:12',
				'maghrib' => '17:52',
				'isya' => '19:02',
			],
			'officersByPrayer' => [
				'subuh' => ['imam' => 'Ust. Ahmad', 'muadzin' => 'Bpk. Fajar'],
				'dzuhur' => ['imam' => 'Ust. Yusuf', 'muadzin' => 'Sdr. Hendra'],
				'ashar' => ['imam' => 'Ust. Ali', 'muadzin' => 'Bpk. Salim'],
				'maghrib' => ['imam' => 'Ust. Hamzah', 'muadzin' => 'Sdr. Rafi'],
				'isya' => ['imam' => 'Ust. Salman', 'muadzin' => 'Bpk. Naufal'],
			],
			'upcomingEvents' => [
				['title' => 'Kajian Kitab Riyadhus Shalihin', 'date' => 'Jumat, 20:00', 'summary' => 'Bab Ikhlas & Niat'],
				['title' => 'Pelatihan Tahsin Al-Qur\'an', 'date' => 'Sabtu, 09:00', 'summary' => 'Makharijul Huruf'],
				['title' => 'Santunan Yatim', 'date' => 'Ahad, 10:00', 'summary' => 'Program bulanan'],
			],
			'monthlyConstructionAmount' => 'Rp 45.300.000',
			'monthlyConstructionPercent' => 30,
			'monthlyActivities' => [
				'4 Kajian Rutin pekanan',
				'1 Pelatihan Tahsin',
				'1 Kegiatan Sosial',
			],
			'donationMotivationTitle' => 'Sedekah Jariyah untuk Pembangunan Masjid',
			'donationMotivationText' => 'Dukungan Anda akan menjadi amal yang terus mengalir pahalanya. Mari bantu selesaikan pembangunan.',
			'donorCount' => 128,
			'donationTotal' => 'Rp 210.750.000',
			'videoUrl' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
			'mapUrl' => 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed',
			'mosqueName' => 'Masjid Jami Arrahmah',
			'addressShort' => 'Jakarta, Indonesia',
			// Saya tambahkan array gambar untuk slider "About" — gunakan asset() sehingga path konsisten.
			'aboutImages' => [
				asset('img/about1.jpg'),
				asset('img/about2.jpg'),
				asset('img/about3.jpg'),
			],
			// Daftar kegiatan mock untuk section "Activities".
			// Struktur: image, title, desc, link — tim bisa menyesuaikan jika ada model Activity.
			'activities' => [
				[
					'image' => asset('img/kegiatan1.jpg'),
					'title' => 'Kajian Kitab: Riyadhus Shalihin',
					'desc' => 'Kajian rutin mingguan tentang akhlak dan kehidupan sehari-hari.',
					'link' => route('activities'),
				],
				[
					'image' => asset('img/kegiatan2.jpg'),
					'title' => 'Pelatihan Tahsin Al-Qur\'an',
					'desc' => 'Kelas perbaikan bacaan Al-Qur\'an untuk semua usia.',
					'link' => route('activities'),
				],
				[
					'image' => asset('img/kegiatan3.jpg'),
					'title' => 'Santunan Anak Yatim',
					'desc' => 'Program sosial bulanan: santunan dan pembinaan.',
					'link' => route('activities'),
				],
				[
					'image' => asset('img/kegiatan3.jpg'),
					'title' => 'Santunan Anak Yatim',
					'desc' => 'Program sosial bulanan: santunan dan pembinaan.',
					'link' => route('activities'),
				],
				[
					'image' => asset('img/kegiatan1.jpg'),
					'title' => 'Kajian Kitab: Riyadhus Shalihin',
					'desc' => 'Kajian rutin mingguan tentang akhlak dan kehidupan sehari-hari.',
					'link' => route('activities'),
				],
				[
					'image' => asset('img/kegiatan2.jpg'),
					'title' => 'Pelatihan Tahsin Al-Qur\'an',
					'desc' => 'Kelas perbaikan bacaan Al-Qur\'an untuk semua usia.',
					'link' => route('activities'),
				],
			],
		]);
	}
}


