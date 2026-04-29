@php($title = 'Home')
@extends('layouts.app')

@section('content')
    <!-- Hero -->
   
    <section class="hero" style="background-image:url('{{ asset('img/hero1.jpg') }}'); background-size:cover; background-position:center; background-repeat:no-repeat;">
		<div class="overlay"></div>
        <div class="container">
            <div class="inner" style="max-width:800px">
                <h1 class="text-3xl leading-tight mb-3" style="font-size:3rem">{{ $heroTitle ?? 'Selamat Datang di Masjid' }}</h1>
                <p class="text-lg mb-4" style="color:#e5e7eb">{{ $heroSubtitle ?? 'Pusat ibadah, kajian, dan pemberdayaan umat.' }}</p>
    
            </div>
        </div>
    </section>

    <!-- About Mosque (cream background, 2 columns: text | photo slider) -->
    <section class="section" style="background:#fff7e6">
        <div class="container grid" style="grid-template-columns:1fr 1fr; gap:3rem; align-items:start">
            <div>
                <h2 class="title text-3xl mb-3" style="color:var(--primary)">Tentang Masjid</h2>
                <p class="text-sm text-muted mb-6 leading-loose">{{ $briefInfo ?? 'Deskripsi singkat tentang masjid dan tujuan pembangunan/renovasi.' }}</p>
                <div class="flex gap-3">
                    <a href="{{ route('profile') }}" class="btn btn-outline">Read More</a>
                    <a href="{{ route('donation') }}" class="btn ">Donasi</a>
                </div>
            </div>
            <div style="position:relative; aspect-ratio:16/9; background:#000; border:1px solid #e5e7eb; border-radius:0; overflow:hidden">
                <img id="about-slide" src="{{ ($aboutImages[0] ?? null) ? $aboutImages[0] : asset('img/about1.jpg') }}" alt="Masjid" style="width:100%; height:100%; object-fit:cover; display:block">
                <!-- Saya menambahkan tombol prev/next untuk slider sederhana -->
                <button type="button" aria-label="Prev" onclick="aboutPrev()" style="position:absolute; left:.5rem; top:50%; transform:translateY(-50%); background:rgba(0,0,0,.5); color:#fff; border:0; padding:.5rem .6rem; cursor:pointer">‹</button>
                <button type="button" aria-label="Next" onclick="aboutNext()" style="position:absolute; right:.5rem; top:50%; transform:translateY(-50%); background:rgba(0,0,0,.5); color:#fff; border:0; padding:.5rem .6rem; cursor:pointer">›</button>
            </div>
        </div>
        <script>
            (function(){
                // Saya me-render array aboutImages dari controller.
                // Jika array kosong, fallback ke gambar lokal.
                const images = @json($aboutImages ?? [ asset('img/about1.jpg'), asset('img/about2.jpg') ]);
                let idx = 0;
                const el = document.getElementById('about-slide');

                // Fungsi navigasi slider: next / prev
                // Saya buat sederhana agar mudah dipahami dan diubah oleh tim nanti.
                window.aboutNext = function(){ idx = (idx + 1) % images.length; el.src = images[idx]; };
                window.aboutPrev = function(){ idx = (idx - 1 + images.length) % images.length; el.src = images[idx]; };
            })();
        </script>
    </section>

    <!-- Daily Officers - full width row -->
    <section class="section" style="background:#ffffff">
        <div class="container">
            <div> {{-- perbaikan typo sebelumnya: ubah <div"> menjadi <div> --}}
                <h2 class="title text-2xl text-center mb-5">Petugas Harian</h2>
                @php($labelsMap = ['subuh' => 'Subuh','dzuhur' => 'Dzuhur','ashar' => 'Ashar','maghrib' => 'Maghrib','isya' => 'Isya'])
				<div class="officer-marquee" aria-label="Petugas Harian (auto slide)">
					<div id="officer-track" class="officer-marquee-track">
						@foreach(($officersByPrayer ?? []) as $key => $pair)
							<div class="officer-item">
								<div class="officer-card officer-card--{{ $key }}">
									<div class="officer-tag">{{ strtoupper($labelsMap[$key] ?? $key) }}</div>
									<div class="officer-content">
										<div class="officer-line">
											<div class="officer-k">Imam</div>
											<div class="officer-v">{{ $pair['imam'] ?? '-' }}</div>
										</div>
										<div class="officer-line">
											<div class="officer-k">Muadzin</div>
											<div class="officer-v">{{ $pair['muadzin'] ?? '-' }}</div>
										</div>
									</div>
									<div class="officer-icon" aria-hidden="true">
										@if($key === 'dzuhur')
											<svg viewBox="0 0 24 24" fill="none">
												<path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" fill="currentColor" opacity=".95"/>
												<path d="M12 2v2M12 20v2M4 12H2m20 0h-2M5.1 5.1l1.4 1.4M17.5 17.5l1.4 1.4M18.9 5.1l-1.4 1.4M6.5 17.5l-1.4 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
											</svg>
										@elseif($key === 'ashar')
											<svg viewBox="0 0 24 24" fill="none">
												<path d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" fill="currentColor" opacity=".9"/>
												<path d="M3 18c2.2-2.3 5.3-3.5 9-3.5s6.8 1.2 9 3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".9"/>
												<path d="M12 2v2M5.1 5.1l1.4 1.4M18.9 5.1l-1.4 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".9"/>
											</svg>
										@elseif($key === 'maghrib')
											<svg viewBox="0 0 24 24" fill="none">
												<path d="M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".9"/>
												<path d="M6 18c1.8-4.6 4.6-7 6-7s4.2 2.4 6 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".9"/>
												<path d="M12 4v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".9"/>
											</svg>
										@elseif($key === 'isya')
											<svg viewBox="0 0 24 24" fill="none">
												<path d="M14.5 2.8a8 8 0 1 0 6.7 13.7A7 7 0 1 1 14.5 2.8Z" fill="currentColor" opacity=".95"/>
												<path d="M7.2 7.4l.6 1.8 1.8.6-1.8.6-.6 1.8-.6-1.8-1.8-.6 1.8-.6.6-1.8Z" fill="currentColor" opacity=".9"/>
											</svg>
										@else
											{{-- subuh --}}
											<svg viewBox="0 0 24 24" fill="none">
												<path d="M14.5 2.8a8 8 0 1 0 6.7 13.7A7 7 0 1 1 14.5 2.8Z" fill="currentColor" opacity=".85"/>
												<path d="M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".9"/>
												<path d="M7.2 6.2l.6 1.8 1.8.6-1.8.6-.6 1.8-.6-1.8-1.8-.6 1.8-.6.6-1.8Z" fill="currentColor" opacity=".9"/>
											</svg>
										@endif
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
            </div>
        </div>
    </section>

	<!-- Kegiatan -->
	<section class="section" style="background:#fff7e6;">
		<div class="container">
			<div class="activities-head">
				<div>
					<div class="activities-kicker">Activities</div>
					<h2 class="title text-3xl m-0">Kegiatan Kami</h2>
				</div>
				<a href="{{ route('activities') }}" class="btn btn-outline">Lihat Semua</a>
			</div>

			{{-- activities dikirim dari controller; struktur diharapkan: image, title, desc, link --}}
			<div class="activities-grid">
				@foreach(($activities ?? []) as $act)
					<a href="{{ $act['link'] ?? route('activities') }}" class="activities-card" aria-label="{{ $act['title'] }}">
						<div class="activities-media">
							<img src="{{ $act['image'] }}" alt="{{ $act['title'] }}">
						</div>
						<div class="activities-body">
							<h3 class="activities-title">{{ $act['title'] }}</h3>
							<p class="activities-desc">{{ $act['desc'] }}</p>
							<div class="activities-cta">
								<span>Detail</span>
								<span class="activities-arrow" aria-hidden="true">→</span>
							</div>
						</div>
					</a>
				@endforeach
			</div>
		</div>
	</section>

	<style>
		/* Petugas Harian carousel */
		.officer-marquee{
			position:relative;
			overflow:hidden;
			padding:.25rem .25rem .65rem;
		}
		.officer-marquee-track{
			display:flex;
			gap:1rem;
			width:max-content;
			will-change: transform;
			animation: officer-marquee var(--officer-duration, 22s) linear infinite;
			transform: translateX(0px);
		}
		.officer-marquee:hover .officer-marquee-track{ animation-play-state: paused; }
		.officer-item{ flex:0 0 auto; width:260px; }
		.officer-card{
			position:relative;
			height:122px;
			padding:1rem 1rem .95rem;
			color:#fff;
			overflow:hidden;
			background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
			box-shadow: 0 14px 36px rgba(0,0,0,.10);
			border-radius:16px;
		}
		.officer-card::after{
			content:"";
			position:absolute;
			right:-50px; bottom:-60px;
			width:190px; height:190px;
			background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.22), rgba(255,255,255,0) 60%);
			transform: rotate(12deg);
			pointer-events:none;
		}
		.officer-tag{
			position:absolute;
			top:-10px;
			right:12px;
			padding:.35rem .7rem;
			border-radius:999px;
			background: rgba(255,255,255,.92);
			color:#2e2720;
			font-weight:800;
			font-size:.72rem;
			letter-spacing:.08em;
			text-transform:uppercase;
		}
		.officer-content{ position:relative; z-index:1; padding-right:70px; display:flex; flex-direction:column; gap:.65rem; }
		.officer-line{ display:flex; flex-direction:column; gap:.15rem; }
		.officer-k{ opacity:.92; font-size:.75rem; }
		.officer-v{ font-weight:800; font-size:.95rem; line-height:1.2; }
		.officer-icon{
			position:absolute;
			right:12px;
			bottom:12px;
			width:44px; height:44px;
			opacity:.9;
			z-index:1;
		}
		.officer-icon svg{ width:100%; height:100%; color:rgba(255,255,255,.92); }
		@keyframes officer-marquee{
			to { transform: translateX(calc(-1px * var(--officer-distance, 0))); }
		}

		/* Activities section */
		.activities-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.activities-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.35rem; }
		.activities-grid{ display:grid; grid-template-columns:repeat(3, 1fr); gap:1.25rem; }
		.activities-card{
			display:flex; flex-direction:column;
			text-decoration:none;
			color:inherit;
			background:transparent;
			border:0;
			box-shadow:none;
			overflow:hidden;
			transition: transform 160ms ease, box-shadow 160ms ease;
		}
		.activities-card:hover{
			transform: translateY(-2px);
			box-shadow:none;
		}
		.activities-media{
			aspect-ratio: 4 / 3;
			background:#efe7d5;
			overflow:hidden;
			border-radius:14px;
			box-shadow: 0 14px 34px rgba(0,0,0,.10);
		}
		.activities-media img{ width:100%; height:100%; object-fit:cover; display:block; transition: transform 260ms ease; }
		.activities-card:hover .activities-media img{ transform: scale(1.03); }
		.activities-body{ padding:.9rem .25rem 0; }
		.activities-title{ margin:0 0 .45rem; font-size:1.1rem; color:#2e2720; }
		.activities-desc{ margin:0 0 .85rem; color:rgba(46,39,32,.78); font-size:.85rem; line-height:1.6; }
		.activities-cta{ display:flex; align-items:center; justify-content:space-between; gap:.75rem; font-weight:700; color:var(--primary); }
		.activities-arrow{ width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; border-radius:999px; background:rgba(172,148,84,.14); }

		@media (max-width: 1000px){
			.container{ padding:0 1.5rem; }
			.activities-grid{ grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 700px){
			.activities-head{ align-items:flex-start; flex-direction:column; }
			.activities-grid{ grid-template-columns: 1fr; }
		}

		/* Upcoming events */
		.events-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.events-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.35rem; }
		.events-grid{ display:grid; grid-template-columns:repeat(3, 1fr); gap:1.25rem; }
		.event-card{
			display:block;
			text-decoration:none;
			color:inherit;
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.1rem 1.1rem 1.0rem;
			transition: transform 160ms ease, box-shadow 160ms ease;
		}
		.event-card:hover{ transform: translateY(-2px); box-shadow: 0 18px 44px rgba(0,0,0,.10); }
		.event-top{ display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:.75rem; }
		.event-date{ font-size:.82rem; color:rgba(46,39,32,.78); }
		.event-badge{ font-size:.72rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; color:var(--primary); background:rgba(172,148,84,.14); padding:.35rem .6rem; border-radius:999px; }
		.event-title{ font-weight:800; color:#2e2720; font-size:1.05rem; line-height:1.25; margin-bottom:.45rem; }
		.event-desc{ margin:0 0 .9rem; color:rgba(46,39,32,.74); font-size:.85rem; line-height:1.6; }
		.event-cta{ display:flex; align-items:center; justify-content:space-between; color:var(--primary); font-weight:800; }
		.event-arrow{ width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; border-radius:999px; background:rgba(172,148,84,.14); }

		/* Monthly report redesign */
		.report-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.25rem 1.25rem 1.15rem;
		}
		.report-card--soft{ background:linear-gradient(180deg, #ffffff 0%, #fffaf0 100%); }
		.report-head{ display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1rem; }
		.report-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.25rem; }
		.report-title{ font-weight:900; color:#2e2720; font-size:1.05rem; line-height:1.25; }
		.report-chip{ font-size:.72rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; color:var(--primary); background:rgba(172,148,84,.14); padding:.35rem .6rem; border-radius:999px; white-space:nowrap; }
		.report-kpi{ font-size:1.85rem; font-weight:900; color:#2e2720; margin:.15rem 0 .25rem; }
		.report-muted{ color:rgba(46,39,32,.72); font-size:.85rem; line-height:1.6; margin-bottom:.85rem; }
		.report-progress{ height:10px; background:rgba(17,24,39,.08); border-radius:999px; overflow:hidden; }
		.report-progress > span{ display:block; height:100%; background:linear-gradient(90deg, var(--primary), var(--primary-dark)); border-radius:999px; }
		.report-foot{ display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-top:.9rem; }
		.report-percent{ font-weight:900; color:#2e2720; }
		.report-link{ text-decoration:none; color:var(--primary); font-weight:900; }
		.report-list{ display:flex; flex-direction:column; gap:.6rem; margin:.1rem 0 .2rem; }
		.report-item{ display:flex; align-items:center; gap:.6rem; color:rgba(46,39,32,.78); font-size:.9rem; }
		.report-dot{ width:10px; height:10px; border-radius:999px; background:rgba(172,148,84,.35); box-shadow: 0 0 0 4px rgba(172,148,84,.12); }
		.report-muted2{ color:rgba(46,39,32,.70); font-size:.85rem; }

		@media (max-width: 1000px){
			.events-grid{ grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 700px){
			.events-head{ align-items:flex-start; flex-direction:column; }
			.events-grid{ grid-template-columns: 1fr; }
		}
	</style>

	<script>
		(function(){
			const track = document.getElementById('officer-track');
			if(!track) return;

			// Duplicate children once to create seamless loop.
			const original = Array.from(track.children);
			if(original.length < 2) return;

			original.forEach((node) => track.appendChild(node.cloneNode(true)));

			function compute(){
				const kids = Array.from(track.children);
				const half = Math.floor(kids.length / 2);
				const gap = parseFloat(getComputedStyle(track).gap || '0') || 0;
				let w = 0;
				for(let i = 0; i < half; i++){
					w += kids[i].getBoundingClientRect().width;
					if(i !== half - 1) w += gap;
				}
				track.style.setProperty('--officer-distance', Math.max(0, Math.round(w)));

				// speed: ~50px/s (tweakable)
				const duration = Math.max(14, Math.round(w / 50));
				track.style.setProperty('--officer-duration', duration + 's');
			}

			// pause while touching/dragging
			track.addEventListener('pointerdown', () => { track.style.animationPlayState = 'paused'; }, {passive:true});
			window.addEventListener('pointerup', () => { track.style.animationPlayState = ''; }, {passive:true});
			window.addEventListener('resize', () => compute());

			// prefers-reduced-motion
			if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches){
				track.style.animation = 'none';
				return;
			}

			// initial compute after layout
			window.setTimeout(compute, 60);
		})();
	</script>

	<!-- Nearest Events -->
	<section class="section" style="background:var(--bg-soft)">
		<div class="container">
			<div class="events-head">
				<div>
					<div class="events-kicker">Nearest</div>
					<h2 class="title text-3xl m-0">Kegiatan Terdekat</h2>
				</div>
				<a href="{{ route('activities') }}" class="btn btn-outline">Lihat Kalender</a>
			</div>
			<div class="events-grid">
				@foreach(($upcomingEvents ?? []) as $event)
					<a class="event-card" href="{{ route('activities') }}" aria-label="{{ $event['title'] ?? 'Kegiatan' }}">
						<div class="event-top">
							<div class="event-date">{{ $event['date'] ?? 'Tanggal' }}</div>
							<div class="event-badge">Event</div>
						</div>
						<div class="event-title">{{ $event['title'] ?? 'Kegiatan' }}</div>
						<p class="event-desc">{{ $event['summary'] ?? 'Ringkasan singkat...' }}</p>
						<div class="event-cta">
							<span>Detail</span>
							<span class="event-arrow" aria-hidden="true">→</span>
						</div>
					</a>
				@endforeach
			</div>
		</div>
	</section>

	<!-- Monthly Report -->
	<section class="section">
		<div class="container grid" style="grid-template-columns:1fr 1fr; gap:2rem">
			<div class="report-card">
				<div class="report-head">
					<div>
						<div class="report-kicker">Monthly</div>
						<div class="report-title">Progres Donasi Pembangunan</div>
					</div>
					<div class="report-chip">Bulan Ini</div>
				</div>
				<div class="report-kpi">{{ $monthlyConstructionAmount ?? 'Rp 0' }}</div>
				<div class="report-muted">Total donasi yang terkumpul bulan ini.</div>
				<div class="report-progress">
					<span style="width: {{ $monthlyConstructionPercent ?? 30 }}%"></span>
				</div>
				<div class="report-foot">
					<span class="report-percent">{{ $monthlyConstructionPercent ?? 30 }}%</span>
					<a href="{{ route('donation') }}" class="report-link">Donasi →</a>
				</div>
			</div>
			<div class="report-card report-card--soft">
				<div class="report-head">
					<div>
						<div class="report-kicker">Monthly</div>
						<div class="report-title">Ringkasan Kegiatan</div>
					</div>
					<div class="report-chip">Bulan Ini</div>
				</div>
				<div class="report-list">
					@foreach(($monthlyActivities ?? []) as $item)
						<div class="report-item">
							<span class="report-dot" aria-hidden="true"></span>
							<span>{{ $item }}</span>
						</div>
					@endforeach
				</div>
				<div class="report-foot">
					<span class="report-muted2">Update kegiatan terbaru setiap bulan.</span>
					<a href="{{ route('activities') }}" class="report-link">Lihat detail →</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Donation Motivation -->
	<section class="section" style="background:linear-gradient(90deg,#ecfeff,#f0fdfa)">
		<div class="container grid" style="grid-template-columns:2fr 1fr; gap:2rem; align-items:center">
			<div>
				<h2 class="text-2xl mb-3">{{ $donationMotivationTitle ?? 'Ayo Berbagi untuk Pembangunan' }}</h2>
				<p class="text-muted mb-4">{{ $donationMotivationText ?? 'Sedekah jariyah Anda akan menjadi amal yang terus mengalir.' }}</p>
				<a class="btn" href="{{ route('donation') }}">Donasi Sekarang</a>
			</div>
			<div class="card">
				<div class="card-header">Statistik Donasi</div>
				<p class="m-0 text-sm text-muted">Total Donatur: <strong>{{ $donorCount ?? 0 }}</strong></p>
				<p class="m-0 text-sm text-muted">Total Donasi: <strong>{{ $donationTotal ?? 'Rp 0' }}</strong></p>
			</div>
		</div>
	</section>

	<!-- Video & Map -->
	<section class="section">
		<div class="container grid" style="grid-template-columns:1fr 1fr; gap:2rem">
			<div class="card">
				<div class="card-header">Video Desain / Progress</div>
				<div style="position:relative; padding-top:56.25%; border-radius:.5rem; overflow:hidden; background:#000">
					<!-- Embed video placeholder -->
					@if(!empty($videoEmbedHtml))
						{!! $videoEmbedHtml !!}
					@else
						<iframe src="{{ $videoUrl ?? 'https://www.youtube.com/embed/dQw4w9WgXcQ' }}" title="Construction Video" allowfullscreen style="position:absolute; top:0; left:0; width:100%; height:100%; border:0"></iframe>
					@endif
				</div>
			</div>
			<div class="card">
				<div class="card-header">Lokasi Masjid</div>
				<div style="position:relative; padding-top:56.25%; border-radius:.5rem; overflow:hidden">
					<iframe src="{{ $mapUrl ?? 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed' }}" loading="lazy" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0"></iframe>
				</div>
			</div>
		</div>
	</section>
@endsection

