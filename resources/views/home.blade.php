@php($title = 'Home')
@extends('layouts.app')

@section('content')
    <!-- Hero -->
    <section class="hero hero-ref" style="background-image:url('{{ $heroBackgroundUrl ?? asset('img/hero1.jpg') }}'); background-size:cover; background-position:center; background-repeat:no-repeat;">
		<div class="overlay overlay-ref"></div>
        <div class="container hero-ref-inner">
			<div class="hero-ref-content">
				<div class="hero-ref-welcome">{{ $heroKicker ?? 'Welcome' }}</div>
				<div class="hero-ref-sub">{{ $heroSubtitle ?? 'Pusat ibadah, kajian, dan pemberdayaan umat.' }}</div>

				<div class="hero-ref-ornament" aria-hidden="true">
					<span></span><span></span><span></span><span></span><span></span>
				</div>

				@php($verseTranslation = $heroVerseTranslation ?? '“Dan Allah mengundang ke Darussalam (surga).”')
				@php($verseRef = $heroVerseRef ?? 'Yunus: 25')
				@php($verseArabic = $heroVerseArabic ?? 'وَاللَّهُ يَدْعُو إِلَىٰ دَارِ السَّلَامِ')

				<div class="hero-ref-quote" aria-label="Dalil dan terjemahan">
					<div class="hero-ref-quote-text">{{ $verseTranslation }}</div>
					<div class="hero-ref-quote-ref">{{ $verseRef }}</div>
					<div class="hero-ref-quote-ar">{{ $verseArabic }}</div>
				</div>

				<div class="hero-ref-title">{{ $heroTitle ?? 'Selamat Datang di Masjid' }}</div>
				<a class="hero-ref-cta" href="{{ $heroCtaUrl ?? route('profile') }}">{{ $heroCtaLabel ?? 'Kenali kami' }}</a>
			</div>
        </div>
    </section>

	<style>
		.hero-ref{
			min-height: 92vh;
			display:flex;
			align-items:center;
			text-align:center;
		}
		.overlay-ref{
			background:
				linear-gradient(180deg, rgba(0,0,0,.35) 0%, rgba(0,0,0,.62) 100%);
		}
		.hero-ref-inner{
			position:relative;
			z-index:1;
			display:flex;
			justify-content:center;
		}
		.hero-ref-content{
			max-width: 820px;
			margin: 0 auto;
			padding-top: 6.2rem; /* space for fixed global header */
		}
		.hero-ref-welcome{
			font-size:.78rem;
			letter-spacing:.28em;
			text-transform:uppercase;
			color:rgba(255,255,255,.84);
			margin-bottom:.45rem;
			font-weight:400;
		}
		.hero-ref-title{
			margin-top: .85rem;
			margin-bottom: .85rem;
			font-family:'Poppins', system-ui, sans-serif;
			font-weight:300;
			font-size: .95rem;
			letter-spacing:.06em;
			text-transform:uppercase;
			color:rgba(255,255,255,.78);
		}
		.hero-ref-sub{
			margin:0 auto .85rem;
			max-width: 65ch;
			color:rgba(255,255,255,.82);
			font-size:.96rem;
			line-height:1.65;
			font-weight:300;
		}
		.hero-ref-ornament{
			display:flex;
			justify-content:center;
			gap:.35rem;
			margin: .55rem 0 .95rem;
			opacity:.95;
		}
		.hero-ref-ornament span{
			width:5px;
			height:5px;
			border-radius:999px;
			background: rgba(172,148,84,.95);
			box-shadow: 0 0 0 6px rgba(172,148,84,.12);
		}
		.hero-ref-quote{
			margin: 0 auto 1.35rem;
			padding: 0 .25rem;
		}
		.hero-ref-quote-text{
			font-family: 'Cinzel', Georgia, serif;
			text-transform: uppercase;
			color:#fff;
			font-size: clamp(1.65rem, 4.15vw, 2.85rem);
			line-height:1.16;
			letter-spacing:.03em;
			font-weight:400;
			text-shadow: 0 18px 50px rgba(0,0,0,.55);
		}
		.hero-ref-quote-ref{
			margin-top:.7rem;
			font-size:.78rem;
			letter-spacing:.10em;
			text-transform: uppercase;
			color: rgba(172,148,84,.92);
			font-weight:400;
		}
		.hero-ref-quote-ar{
			margin-top:.55rem;
			font-family:'Amiri', serif;
			font-size:1.05rem;
			line-height:1.85;
			color: rgba(255,255,255,.86);
			direction: rtl;
			text-shadow: 0 14px 34px rgba(0,0,0,.45);
			font-weight:400;
		}
		.hero-ref-cta{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			padding:.72rem 1.15rem;
			border-radius:6px;
			background: var(--primary);
			color:#fff;
			text-decoration:none;
			font-weight:400;
			font-size:.82rem;
			box-shadow: 0 14px 34px rgba(172,148,84,.30);
			transition: transform 160ms ease, background 160ms ease, box-shadow 160ms ease;
		}
		.hero-ref-cta:hover{
			background: var(--primary-dark);
			transform: translateY(-1px);
			box-shadow: 0 18px 44px rgba(172,148,84,.34);
		}

		@media (max-width: 700px){
			.hero-ref-content{ padding-top: 6.75rem; }
			.hero-ref-sub{ font-size: .92rem; }
			.hero-ref-quote-ar{ font-size: 1.0rem; }
		}
		@media (max-width: 480px){
			.hero-ref-content{ padding-top: 8.25rem; }
			.hero-ref-welcome{ font-size:.7rem; letter-spacing:.2em; }
			.hero-ref-quote-text{ font-size: clamp(1.35rem, 6.5vw, 2rem); }
		}
	</style>

	<!-- Jadwal salat ringkas (antara hero & tentang) -->
	<style>
		.home-about-wrap{
			background:#fff7e6;
			position:relative;
			padding-top:3.5rem;
		}
		.prayer-strip-seam{
			position:relative;
			z-index:6;
			height:0;
			margin:0;
		}
		.prayer-strip-bridge{
			position:absolute;
			top:0;
			left:0;
			right:0;
			transform:translateY(-58%);
			margin:0;
		}
		.prayer-strip-card{
			background:#fff;
			border:1px solid rgba(172,148,84,.22);
			border-radius:14px;
			box-shadow:0 14px 38px rgba(17,24,39,.10);
			padding:.55rem .7rem;
			overflow-x:auto;
			-webkit-overflow-scrolling:touch;
			scrollbar-width:none;
		}
		.prayer-strip-card::-webkit-scrollbar{ display:none; }
		.prayer-strip-items{
			display:flex;
			align-items:stretch;
			justify-content:space-between;
			gap:.25rem;
			min-width:100%;
		}
		.prayer-strip-item{
			flex:1 1 0;
			min-width:4.25rem;
			text-align:center;
			padding:.42rem .3rem;
			border-radius:10px;
			border:1px solid transparent;
			transition:background 160ms ease, border-color 160ms ease, opacity 160ms ease;
		}
		.prayer-strip-item.is-next{
			background:rgba(172,148,84,.16);
			border-color:rgba(172,148,84,.42);
			box-shadow:0 0 0 1px rgba(172,148,84,.18);
		}
		.prayer-strip-item.is-next .prayer-strip-label{
			color:var(--primary,#ac9454);
			font-weight:700;
		}
		.prayer-strip-item.is-next .prayer-strip-time{
			color:var(--primary-dark,#8f7a43);
		}
		.prayer-strip-item.is-next .prayer-strip-badge{
			display:block;
		}
		.prayer-strip-badge{
			display:none;
			margin-top:.12rem;
			font-size:.52rem;
			letter-spacing:.08em;
			text-transform:uppercase;
			color:var(--primary,#ac9454);
			font-weight:700;
			line-height:1.1;
		}
		.prayer-strip-item.is-passed{ opacity:.52; }
		.prayer-strip-label{
			font-size:.62rem;
			letter-spacing:.1em;
			text-transform:uppercase;
			color:rgba(46,39,32,.58);
			margin-bottom:.18rem;
			line-height:1.2;
		}
		.prayer-strip-time{
			font-size:.9rem;
			font-weight:600;
			font-variant-numeric:tabular-nums;
			color:#2e2720;
			line-height:1.15;
		}
		.prayer-strip-fallback{
			margin:0;
			padding:.65rem 1rem;
			text-align:center;
			font-size:.82rem;
			color:rgba(46,39,32,.62);
			background:#fff;
			border:1px solid rgba(172,148,84,.18);
			border-radius:14px;
			box-shadow:0 10px 28px rgba(17,24,39,.06);
		}
		@media (max-width: 520px){
			.home-about-wrap{ padding-top:3rem; }
			.prayer-strip-card{ padding:.5rem .45rem; }
			.prayer-strip-items{
				justify-content:flex-start;
				width:max-content;
				min-width:100%;
			}
			.prayer-strip-item{ min-width:3.65rem; padding:.38rem .22rem; }
			.prayer-strip-label{ font-size:.58rem; }
			.prayer-strip-time{ font-size:.84rem; }
		}
	</style>

	<div class="prayer-strip-seam" id="section-prayer" data-prayer-endpoint="{{ route('api.prayer-times') }}">
		<div class="prayer-strip-bridge">
			<div class="container">
				<div class="prayer-strip-card" id="prayer-strip-card" @if(empty($prayerTimes)) hidden @endif>
					<div class="prayer-strip-items" id="prayer-rows">
						@foreach(($prayerTimes['items'] ?? []) as $row)
							@if(! in_array($row['key'] ?? '', ['sunrise', 'terbit'], true))
								<div class="prayer-strip-item" data-prayer-key="{{ $row['key'] }}" data-prayer-iso="{{ $row['iso'] }}" data-prayer-label="{{ $row['label'] }}">
									<div class="prayer-strip-label">{{ $row['label'] }}</div>
									<div class="prayer-strip-time">{{ $row['time'] }}</div>
									<div class="prayer-strip-badge">Berikutnya</div>
								</div>
							@endif
						@endforeach
					</div>
				</div>
				<p class="prayer-strip-fallback" id="prayer-fallback-msg" @if(!empty($prayerTimes)) hidden @endif>Memuat jadwal salat…</p>
			</div>
		</div>
	</div>

	<div class="home-about-wrap">
    <!-- About Mosque (cream background, 2 columns: text | photo slider) -->
    <section class="section about2">
        <div class="about2-ornament" aria-hidden="true"></div>
        <div class="container about2-grid">
            <div class="about2-text reveal-on-scroll">
                <div class="about2-kicker">{{ $aboutKicker ?? 'Tentang masjid' }}</div>
                <h2 class="about2-title">{{ $aboutTitle ?? 'Tentang Masjid' }}</h2>
                <p class="about2-desc">{{ $briefInfo ?? 'Deskripsi singkat tentang masjid dan tujuan pembangunan/renovasi.' }}</p>
                <div class="about2-actions">
                    <a href="{{ $aboutCtaPrimaryUrl ?? route('profile') }}" class="btn btn-outline">{{ $aboutCtaPrimaryLabel ?? 'Selengkapnya' }}</a>
                    <a href="{{ $aboutCtaSecondaryUrl ?? route('donation') }}" class="btn">{{ $aboutCtaSecondaryLabel ?? 'Donasi' }}</a>
                </div>
            </div>
            <div class="about2-media reveal-on-scroll" style="transition-delay:90ms">
                <div class="about2-frame">
                    <img id="about-slide" src="{{ ($aboutImages[0] ?? null) ? $aboutImages[0] : asset('img/about1.jpg') }}" alt="Masjid">
                    <button type="button" class="about2-nav about2-nav--prev" aria-label="Prev" onclick="aboutPrev()">‹</button>
                    <button type="button" class="about2-nav about2-nav--next" aria-label="Next" onclick="aboutNext()">›</button>
                </div>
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
	</div>

	<style>
		.about2{
			position:relative;
			background:transparent;
			overflow:hidden;
			padding-top:.5rem;
		}
		.about2-ornament{
			position:absolute;
			inset:0;
			opacity:.22;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.55' stroke-width='1'%3E%3Cpath d='M120 12c25 0 48 11 64 27s27 39 27 64-11 48-27 64-39 27-64 27-48-11-64-27-27-39-27-64 11-48 27-64 39-27 64-27Z'/%3E%3Cpath d='M120 44c16 0 31 7 41 17s17 25 17 41-7 31-17 41-25 17-41 17-31-7-41-17-17-25-17-41 7-31 17-41 25-17 41-17Z'/%3E%3Cpath d='M120 76c8 0 15 3 20 8s8 12 8 20-3 15-8 20-12 8-20 8-15-3-20-8-8-12-8-20 3-15 8-20 12-8 20-8Z'/%3E%3Cpath d='M120 0v240M0 120h240M35 35l170 170M205 35 35 205'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 260px 260px;
			background-repeat: repeat;
			filter: blur(.1px);
		}
		.about2-grid{
			position:relative;
			z-index:1;
			display:grid;
			grid-template-columns: 1.05fr .95fr;
			gap: 2.5rem;
			align-items:center;
		}
		.about2-kicker{
			font-size:.78rem;
			letter-spacing:.18em;
			text-transform:uppercase;
			color:rgba(46,39,32,.62);
			margin-bottom:.65rem;
		}
		.about2-title{
			margin:0 0 .85rem;
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.04em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.55rem, 2.4vw, 2.05rem);
			line-height:1.25;
		}
		.about2-desc{
			margin:0 0 1.2rem;
			color:rgba(46,39,32,.74);
			font-size:.8rem;
			line-height:1.9;
			max-width: 62ch;
		}
		.about2-actions{ display:flex; flex-wrap:wrap; gap:.65rem; align-items:center; }
		.about2-actions .btn{ border-radius:8px; padding:.7rem 1.05rem; font-weight:400; }
		.about2-actions .btn-outline{ border-width:1.5px; }

		.about2-frame{
			position:relative;
			aspect-ratio: 16 / 11;
			border-radius:16px;
			overflow:hidden;
			background:transparent;
			border:0;
			box-shadow: 0 18px 50px rgba(17,24,39,.10);
		}
		.about2-frame img{
			width:100%;
			height:100%;
			object-fit:cover;
			display:block;
			transform: scale(1);
			transition: transform 480ms ease;
		}
		.about2-frame:hover img{ transform: scale(1.06); }
		.about2-nav{
			position:absolute;
			top:50%;
			transform: translateY(-50%);
			border:1px solid rgba(255,255,255,.25);
			background:rgba(0,0,0,.45);
			color:#fff;
			width:40px;
			height:40px;
			border-radius:999px;
			cursor:pointer;
			font-size:1.35rem;
			line-height:1;
			display:inline-flex;
			align-items:center;
			justify-content:center;
			transition: background 160ms ease, transform 160ms ease;
		}
		.about2-nav:hover{ background:rgba(0,0,0,.62); transform: translateY(-50%) scale(1.03); }
		.about2-nav--prev{ left:.75rem; }
		.about2-nav--next{ right:.75rem; }

		/* reveal */
		.reveal-on-scroll{ opacity:1; transform:none; }
		.js .reveal-on-scroll{
			opacity:0;
			transform: translateY(16px);
			transition: opacity 560ms ease, transform 560ms cubic-bezier(.2,.8,.2,1);
			will-change: opacity, transform;
		}
		.reveal-on-scroll.in{ opacity:1; transform: translateY(0); }
		@media (prefers-reduced-motion: reduce){
			.reveal-on-scroll{ opacity:1; transform:none; transition:none; }
		}
		@media (max-width: 950px){
			.about2-grid{ grid-template-columns: 1fr; }
		}
	</style>

	<script>
		(function(){
			function init(){
				const els = Array.from(document.querySelectorAll('.reveal-on-scroll'));
				if(!els.length) return;
				if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
				const io = new IntersectionObserver((entries) => {
					for(const e of entries){
						if(!e.isIntersecting) continue;
						e.target.classList.add('in');
						io.unobserve(e.target);
					}
				}, { threshold: 0.14, rootMargin: '0px 0px -10% 0px' });
				els.forEach((el) => io.observe(el));
			}
			if(document.readyState === 'loading'){
				document.addEventListener('DOMContentLoaded', init, { once:true });
			}else{
				init();
			}
		})();
	</script>

	<!-- (No front-end accordion behavior) -->

    <!-- Daily Officers - full width row -->
    <section class="section" style="background:#ffffff">
        <div class="container">
            <div> {{-- perbaikan typo sebelumnya: ubah <div"> menjadi <div> --}}
				<div class="officers-head">
					<div>
						<div class="officers-kicker">{{ $officersSectionKicker ?? 'Harian' }}</div>
						<h2 class="title text-3xl m-0">{{ $officersSectionTitle ?? 'Petugas Harian' }}</h2>
					</div>
					<!-- <div class="officers-sub">Geser untuk melihat semua waktu sholat.</div> -->
				</div>
                @php($labelsMap = ['subuh' => 'Subuh','dzuhur' => 'Dzuhur','ashar' => 'Ashar','maghrib' => 'Maghrib','isya' => 'Isya'])
				<div class="officers-marquee" aria-label="Petugas Harian (auto slide)">
					<div id="officer-track" class="officers-track">
						@foreach(($officersByPrayer ?? []) as $key => $pair)
							<div class="officer-item">
								<div class="officer-card">
									<div class="officer-head">
										<div class="officer-tag">{{ strtoupper($labelsMap[$key] ?? $key) }}</div>
										<div class="officer-dot" aria-hidden="true"></div>
									</div>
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
								</div>
							</div>
						@endforeach
					</div>
				</div>
            </div>
        </div>
    </section>

	<!-- Kegiatan -->
	<section class="section home-activities2">
		<div class="home-activities2-ornament" aria-hidden="true"></div>
		<div class="container">
			<div class="ha2-head reveal-on-scroll">
				<div>
					<div class="ha2-kicker">{{ $activitiesKicker ?? 'Activities' }}</div>
					<h2 class="ha2-title">{{ $activitiesHeading ?? 'Kegiatan Kami' }}</h2>
					<div class="ha2-ornament" aria-hidden="true">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
				</div>
				<a href="{{ route('activities') }}" class="ha2-link">Lihat Semua →</a>
			</div>

			{{-- activities dikirim dari controller; struktur diharapkan: image, title, desc, link --}}
			<div class="ha2-grid">
				@foreach(($activities ?? []) as $act)
					<a href="{{ $act['link'] ?? route('activities') }}" class="ha2-card reveal-on-scroll" aria-label="{{ $act['title'] }}">
						<div class="ha2-media">
							<img src="{{ $act['image'] }}" alt="{{ $act['title'] }}" loading="lazy" decoding="async">
						</div>
						<div class="ha2-body">
							@if(!empty($act['typeLabel']))
								<div class="ha2-type">{{ $act['typeLabel'] }}</div>
							@endif
							<div class="ha2-name">{{ $act['title'] }}</div>
							<div class="ha2-desc">{{ $act['desc'] }}</div>
							<div class="ha2-cta">
								<span>Detail</span>
								<span class="ha2-arrow" aria-hidden="true">→</span>
							</div>
						</div>
					</a>
				@endforeach
			</div>
		</div>
	</section>

	<style>
		/* Petugas Harian (simple, clean like Activities) */
		.officers-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.officers-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.35rem; }
		.officers-sub{ font-size:.85rem; color:rgba(46,39,32,.78); }

		/* auto marquee (smooth) */
		.officers-marquee{
			position:relative;
			overflow-x:hidden;
			overflow-y:visible;
			padding:.15rem .1rem .55rem;
			background:#fff;
		}
		/* smooth fade edges (left/right) */
		.officers-marquee::before,
		.officers-marquee::after{
			content:"";
			position:absolute;
			top:0;
			bottom:0;
			width:56px;
			z-index:3;
			pointer-events:none;
		}
		.officers-marquee::before{
			left:0;
			background:linear-gradient(90deg, #fff 0%, rgba(255,255,255,0) 100%);
		}
		.officers-marquee::after{
			right:0;
			background:linear-gradient(270deg, #fff 0%, rgba(255,255,255,0) 100%);
		}
		@media (max-width: 520px){
			.officers-marquee::before,
			.officers-marquee::after{ width:38px; }
		}
		.officers-track{
			display:flex;
			gap:1rem;
			width:max-content;
			will-change: transform;
			animation: officers-marquee var(--officer-duration, 22s) linear infinite;
			transform: translateX(0px);
		}
		.officers-marquee:hover .officers-track{ animation-play-state: paused; }

		.officer-item{ flex:0 0 auto; width:280px; }
		@media (max-width: 520px){
			.officer-item{ width: 88vw; }
		}
		.officer-card{
			position:relative;
			min-height:128px;
			padding:.95rem 1rem .95rem;
			color:#2e2720;
			overflow:hidden;
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 10px 24px rgba(17,24,39,.06);
			border-radius:18px;
			transition: transform 160ms ease, box-shadow 160ms ease;
		}
		.officer-card:hover{ transform: translateY(-1px); box-shadow: 0 14px 34px rgba(17,24,39,.08); }

		.officer-head{ display:flex; align-items:center; justify-content:space-between; gap:.75rem; margin-bottom:.85rem; }
		.officer-tag{
			font-size:.78rem;
			letter-spacing:.18em;
			text-transform:uppercase;
			color:rgba(46,39,32,.72);
			font-weight:500;
		}
		.officer-dot{
			width:10px; height:10px;
			border-radius:999px;
			background:rgba(172,148,84,.35);
			box-shadow: 0 0 0 5px rgba(172,148,84,.10);
			flex:0 0 auto;
		}
		.officer-content{
			position:relative;
			z-index:1;
			display:grid;
			grid-template-columns: 1fr 1fr;
			gap:.95rem 1.25rem;
			padding-top:.1rem;
		}
		.officer-line{ display:flex; flex-direction:column; gap:.15rem; }
		.officer-k{ color:rgba(46,39,32,.72); font-size:.75rem; letter-spacing:.02em; }
		.officer-v{ color:#2e2720; font-weight:500; font-size:1rem; line-height:1.25; }

		.officer-line + .officer-line{
			border-left:1px solid rgba(17,24,39,.06);
			padding-left:1.1rem;
		}

		@keyframes officers-marquee{
			to { transform: translateX(calc(-1px * var(--officer-distance, 0))); }
		}

		/* Activities (Home) — match hero style */
		.home-activities2{
			position:relative;
			background: linear-gradient(180deg, #fffaf0 0%, #fff7e6 55%, #fffaf0 100%);
			overflow:hidden;
		}
		.home-activities2-ornament{
			position:absolute;
			inset:0;
			opacity:.14;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' viewBox='0 0 260 260'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.5' stroke-width='1'%3E%3Cpath d='M130 10c32 0 61 13 82 34s34 50 34 82-13 61-34 82-50 34-82 34-61-13-82-34-34-50-34-82 13-61 34-82 50-34 82-34Z'/%3E%3Cpath d='M130 52c21 0 40 9 53 22s22 32 22 53-9 40-22 53-32 22-53 22-40-9-53-22-22-32-22-53 9-40 22-53 32-22 53-22Z'/%3E%3Cpath d='M130 94c10 0 20 4 27 11s11 17 11 27-4 20-11 27-17 11-27 11-20-4-27-11-11-17-11-27 4-20 11-27 17-11 27-11Z'/%3E%3Cpath d='M130 0v260M0 130h260M40 40l180 180M220 40 40 220'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 320px 320px;
			background-repeat: repeat;
		}
		.ha2-head{
			position:relative;
			z-index:1;
			display:flex;
			align-items:flex-end;
			justify-content:space-between;
			gap:1rem;
			margin-bottom:1.35rem;
		}
		.ha2-kicker{
			font-size:.78rem;
			letter-spacing:.18em;
			text-transform:uppercase;
			color:rgba(46,39,32,.62);
			margin-bottom:.5rem;
			font-weight:400;
		}
		.ha2-title{
			margin:0;
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.05em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.55rem, 2.6vw, 2.1rem);
			line-height:1.25;
		}
		.ha2-ornament{ display:flex; gap:.35rem; margin-top:.8rem; }
		.ha2-ornament span{
			width:5px; height:5px; border-radius:999px;
			background: rgba(172,148,84,.92);
			box-shadow: 0 0 0 6px rgba(172,148,84,.10);
		}
		.ha2-link{
			color: rgba(46,39,32,.78);
			text-decoration:none;
			font-size:.82rem;
			letter-spacing:.12em;
			text-transform:uppercase;
			font-weight:400;
			border-bottom:1px solid rgba(46,39,32,.18);
			padding-bottom:.2rem;
			white-space:nowrap;
		}
		.ha2-link:hover{ color:#2e2720; border-bottom-color: rgba(172,148,84,.45); }

		.ha2-grid{
			position:relative;
			z-index:1;
			display:grid;
			grid-template-columns: repeat(4, 1fr);
			gap:1rem;
		}
		.ha2-card{
			display:flex;
			flex-direction:column;
			text-decoration:none;
			color:inherit;
			background:#fff;
			border:1px solid rgba(17,24,39,.08);
			border-radius:18px;
			overflow:hidden;
			box-shadow: 0 18px 50px rgba(17,24,39,.10);
			transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
		}
		.ha2-card:hover{
			transform: translateY(-3px);
			box-shadow: 0 22px 64px rgba(17,24,39,.14);
			border-color: rgba(172,148,84,.28);
		}
		.ha2-media{
			aspect-ratio: 16 / 11;
			background:#efe7d5;
			overflow:hidden;
		}
		.ha2-media img{
			width:100%;
			height:100%;
			object-fit:cover;
			display:block;
			transition: transform 420ms ease;
			transform: scale(1.02);
		}
		.ha2-card:hover .ha2-media img{ transform: scale(1.06); }
		.ha2-body{ padding:1.05rem 1.05rem .95rem; display:flex; flex-direction:column; min-height: 140px; }
		.ha2-name{
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.04em;
			text-transform:uppercase;
			color:#2e2720;
			font-size:1.0rem;
			line-height:1.3;
			margin-bottom:.55rem;
		}
		.ha2-desc{
			color:rgba(46,39,32,.74);
			font-size:.75rem;
			line-height:1.75;
			display:-webkit-box;
			-webkit-line-clamp:3;
			-webkit-box-orient:vertical;
			overflow:hidden;
			margin-bottom:.9rem;
		}
		.ha2-cta{
			margin-top:auto;
			display:flex;
			align-items:center;
			justify-content:space-between;
			color: rgba(172,148,84,.95);
			font-size:.78rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			font-weight:400;
		}
		.ha2-arrow{
			width:34px;
			height:34px;
			display:inline-flex;
			align-items:center;
			justify-content:center;
			border-radius:999px;
			background: rgba(172,148,84,.12);
			border:1px solid rgba(172,148,84,.18);
			transition: transform 180ms ease, background 180ms ease;
			font-size:1rem;
		}
		.ha2-card:hover .ha2-arrow{ transform: translateX(2px); background: rgba(172,148,84,.18); }

		@media (max-width: 1000px){
			.ha2-grid{ grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 700px){
			.ha2-head{ align-items:flex-start; flex-direction:column; }
			.ha2-grid{ grid-template-columns: 1fr; }
		}

		/* Support us (Home) */
		.support2{
			position:relative;
			padding: 6rem 0;
			background:#fff;
			overflow:hidden;
			border-top:1px solid rgba(17,24,39,.06);
		}
		.support2-ornament{
			position:absolute;
			inset:0;
			opacity:.06;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' viewBox='0 0 260 260'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.35' stroke-width='1'%3E%3Cpath d='M130 10c32 0 61 13 82 34s34 50 34 82-13 61-34 82-50 34-82 34-61-13-82-34-34-50-34-82 13-61 34-82 50-34 82-34Z'/%3E%3Cpath d='M130 52c21 0 40 9 53 22s22 32 22 53-9 40-22 53-32 22-53 22-40-9-53-22-22-32-22-53 9-40 22-53 32-22 53-22Z'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 360px 360px;
			background-repeat: repeat;
		}
		.support2-grid{
			position:relative;
			z-index:1;
			display:grid;
			grid-template-columns: minmax(0, .78fr) minmax(0, 1.22fr);
			gap:2.75rem;
			align-items:stretch;
		}
		.support2-image{
			height:100%;
			min-height: 320px;
			border-radius:16px;
			background-size: cover;
			background-position:center;
			box-shadow: 0 18px 50px rgba(17,24,39,.12);
			border:1px solid rgba(17,24,39,.10);
		}
		.support2-kicker{
			font-size:.72rem;
			letter-spacing:.22em;
			text-transform:uppercase;
			color:rgba(46,39,32,.62);
			margin-bottom:.55rem;
		}
		.support2-title{
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.04em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.45rem, 2.5vw, 2.05rem);
			line-height:1.25;
			margin-bottom:.25rem;
		}
		.support2-ornament2{ display:flex; gap:.35rem; margin:.75rem 0 1.0rem; }
		.support2-ornament2 span{
			width:5px; height:5px; border-radius:999px;
			background: rgba(172,148,84,.92);
			box-shadow: 0 0 0 6px rgba(172,148,84,.10);
		}
		/* Tiga kartu satu baris di desktop; kartu ke-4+ turun baris berikutnya */
		.support2-cards{
			display:grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap:.65rem;
			align-items:stretch;
		}
		.support2-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.08);
			border-radius:12px;
			overflow:hidden;
			box-shadow: 0 8px 22px rgba(17,24,39,.06);
		}
		.support2-card-media{
			position:relative;
			width:100%;
			aspect-ratio: 16 / 10;
			overflow:hidden;
			background:#efe7d5;
		}
		.support2-card-media img{
			position:absolute;
			inset:0;
			width:100%;
			height:100%;
			object-fit:cover;
			object-position:center;
			display:block;
			transform: scale(1.02);
			transition: transform 420ms ease;
		}
		.support2-card:hover .support2-card-media img{ transform: scale(1.06); }
		.support2-card-body{ padding:.5rem .6rem .5rem; }
		.support2-card-title{
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.03em;
			text-transform:uppercase;
			color:#2e2720;
			font-size:.68rem;
			line-height:1.25;
			margin-bottom:.28rem;
		}
		.support2-card-desc{
			color:rgba(46,39,32,.72);
			font-size:.66rem;
			line-height:1.45;
			margin-bottom:.45rem;
			display:-webkit-box;
			-webkit-line-clamp:2;
			-webkit-box-orient:vertical;
			overflow:hidden;
		}
		.support2-btn{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			width:100%;
			padding:.36rem .5rem;
			border-radius:6px;
			background: var(--primary);
			color:#fff;
			text-decoration:none;
			font-weight:400;
			font-size:.65rem;
			box-shadow: 0 8px 18px rgba(172,148,84,.18);
		}
		.support2-btn:hover{ background: var(--primary-dark); color:#fff; }

		/* Upcoming Event (Home) — list style */
		.upcoming2{
			position:relative;
			background: linear-gradient(180deg, #fffaf0 0%, #fff7e6 55%, #fffaf0 100%);
			overflow:hidden;
		}
		.upcoming2-ornament{
			position:absolute;
			inset:0;
			opacity:.12;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' viewBox='0 0 260 260'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.45' stroke-width='1'%3E%3Cpath d='M130 10c32 0 61 13 82 34s34 50 34 82-13 61-34 82-50 34-82 34-61-13-82-34-34-50-34-82 13-61 34-82 50-34 82-34Z'/%3E%3Cpath d='M130 0v260M0 130h260M40 40l180 180M220 40 40 220'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 340px 340px;
			background-repeat: repeat;
		}
		.upcoming2-grid{
			position:relative;
			z-index:1;
			display:grid;
			grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
			gap:2.25rem;
			align-items:center;
		}
		.upcoming2-kicker{
			font-size:.78rem;
			letter-spacing:.18em;
			text-transform:uppercase;
			color:rgba(46,39,32,.62);
			margin-bottom:.6rem;
		}
		.upcoming2-title{
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.04em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.75rem, 3vw, 2.4rem);
			line-height:1.2;
		}
		.upcoming2-ornament2{ display:flex; gap:.35rem; margin:.9rem 0 1.25rem; }
		.upcoming2-ornament2 span{
			width:5px; height:5px; border-radius:999px;
			background: rgba(172,148,84,.92);
			box-shadow: 0 0 0 6px rgba(172,148,84,.10);
		}
		.upcoming2-list{ display:flex; flex-direction:column; gap:1.05rem; }
		.upcoming2-item{
			display:grid;
			grid-template-columns: 70px 1fr;
			gap:1.1rem;
			align-items:flex-start;
		}
		.upcoming2-date{
			background: var(--primary);
			color:#fff;
			border-radius:6px;
			width:70px;
			padding:.75rem .55rem;
			text-align:center;
			box-shadow: 0 14px 34px rgba(172,148,84,.22);
		}
		.upcoming2-day{ font-size:1.35rem; line-height:1; font-weight:500; font-variant-numeric: tabular-nums; }
		.upcoming2-mon{ font-size:.72rem; letter-spacing:.14em; text-transform:uppercase; margin-top:.35rem; opacity:.95; }
		.upcoming2-name{ font-weight:500; color:#2e2720; font-size:1.02rem; line-height:1.35; margin-bottom:.25rem; }
		.upcoming2-meta{ color:rgba(46,39,32,.82); font-size:.9rem; line-height:1.55; margin-bottom:.25rem; font-weight:500; }
		.upcoming2-detail{
			color: rgba(172,148,84,.95);
			text-decoration:none;
			font-size:.78rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			font-weight:400;
			border-bottom:1px solid rgba(172,148,84,.35);
			padding-bottom:.15rem;
			display:inline-block;
		}
		.upcoming2-detail:hover{ color: var(--primary-dark); border-bottom-color: rgba(172,148,84,.55); }
		.upcoming2-image{
			aspect-ratio: 1 / 1;
			border-radius:22px;
			background-size: cover;
			background-position:center;
			border:1px solid rgba(17,24,39,.10);
			box-shadow: 0 22px 64px rgba(17,24,39,.14);
		}
		.ha2-type{
			font-size:.68rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			color: rgba(172,148,84,.95);
			margin-bottom:.35rem;
			font-weight:500;
		}
		.upcoming2-summary{
			margin-top:.45rem;
			color:rgba(46,39,32,.72);
			font-size:.84rem;
			line-height:1.55;
		}
		@media (max-width: 900px){
			.support2-cards{ grid-template-columns: repeat(2, minmax(0, 1fr)); }
		}
		@media (max-width: 520px){
			.support2-cards{ grid-template-columns: 1fr; }
		}
		@media (max-width: 1000px){
			.support2-grid{ grid-template-columns: 1fr; }
			.upcoming2-grid{ grid-template-columns: 1fr; }
			.upcoming2-image{ aspect-ratio: 16 / 10; }
		}

		/* Monthly report — modern & clean */
		.report-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
			padding:1.35rem 1.35rem 1.2rem;
			border-radius:20px;
		}
		.report-card--soft{ background:#fff; border-color: rgba(172,148,84,.18); }
		.report-head{ display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1.05rem; }
		.report-kicker{ font-size:.78rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.3rem; }
		.report-title{ font-weight:500; color:#2e2720; font-size:1.12rem; line-height:1.3; font-family: 'Playfair Display', Georgia, serif; }
		.report-chip{ font-size:.7rem; font-weight:500; letter-spacing:.1em; text-transform:uppercase; color:var(--primary); background:rgba(172,148,84,.12); padding:.38rem .65rem; border-radius:999px; white-space:nowrap; border:1px solid rgba(172,148,84,.2); }
		.report-kpi{ font-size:1.65rem; font-weight:500; color:#2e2720; margin:.2rem 0 .35rem; letter-spacing:-.02em; font-variant-numeric: tabular-nums; }
		.report-muted{ color:rgba(46,39,32,.72); font-size:.86rem; line-height:1.65; margin-bottom:1rem; }
		.report-progress{ height:8px; background:rgba(17,24,39,.07); border-radius:999px; overflow:hidden; position:relative; }
		.report-progress > span{
			display:block; height:100%; background:var(--primary); border-radius:999px;
			min-width:0;
			transition: width 400ms ease;
		}
		.report-progress > span.report-progress-fill--pulse{ min-width:6px; }
		.report-foot{ display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-top:1.05rem; padding-top:1rem; border-top:1px solid rgba(17,24,39,.06); }
		.report-percent{ font-weight:500; color:#2e2720; font-size:.95rem; font-variant-numeric: tabular-nums; }
		.report-link{ text-decoration:none; color:var(--primary); font-weight:500; font-size:.88rem; letter-spacing:.02em; }
		.report-link:hover{ color: var(--primary-dark); }
		.report-list{ display:flex; flex-direction:column; gap:.55rem; margin:.15rem 0 .35rem; }
		.report-item{ display:flex; align-items:flex-start; gap:.65rem; color:rgba(46,39,32,.8); font-size:.88rem; line-height:1.55; }
		.report-dot{ width:7px; height:7px; border-radius:999px; background:var(--primary); margin-top:.45rem; flex:0 0 auto; opacity:.75; }
		.report-muted2{ color:rgba(46,39,32,.68); font-size:.84rem; line-height:1.55; max-width: 18rem; }

		/* Video & Map (clean panels) */
		.home-media{ background:#fff; }
		.home-media-grid{ display:grid; grid-template-columns:1fr 1fr; gap:1.35rem; align-items:stretch; }
		.media-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			border-radius:20px;
			padding:1.15rem 1.15rem 1rem;
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
		}
		.media-card-title{
			font-size:.78rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			color:rgba(46,39,32,.58);
			font-weight:500;
			margin:0 0 .85rem;
		}
		.media-frame{ position:relative; padding-top:56.25%; border-radius:14px; overflow:hidden; background:#0f172a; border:1px solid rgba(17,24,39,.08); }
		.media-frame > iframe,
		.media-frame > embed,
		.media-frame > object,
		.media-frame > video{
			position:absolute; top:0; left:0; width:100%; height:100%; border:0;
		}
		.media-frame.is-lazy-pending{
			background: linear-gradient(135deg, #1a2230 0%, #0f172a 100%);
		}
		.media-frame.is-lazy-pending::after{
			content:"Memuat…";
			position:absolute;
			inset:0;
			display:flex;
			align-items:center;
			justify-content:center;
			color:rgba(255,255,255,.72);
			font-size:.82rem;
			letter-spacing:.08em;
			text-transform:uppercase;
		}

		/* Donasi: progres pembangunan + ajakan — dua kolom */
		.home-donate{ background:#fff; border-top:1px solid rgba(17,24,39,.06); border-bottom:1px solid rgba(17,24,39,.06); }
		.home-donate-row{
			display:grid;
			grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
			gap:1.35rem;
			align-items:stretch;
			max-width: 1100px;
			margin:0 auto;
		}
		.home-donate-row .report-card{ height:100%; margin:0; }
		.donate-panel{
			height:100%;
			border-radius:22px;
			padding:1.75rem 1.75rem 1.65rem;
			background: radial-gradient(120% 80% at 0% 0%, rgba(172,148,84,.10) 0%, rgba(255,255,255,0) 55%), #fafafa;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 14px 40px rgba(17,24,39,.07);
			box-sizing:border-box;
		}
		.donate-kicker{ font-size:.78rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.45rem; }
		.donate-title{ margin:0 0 .75rem; font-size:clamp(1.2rem, 2vw, 1.45rem); line-height:1.25; color:#2e2720; font-weight:500; font-family:'Playfair Display', Georgia, serif; }
		.donate-text{ margin:0 0 1.15rem; color:rgba(46,39,32,.76); font-size:.9rem; line-height:1.7; max-width: none; }
		.donate-actions{ display:flex; flex-wrap:wrap; gap:.65rem; align-items:center; }
		.donate-actions .btn{ border-radius:999px; padding:.6rem 1.25rem; font-weight:500; letter-spacing:.02em; }
		.donate-actions .btn-outline{ border-width:1.5px; border-radius:90px;}
		.report-target{ font-size:.8rem; color:rgba(46,39,32,.62); margin-top:.35rem; }
		/* legacy events-grid removed */
		@media (max-width: 900px){
			.home-media-grid{ grid-template-columns: 1fr; }
			.home-donate-row{ grid-template-columns: 1fr; }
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

				// speed: ~45px/s (lebih smooth)
				const duration = Math.max(16, Math.round(w / 45));
				track.style.setProperty('--officer-duration', duration + 's');
			}
			window.officersCompute = compute;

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

	<!-- Support us -->
	<section class="section support2">
		<div class="support2-ornament" aria-hidden="true"></div>
		<div class="container support2-grid">
			<div class="support2-left reveal-on-scroll">
				<div class="support2-image" style="background-image:url('{{ $supportImageUrl ?? asset('img/about1.jpg') }}')"></div>
			</div>
			<div class="support2-right reveal-on-scroll" style="transition-delay:90ms">
				<div class="support2-kicker">{{ $supportKicker ?? 'Need Help For' }}</div>
				<div class="support2-title">{{ $supportHeading ?? 'Support us, we need your help.' }}</div>
				<div class="support2-ornament2" aria-hidden="true">
					<span></span><span></span><span></span><span></span><span></span>
				</div>

				<div class="support2-cards">
					@foreach(($supportCards ?? []) as $card)
						<div class="support2-card">
							<div class="support2-card-media">
								<img src="{{ $card['image'] ?? asset('img/kegiatan2.jpg') }}" alt="{{ $card['title'] ?? 'Donasi' }}" loading="lazy" decoding="async">
							</div>
							<div class="support2-card-body">
								<div class="support2-card-title">{{ $card['title'] ?? 'Donate' }}</div>
								<div class="support2-card-desc">{{ $card['desc'] ?? '' }}</div>
								<a class="support2-btn" href="{{ ($card['ctaLink'] ?? null) ?: route('donation') }}">{{ $card['ctaLabel'] ?? 'Donate Now' }}</a>
							</div>
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</section>

	<!-- Nearest Events -->
	<section class="section upcoming2">
		<div class="upcoming2-ornament" aria-hidden="true"></div>
		<div class="container upcoming2-grid">
			<div class="upcoming2-left reveal-on-scroll">
				<div class="upcoming2-kicker">{{ $eventsKicker ?? 'Our Events' }}</div>
				<div class="upcoming2-title">{{ $eventsHeading ?? 'Upcoming Event' }}</div>
				<div class="upcoming2-ornament2" aria-hidden="true">
					<span></span><span></span><span></span><span></span><span></span>
				</div>

				<div class="upcoming2-list">
					@foreach(($upcomingEvents ?? []) as $event)
						<div class="upcoming2-item">
							<div class="upcoming2-date">
								<div class="upcoming2-day">{{ $event['day'] ?? '' }}</div>
								<div class="upcoming2-mon">{{ $event['month'] ?? '' }}</div>
							</div>
							<div class="upcoming2-body">
								<div class="upcoming2-name">{{ $event['title'] ?? 'Event' }}</div>
								<div class="upcoming2-meta">{{ $event['date'] ?? '' }}</div>
								@if(!empty($event['summary']))
									<div class="upcoming2-summary">{{ $event['summary'] }}</div>
								@endif
							</div>
						</div>
					@endforeach
				</div>
			</div>
			<div class="upcoming2-right reveal-on-scroll" style="transition-delay:90ms">
				<div class="upcoming2-image" style="background-image:url('{{ $eventsImageUrl ?? asset('img/hero1.jpg') }}')"></div>
			</div>
		</div>
	</section>

	<!-- Progres pembangunan + ajakan donasi (satu baris: kiri–kanan) -->
	<section class="section home-donate">
		<div class="container">
			<div class="home-donate-row">
				<div class="report-card reveal-on-scroll">
					<div class="report-head">
						<div>
							<div class="report-kicker">{{ $constructionKicker ?? 'Donasi pembangunan' }}</div>
							<div class="report-title">{{ $constructionHeading ?? 'Progres Donasi Pembangunan' }}</div>
						</div>
					</div>
					<div class="report-kpi">{{ $monthlyConstructionAmount ?? 'Rp 0' }}</div>
					<div class="report-muted">{{ $constructionTotalCaption ?? 'Total donasi pembangunan yang telah terkumpul.' }}</div>
					<div class="report-target">Target: <strong>{{ $constructionGoalAmountFormatted ?? '—' }}</strong></div>
					<div class="report-progress" title="Progres {{ $monthlyConstructionPercentLabel ?? '0' }}% dari target">
						@php($barW = min(100, (float) ($monthlyConstructionBarPercent ?? 0)))
						<span
							class="@if(($monthlyConstructionPercent ?? 0) > 0 && ($monthlyConstructionPercent ?? 0) < 0.1) report-progress-fill--pulse @endif"
							style="width: {{ $barW }}%"
						></span>
					</div>
					<div class="report-foot">
						<span class="report-percent">{{ $monthlyConstructionPercentLabel ?? '0' }}%</span>
						<a href="{{ $constructionCtaUrl ?? route('donation') }}" class="report-link">{{ $constructionCtaLabel ?? 'Donasi' }} →</a>
					</div>
				</div>
				<div class="donate-panel reveal-on-scroll" style="transition-delay:70ms">
					<div class="donate-kicker">{{ $donationPitchKicker ?? 'Donasi' }}</div>
					<h2 class="donate-title">{{ $donationMotivationTitle ?? 'Sedekah Jariyah untuk Pembangunan Masjid' }}</h2>
					<p class="donate-text">{{ $donationMotivationText ?? 'Dukungan Anda akan menjadi amal yang terus mengalir pahalanya. Mari bantu selesaikan pembangunan.' }}</p>
					<div class="donate-actions">
						<a class="btn" href="{{ $donateCtaPrimaryUrl ?? route('donation') }}">{{ $donateCtaPrimaryLabel ?? 'Donasi sekarang' }}</a>
						<a class="btn btn-outline" href="{{ $donateCtaSecondaryUrl ?? route('contact') }}">{{ $donateCtaSecondaryLabel ?? 'Tanya admin' }}</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Video & Map -->
	<section class="section home-media">
		<div class="container">
			<div class="home-media-grid">
				<div class="media-card">
					<h3 class="media-card-title">{{ $videoSectionTitle ?? 'Video' }}</h3>
					@if(!empty($videoEmbedHtml))
						<div class="media-frame">{!! $videoEmbedHtml !!}</div>
					@elseif(!empty($videoFileUrl))
						<div class="media-frame">
							<video src="{{ $videoFileUrl }}" controls playsinline preload="metadata" title="Video masjid"></video>
						</div>
					@else
						<div class="media-frame is-lazy-pending" data-lazy-embed="{{ $videoUrl ?? 'https://www.youtube.com/embed/dQw4w9WgXcQ' }}" data-embed-title="Video masjid"></div>
					@endif
				</div>
				<div class="media-card">
					<h3 class="media-card-title">{{ $mapSectionTitle ?? 'Lokasi masjid' }}</h3>
					<div class="media-frame is-lazy-pending" style="background:#e8eef5;" data-lazy-embed="{{ $mapUrl ?? 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed' }}" data-embed-title="Peta lokasi masjid"></div>
				</div>
			</div>
		</div>
	</section>

	<script>
		(function(){
			const section = document.getElementById('section-prayer');
			if (!section) return;

			const endpoint = section.dataset.prayerEndpoint || '';
			let payload = @json($prayerTimes ?? null);

			const skipKeys = { sunrise: true, terbit: true };

			function prayerKey(it){
				return String((it && it.key) || '').toLowerCase();
			}

			function cellMap(cells){
				const map = {};
				cells.forEach(function(c){
					const k = (c.dataset.prayerKey || '').toLowerCase();
					if (k) map[k] = c;
				});
				return map;
			}

			function renderRows(items){
				const wrap = document.getElementById('prayer-rows');
				if (!wrap) return;
				wrap.innerHTML = '';
				items.forEach(function(it){
					if (skipKeys[prayerKey(it)]) return;
					const cell = document.createElement('div');
					cell.className = 'prayer-strip-item';
					cell.dataset.prayerKey = prayerKey(it);
					cell.dataset.prayerIso = it.iso;
					cell.dataset.prayerLabel = it.label;
					cell.innerHTML = '<div class="prayer-strip-label"></div><div class="prayer-strip-time"></div><div class="prayer-strip-badge">Berikutnya</div>';
					cell.querySelector('.prayer-strip-label').textContent = it.label;
					cell.querySelector('.prayer-strip-time').textContent = it.time;
					wrap.appendChild(cell);
				});
			}

			function applyPayload(p){
				if (!p || !p.items || !p.items.length) return false;
				payload = p;
				const card = document.getElementById('prayer-strip-card');
				const fb = document.getElementById('prayer-fallback-msg');
				if (card) card.hidden = false;
				if (fb) fb.hidden = true;
				renderRows(p.items);
				tick();
				return true;
			}

			function tryFetch(){
				if (!endpoint) return Promise.resolve();
				var go = function(){
					return fetch(endpoint, { headers: { 'Accept': 'application/json' } })
						.then(function(r){ return r.ok ? r.json() : null; })
						.then(function(j){
							if (j && j.ok && j.data) applyPayload(j.data);
						});
				};
				return go()
					.catch(function(){ /* offline */ })
					.then(function(){
						if (payload && payload.items && payload.items.length) return;
						return new Promise(function(res){ setTimeout(res, 2500); }).then(go).catch(function(){});
					});
			}

			if (!payload) tryFetch();

			function tick(){
				if (!payload || !payload.items || !payload.items.length) return;

				const now = Date.now();
				const items = payload.items
					.filter(function(it){ return !skipKeys[prayerKey(it)]; })
					.map(function(it){
						return { key: prayerKey(it), label: it.label, time: it.time, iso: it.iso, t: new Date(it.iso).getTime() };
					})
					.filter(function(it){ return it.key && !isNaN(it.t); });

				const cells = document.querySelectorAll('#prayer-rows .prayer-strip-item');
				const byKey = cellMap(cells);

				items.forEach(function(it){
					const passed = it.t <= now;
					const cell = byKey[it.key];
					if (cell) {
						cell.classList.toggle('is-passed', passed);
						cell.classList.remove('is-next');
						cell.removeAttribute('aria-current');
					}
				});

				let next = items.find(function(it){ return it.t > now; });
				let rollsToTomorrow = false;
				if (!next && items.length) {
					next = items[0];
					rollsToTomorrow = true;
				}

				if (next) {
					const cell = byKey[next.key];
					if (cell) {
						cell.classList.add('is-next');
						if (rollsToTomorrow) {
							cell.classList.remove('is-passed');
						}
						cell.setAttribute('aria-current', 'true');
					}
				}
			}

			setInterval(tick, 1000);
			tick();

			document.addEventListener('visibilitychange', function(){
				if (document.visibilityState === 'visible') tryFetch();
			});
			setInterval(tryFetch, 30 * 60 * 1000);
		})();
	</script>

	<script>
		(function(){
			function mountEmbed(el){
				var src = el.getAttribute('data-lazy-embed');
				if (!src || el.dataset.embedLoaded === '1') return;
				el.dataset.embedLoaded = '1';
				el.classList.remove('is-lazy-pending');
				var iframe = document.createElement('iframe');
				iframe.src = src;
				iframe.title = el.getAttribute('data-embed-title') || '';
				iframe.loading = 'lazy';
				iframe.setAttribute('allowfullscreen', '');
				el.appendChild(iframe);
			}

			var nodes = document.querySelectorAll('[data-lazy-embed]');
			if (!nodes.length) return;

			if (!('IntersectionObserver' in window)) {
				nodes.forEach(mountEmbed);
				return;
			}

			var observer = new IntersectionObserver(function(entries){
				entries.forEach(function(entry){
					if (!entry.isIntersecting) return;
					mountEmbed(entry.target);
					observer.unobserve(entry.target);
				});
			}, { rootMargin: '240px 0px' });

			nodes.forEach(function(el){ observer.observe(el); });
		})();
	</script>
@endsection

