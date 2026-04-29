@php($title = 'Profile')
@extends('layouts.app')

@section('content')
	<section class="profile-hero" style="--hero-image:url('{{ $heroImage ?? asset('img/hero1.jpg') }}')">
		<div class="profile-hero-overlay"></div>
		<div class="container profile-hero-inner">
			<div class="profile-hero-kicker reveal in">Profile</div>
			<h1 class="profile-hero-title reveal in" style="transition-delay:80ms">{{ $mosqueName ?? 'Profil Masjid' }}</h1>
			<p class="profile-hero-sub reveal in" style="transition-delay:140ms">{{ $addressShort ?? 'Alamat' }}</p>
			<div class="profile-hero-actions">
				<a href="#sejarah" class="btn">Sejarah</a>
				<a href="#visi-misi" class="btn btn-outline" style="background:transparent; border-color:#fff; color:#fff">Visi & Misi</a>
				<a href="#struktur" class="btn btn-outline" style="background:transparent; border-color:#fff; color:#fff">Struktur</a>
			</div>
		</div>
	</section>

	<section id="sejarah" class="section" style="background:var(--bg-soft)">
		<div class="container">
			<div class="profile-head">
				<div>
					<div class="profile-kicker">Story</div>
					<h2 class="title text-3xl m-0">Sejarah Masjid</h2>
				</div>
			</div>

			<div class="profile-grid">
				<div class="profile-card reveal">
					<div class="profile-card-title">Ringkasan</div>
					<div class="text-sm text-muted" style="line-height:1.9">{!! nl2br(e($history ?? 'Teks panjang sejarah masjid...')) !!}</div>
				</div>
				<div class="profile-card profile-card--soft reveal" style="transition-delay:90ms">
					<div class="profile-card-title">Perjalanan</div>
					<div class="timeline">
						@foreach(($historyTimeline ?? []) as $t)
							<div class="timeline-item">
								<div class="timeline-year">{{ $t['year'] ?? '' }}</div>
								<div class="timeline-body">
									<div class="timeline-title">{{ $t['title'] ?? '' }}</div>
									<div class="timeline-desc">{{ $t['desc'] ?? '' }}</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="visi-misi" class="section">
		<div class="container">
			<div class="profile-head">
				<div>
					<div class="profile-kicker">Direction</div>
					<h2 class="title text-3xl m-0">Visi & Misi</h2>
				</div>
			</div>

			<div class="vm-grid">
				<div class="vm-vision reveal">
					<div class="vm-label">Visi</div>
					<div class="vm-title">{{ $vision ?? 'Menjadi pusat ibadah dan kemaslahatan umat.' }}</div>
					<div class="vm-note">Menjadi fondasi arah program dan layanan untuk jamaah.</div>
				</div>
				<div class="vm-missions reveal" style="transition-delay:90ms">
					<div class="vm-label">Misi</div>
					<div class="vm-list">
						@foreach(($missions ?? []) as $m)
							<div class="vm-item">
								<span class="vm-dot" aria-hidden="true"></span>
								<span>{{ $m }}</span>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="struktur" class="section" style="background:#fff7e6">
		<div class="container">
			<div class="profile-head profile-head--row">
				<div>
					<div class="profile-kicker">Team</div>
					<h2 class="title text-3xl m-0">Struktur Organisasi</h2>
				</div>
				<div class="profile-subnote">Susunan pengurus untuk memastikan layanan masjid berjalan tertib dan amanah.</div>
			</div>

			@php($groups = collect($structure ?? [])->groupBy(fn($p) => $p['group'] ?? 'Lainnya'))
			<div class="org-wrap">
				@foreach($groups as $g => $items)
					<div class="org-group reveal">
						<div class="org-title">{{ $g }}</div>
						<div class="org-grid">
							@foreach($items as $person)
								<div class="org-card">
									<div class="org-role">{{ $person['role'] ?? 'Peran' }}</div>
									<div class="org-name">{{ $person['name'] ?? '-' }}</div>
								</div>
							@endforeach
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</section>

	<style>
		/* Reveal animation */
		.reveal{
			opacity:0;
			transform: translateY(14px);
			transition: opacity 520ms ease, transform 520ms cubic-bezier(.2,.8,.2,1);
			will-change: opacity, transform;
		}
		.reveal.in{ opacity:1; transform: translateY(0); }
		@media (prefers-reduced-motion: reduce){
			.reveal{ opacity:1; transform:none; transition:none; }
		}

		.profile-hero{
			position:relative;
			min-height: 68vh;
			display:flex;
			align-items:flex-end;
			padding: 4.5rem 0 3.25rem;
			color:#fff;
			background-image: var(--hero-image);
			background-size: cover;
			background-position: center;
			background-attachment: fixed; /* fixed background parallax feel (desktop) */
		}
		.profile-hero-overlay{
			position:absolute;
			inset:0;
			background: linear-gradient(180deg, rgba(0,0,0,.25), rgba(0,0,0,.72));
		}
		.profile-hero-inner{ position:relative; z-index:1; padding-bottom: .25rem; }
		.profile-hero-kicker{ font-size:.82rem; letter-spacing:.18em; text-transform:uppercase; opacity:.9; margin-bottom:.35rem; }
		.profile-hero-title{ margin:0 0 .35rem; font-size: clamp(2rem, 4vw, 3rem); line-height:1.1; }
		.profile-hero-sub{ margin:0 0 1.2rem; color:rgba(255,255,255,.86); max-width: 58ch; }
		.profile-hero-actions{ display:flex; gap:.75rem; flex-wrap:wrap; }
		.profile-hero-actions .btn{ border-radius:999px; }
		.profile-hero-actions .btn{ transition: transform 160ms ease, background 160ms ease, border-color 160ms ease; }
		.profile-hero-actions .btn:hover{ transform: translateY(-1px); }

		.profile-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.profile-head--row{ align-items:flex-start; }
		.profile-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.35rem; }
		.profile-subnote{ color:rgba(46,39,32,.78); max-width: 62ch; line-height:1.7; }

		.profile-grid{ display:grid; grid-template-columns: 1.25fr .95fr; gap:1.25rem; align-items:start; }
		.profile-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.25rem 1.25rem 1.15rem;
			border-radius:16px;
			transition: transform 180ms ease, box-shadow 180ms ease;
		}
		.profile-card:hover{ transform: translateY(-2px); box-shadow: 0 18px 46px rgba(0,0,0,.10); }
		.profile-card--soft{ background:linear-gradient(180deg, #ffffff 0%, #fffaf0 100%); }
		.profile-card-title{ font-weight:900; color:#2e2720; margin-bottom:.75rem; }

		.timeline{ display:flex; flex-direction:column; gap:.9rem; }
		.timeline-item{ display:grid; grid-template-columns: 86px 1fr; gap:.9rem; align-items:start; }
		.timeline-year{ font-weight:900; color:var(--primary); background:rgba(172,148,84,.14); border-radius:999px; padding:.35rem .6rem; text-align:center; font-size:.85rem; }
		.timeline-title{ font-weight:900; color:#2e2720; margin-bottom:.2rem; }
		.timeline-desc{ color:rgba(46,39,32,.76); font-size:.88rem; line-height:1.6; }

		.vm-grid{ display:grid; grid-template-columns: 1fr 1fr; gap:1.25rem; }
		.vm-vision{
			background: linear-gradient(135deg, rgba(172,148,84,.14) 0%, rgba(172,148,84,.06) 60%, rgba(255,255,255,1) 100%);
			border:1px solid rgba(172,148,84,.20);
			box-shadow: 0 14px 34px rgba(0,0,0,.06);
			padding:1.25rem 1.25rem 1.15rem;
			border-radius:16px;
			transition: transform 180ms ease, box-shadow 180ms ease;
		}
		.vm-vision:hover{ transform: translateY(-2px); box-shadow: 0 18px 46px rgba(0,0,0,.08); }
		.vm-missions{
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.25rem 1.25rem 1.15rem;
			border-radius:16px;
			transition: transform 180ms ease, box-shadow 180ms ease;
		}
		.vm-missions:hover{ transform: translateY(-2px); box-shadow: 0 18px 46px rgba(0,0,0,.10); }
		.vm-label{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.6rem; }
		.vm-title{ font-size:1.35rem; font-weight:900; color:#2e2720; line-height:1.35; }
		.vm-note{ margin-top:.6rem; color:rgba(46,39,32,.74); font-size:.9rem; line-height:1.7; }
		.vm-list{ display:flex; flex-direction:column; gap:.6rem; }
		.vm-item{ display:flex; align-items:flex-start; gap:.65rem; color:rgba(46,39,32,.82); font-size:.95rem; line-height:1.6; }
		.vm-dot{ width:10px; height:10px; border-radius:999px; background:rgba(172,148,84,.35); box-shadow: 0 0 0 4px rgba(172,148,84,.12); margin-top:.4rem; flex:0 0 auto; }

		.org-wrap{ display:flex; flex-direction:column; gap:1.25rem; }
		.org-group{
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.25rem 1.25rem 1.15rem;
			border-radius:16px;
		}
		.org-title{ font-weight:900; color:#2e2720; margin-bottom:.85rem; }
		.org-grid{ display:grid; grid-template-columns: repeat(4, 1fr); gap:.9rem; }
		.org-card{
			background:rgba(255,255,255,.85);
			border:1px solid rgba(172,148,84,.18);
			padding:.9rem .9rem .85rem;
			border-radius:14px;
			transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
		}
		.org-card:hover{ transform: translateY(-2px); box-shadow: 0 10px 26px rgba(0,0,0,.10); background:#fff; }
		.org-role{ font-size:.78rem; letter-spacing:.12em; text-transform:uppercase; color:rgba(46,39,32,.70); margin-bottom:.35rem; }
		.org-name{ font-weight:900; color:#2e2720; }

		@media (max-width: 1000px){
			.profile-grid{ grid-template-columns: 1fr; }
			.vm-grid{ grid-template-columns: 1fr; }
			.org-grid{ grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 560px){
			.timeline-item{ grid-template-columns: 72px 1fr; }
			.org-grid{ grid-template-columns: 1fr; }
		}
		@media (max-width: 900px){
			/* Mobile browsers often ignore/lag on background-attachment: fixed */
			.profile-hero{ background-attachment: scroll; }
		}
	</style>

	<script>
		// Parallax effect for hero uses CSS background-attachment: fixed (desktop).
	</script>

	<script>
		(function(){
			const els = Array.from(document.querySelectorAll('.reveal'));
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
		})();
	</script>
@endsection

