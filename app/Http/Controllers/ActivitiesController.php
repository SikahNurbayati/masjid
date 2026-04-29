<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

class ActivitiesController extends Controller
{
	public function __invoke(): View
	{
		return view('activities', [
			'routinePrograms' => [
				[
					'id' => 'tafsir-pagi',
					'title' => 'Kajian Tafsir (Pagi)',
					'schedule' => 'Ahad • 07:00 - 08:30',
					'speaker' => 'Ust. Ahmad',
					'desc' => 'Kajian tafsir tematik untuk memperkuat pemahaman Al-Qur’an dalam kehidupan sehari-hari.',
					'images' => [
						'https://picsum.photos/seed/tafsir1/960/640',
						'https://picsum.photos/seed/tafsir2/960/640',
						'https://picsum.photos/seed/tafsir3/960/640',
						'https://picsum.photos/seed/tafsir4/960/640',
					],
				],
				[
					'id' => 'hadits-malam',
					'title' => 'Kajian Hadits (Malam)',
					'schedule' => 'Jumat • 20:00 - 21:30',
					'speaker' => 'Ust. Yusuf',
					'desc' => 'Pembahasan hadits pilihan, akhlak, dan adab dalam bermasyarakat.',
					'images' => [
						'https://picsum.photos/seed/hadits1/960/640',
						'https://picsum.photos/seed/hadits2/960/640',
						'https://picsum.photos/seed/hadits3/960/640',
						'https://picsum.photos/seed/hadits4/960/640',
					],
				],
				[
					'id' => 'tahsin',
					'title' => 'Kelas Tahsin Al-Qur’an',
					'schedule' => 'Sabtu • 09:00 - 10:30',
					'speaker' => 'Tim Pengajar',
					'desc' => 'Perbaikan bacaan, makharijul huruf, dan tajwid untuk semua usia.',
					'images' => [
						'https://picsum.photos/seed/tahsin1/960/640',
						'https://picsum.photos/seed/tahsin2/960/640',
						'https://picsum.photos/seed/tahsin3/960/640',
						'https://picsum.photos/seed/tahsin4/960/640',
					],
				],
				[
					'id' => 'muslimah',
					'title' => 'Pengajian Muslimah',
					'schedule' => 'Rabu • 10:00 - 11:30',
					'speaker' => 'Ustadzah Aisyah',
					'desc' => 'Majelis ilmu untuk muslimah: fiqih, adab, keluarga, dan pembinaan ruhiyah.',
					'images' => [
						'https://picsum.photos/seed/muslimah1/960/640',
						'https://picsum.photos/seed/muslimah2/960/640',
						'https://picsum.photos/seed/muslimah3/960/640',
						'https://picsum.photos/seed/muslimah4/960/640',
					],
				],
			],
			'routineDescription' => 'Pengajian rutin setiap pekan membahas tafsir, hadits, dan fiqih.',
			'routineGallery' => [
				['url' => 'https://picsum.photos/seed/a/400'],
				['url' => 'https://picsum.photos/seed/b/400'],
				['url' => 'https://picsum.photos/seed/c/400'],
				['url' => 'https://picsum.photos/seed/d/400'],
				['url' => 'https://picsum.photos/seed/e/400'],
				['url' => 'https://picsum.photos/seed/f/400'],
			],
			'years' => range(date('Y'), date('Y') - 5),
			'holidayEvents' => [
				[
					'id' => 'idul-fitri',
					'year' => date('Y'),
					'title' => 'Idul Fitri',
					'date' => date('Y') . '-10-01',
					'summary' => 'Shalat Ied dan silaturahmi jamaah.',
					'image' => 'https://picsum.photos/seed/idulfitri/960/640',
					'images' => [
						'https://picsum.photos/seed/idulfitri1/960/640',
						'https://picsum.photos/seed/idulfitri2/960/640',
						'https://picsum.photos/seed/idulfitri3/960/640',
					],
				],
				[
					'id' => 'idul-adha',
					'year' => date('Y') - 1,
					'title' => 'Idul Adha',
					'date' => (date('Y') - 1) . '-06-17',
					'summary' => 'Shalat Ied dan penyembelihan qurban.',
					'image' => 'https://picsum.photos/seed/iduladha/960/640',
					'images' => [
						'https://picsum.photos/seed/iduladha1/960/640',
						'https://picsum.photos/seed/iduladha2/960/640',
						'https://picsum.photos/seed/iduladha3/960/640',
					],
				],
				[
					'id' => 'maulid-nabi',
					'year' => date('Y') - 2,
					'title' => 'Maulid Nabi',
					'date' => (date('Y') - 2) . '-09-28',
					'summary' => 'Peringatan maulid dengan kajian dan shalawat.',
					'image' => 'https://picsum.photos/seed/maulid/960/640',
					'images' => [
						'https://picsum.photos/seed/maulid1/960/640',
						'https://picsum.photos/seed/maulid2/960/640',
						'https://picsum.photos/seed/maulid3/960/640',
					],
				],
			],
			'mosqueName' => 'Masjid Al-Ikhlas',
			'addressShort' => 'Jakarta, Indonesia',
		]);
	}

	public function show(string $type, string $id): View
	{
		$data = $this->__invoke()->getData();

		$routines = $data['routinePrograms'] ?? [];
		$holidays = $data['holidayEvents'] ?? [];

		$source = $type === 'holiday' ? $holidays : $routines;
		$item = collect($source)->first(function ($x) use ($id) {
			return (string)($x['id'] ?? '') === (string)$id;
		});

		abort_if(!$item, 404);

		return view('activity-detail', [
			'type' => $type,
			'item' => $item,
			'mosqueName' => $data['mosqueName'] ?? null,
			'addressShort' => $data['addressShort'] ?? null,
		]);
	}
}


