@php($title = 'Profile')
@extends('layouts.app')

@section('content')
	@include('partials.page-hero', [
		'pageTitle' => ($mosqueName ?? 'Profile'),
		'crumbCurrent' => 'Profile',
	])

	<section id="sejarah" class="section" style="background:var(--bg-soft)">
		<div class="container">
			<div class="profile-jump">
				<a class="profile-pill" href="#sejarah">Sejarah</a>
				<a class="profile-pill" href="#visi-misi">Visi & Misi</a>
				<a class="profile-pill" href="#struktur">Struktur</a>
			</div>

			<div class="profile-head">
				<div>
					<div class="profile-kicker">{{ $historyStoryKicker ?? 'Story' }}</div>
					<h2 class="profile-title">{{ $historySectionTitle ?? 'Sejarah Masjid' }}</h2>
					<div class="profile-ornament" aria-hidden="true">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
				</div>
			</div>

			<div class="history-stack">
				<article class="history-block history-block--summary reveal">
					<div class="history-block-label">{{ $historySummaryCardTitle ?? 'Ringkasan' }}</div>
					<div class="history-summary-text">{!! nl2br(e($history ?? 'Teks panjang sejarah masjid...')) !!}</div>
				</article>

				<article class="history-block history-block--timeline reveal" style="transition-delay:90ms">
					<div class="history-block-label">{{ $historyTimelineCardTitle ?? 'Perjalanan' }}</div>
					<div class="history-timeline">
						@foreach(($historyTimeline ?? []) as $t)
							<div class="history-timeline-item">
								<div class="history-timeline-year">{{ $t['year'] ?? '' }}</div>
								<div class="history-timeline-body">
									<div class="history-timeline-title">{{ $t['title'] ?? '' }}</div>
									<div class="history-timeline-desc">{{ $t['desc'] ?? '' }}</div>
								</div>
							</div>
						@endforeach
					</div>
				</article>
			</div>
		</div>
	</section>

	<section id="visi-misi" class="section">
		<div class="container">
			<div class="profile-head">
				<div>
					<div class="profile-kicker">{{ $visionSectionKicker ?? 'Direction' }}</div>
					<h2 class="profile-title">{{ $visionSectionTitle ?? 'Visi & Misi' }}</h2>
					<div class="profile-ornament" aria-hidden="true">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
				</div>
			</div>

			<div class="vm-card reveal">
				<div class="vm-block">
					<div class="vm-label">Visi</div>
					<div class="vm-title">{{ $vision ?? 'Menjadi pusat ibadah dan kemaslahatan umat.' }}</div>
					<div class="vm-note">{{ $visionNote ?? 'Menjadi fondasi arah program dan layanan untuk jamaah.' }}</div>
				</div>
				<div class="vm-divider" aria-hidden="true"></div>
				<div class="vm-block">
					<div class="vm-label">Misi</div>
					<ul class="vm-list">
						@foreach(($missions ?? []) as $m)
							<li class="vm-item">{{ $m }}</li>
						@endforeach
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section id="struktur" class="section" style="background:#fff7e6">
		<div class="container">
			<div class="profile-head profile-head--row">
				<div>
					<div class="profile-kicker">{{ $structureSectionKicker ?? 'Team' }}</div>
					<h2 class="profile-title">{{ $structureSectionTitle ?? 'Struktur Organisasi' }}</h2>
					<div class="profile-ornament" aria-hidden="true">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
				</div>
				<!-- <div class="profile-subnote">{{ $structureSubnote ?? 'Susunan pengurus untuk memastikan layanan masjid berjalan tertib dan amanah.' }}</div> -->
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
		.profile-jump{
			display:flex;
			gap:.55rem;
			flex-wrap:wrap;
			margin-bottom:1.15rem;
		}
		.profile-pill{
			display:inline-flex;
			align-items:center;
			gap:.45rem;
			padding:.45rem .75rem;
			border-radius:999px;
			border:1px solid rgba(172,148,84,.22);
			background: rgba(172,148,84,.08);
			color:#2e2720;
			text-decoration:none;
			font-size:.82rem;
			letter-spacing:.02em;
			transition: transform 160ms ease, background 160ms ease, border-color 160ms ease;
		}
		.profile-pill:hover{
			transform: translateY(-1px);
			background: rgba(172,148,84,.12);
			border-color: rgba(172,148,84,.30);
		}

		.profile-title{
			margin:0;
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.05em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.55rem, 2.6vw, 2.05rem);
			line-height:1.25;
		}
		.profile-ornament{ display:flex; gap:.35rem; margin:.85rem 0 0; }
		.profile-ornament span{
			width:5px; height:5px; border-radius:999px;
			background: rgba(172,148,84,.92);
			box-shadow: 0 0 0 6px rgba(172,148,84,.10);
		}
		/* Reveal animation */
		.reveal{ opacity:1; transform:none; }
		.js .reveal{
			opacity:0;
			transform: translateY(14px);
			transition: opacity 520ms ease, transform 520ms cubic-bezier(.2,.8,.2,1);
			will-change: opacity, transform;
		}
		.js .reveal.in{ opacity:1; transform: translateY(0); }
		@media (prefers-reduced-motion: reduce){
			.js .reveal{ opacity:1; transform:none; transition:none; }
		}

		.profile-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.profile-head--row{ align-items:flex-start; }
		.profile-kicker{ font-size:.72rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.64); margin-bottom:.35rem; }
		.profile-subnote{ color:rgba(46,39,32,.78); max-width: 62ch; line-height:1.7; }

		.profile-grid{ display:grid; grid-template-columns: 1.25fr .95fr; gap:1.25rem; align-items:start; }

		.history-stack{
			display:flex;
			flex-direction:column;
			gap:1.15rem;
			max-width:820px;
			margin:0 auto;
		}
		.history-block{
			background:#fff;
			border:1px solid rgba(172,148,84,.14);
			border-radius:20px;
			padding:1.35rem 1.35rem 1.25rem;
			box-shadow:0 12px 32px rgba(17,24,39,.05);
		}
		.history-block-label{
			font-size:.72rem;
			letter-spacing:.16em;
			text-transform:uppercase;
			color:rgba(46,39,32,.58);
			margin-bottom:.65rem;
			font-weight:500;
		}
		.history-summary-text{
			color:rgba(46,39,32,.78);
			font-size:.92rem;
			line-height:1.9;
			margin:0;
		}
		.history-timeline{
			display:flex;
			flex-direction:column;
			gap:0;
			position:relative;
			padding-left:.15rem;
		}
		.history-timeline::before{
			content:"";
			position:absolute;
			left:.48rem;
			top:.55rem;
			bottom:.55rem;
			width:2px;
			background:linear-gradient(180deg, rgba(172,148,84,.55), rgba(172,148,84,.12));
			border-radius:999px;
		}
		.history-timeline-item{
			display:grid;
			grid-template-columns:minmax(4.5rem, auto) 1fr;
			gap:.85rem 1rem;
			align-items:start;
			padding:.85rem 0 .85rem 1.35rem;
			position:relative;
		}
		.history-timeline-item::before{
			content:"";
			position:absolute;
			left:.22rem;
			top:1.15rem;
			width:10px;
			height:10px;
			border-radius:999px;
			background:var(--primary);
			box-shadow:0 0 0 4px rgba(172,148,84,.14);
		}
		.history-timeline-item:not(:last-child){
			border-bottom:1px solid rgba(17,24,39,.05);
		}
		.history-timeline-year{
			font-weight:500;
			color:var(--primary-dark);
			background:rgba(172,148,84,.10);
			border:1px solid rgba(172,148,84,.18);
			border-radius:999px;
			padding:.32rem .55rem;
			text-align:center;
			font-size:.78rem;
			letter-spacing:.02em;
			white-space:nowrap;
		}
		.history-timeline-title{
			font-weight:500;
			color:#2e2720;
			margin-bottom:.2rem;
			line-height:1.35;
			font-size:.95rem;
		}
		.history-timeline-desc{
			color:rgba(46,39,32,.72);
			font-size:.86rem;
			line-height:1.65;
			margin:0;
		}

		.profile-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
			padding:1.35rem 1.35rem 1.2rem;
			border-radius:20px;
			transition: transform 180ms ease, box-shadow 180ms ease;
			position:relative;
			overflow:hidden;
		}
		.profile-card::before{
			content:"";
			position:absolute;
			inset:-2px;
			opacity:.10;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.45' stroke-width='1'%3E%3Cpath d='M120 10c28 0 54 11 73 30s30 45 30 73-11 54-30 73-45 30-73 30-54-11-73-30-30-45-30-73 11-54 30-73 45-30 73-30Z'/%3E%3Cpath d='M120 0v240M0 120h240M34 34l172 172M206 34 34 206'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 320px 320px;
			background-repeat: repeat;
		}
		.profile-card > *{ position:relative; z-index:1; }
		.profile-card:hover{ transform: translateY(-1px); box-shadow: 0 16px 40px rgba(17,24,39,.08); }
		.profile-card--soft{ background:#fff; border-color: rgba(172,148,84,.16); }
		.profile-card-title{ font-weight:500; color:#2e2720; margin-bottom:.75rem; font-size:1.05rem; line-height:1.3; }

		.vm-card{
			background:#fff;
			border:1px solid rgba(172,148,84,.18);
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
			padding:1.35rem 1.35rem 1.2rem;
			border-radius:20px;
			transition: transform 180ms ease, box-shadow 180ms ease;
		}
		.vm-card:hover{ transform: translateY(-1px); box-shadow: 0 16px 40px rgba(17,24,39,.08); }
		.vm-block + .vm-block{ margin-top:0; }
		.vm-divider{
			height:1px;
			margin:1.1rem 0 1rem;
			background: linear-gradient(90deg, transparent, rgba(172,148,84,.35), transparent);
		}
		.vm-label{ font-size:.72rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.64); margin-bottom:.55rem; }
		.vm-title{ font-size:1.25rem; font-weight:500; color:#2e2720; line-height:1.45; }
		.vm-note{ margin-top:.55rem; color:rgba(46,39,32,.72); font-size:.88rem; line-height:1.75; }
		.vm-list{
			margin:0;
			padding:0 0 0 1.15rem;
			display:flex;
			flex-direction:column;
			gap:.35rem;
		}
		.vm-item{
			color:rgba(46,39,32,.80);
			font-size:.9rem;
			line-height:1.6;
		}
		.vm-item::marker{ color:rgba(172,148,84,.75); }

		.org-wrap{ display:flex; flex-direction:column; gap:1.25rem; }
		.org-group{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
			padding:1.35rem 1.35rem 1.2rem;
			border-radius:20px;
		}
		.org-title{ font-weight:500; color:#2e2720; margin-bottom:.85rem; font-size:1.05rem; }
		.org-grid{ display:grid; grid-template-columns: repeat(4, 1fr); gap:.9rem; }
		.org-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			padding:.9rem .9rem .85rem;
			border-radius:16px;
			transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
		}
		.org-card:hover{ transform: translateY(-1px); box-shadow: 0 14px 34px rgba(17,24,39,.08); background:#fff; border-color: rgba(172,148,84,.22); }
		.org-role{ font-size:.72rem; letter-spacing:.14em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.35rem; font-weight:500; }
		.org-name{ font-weight:500; color:#2e2720; line-height:1.35; }

		@media (max-width: 1000px){
			.org-grid{ grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 560px){
			.history-stack{ gap:1rem; }
			.history-block{ padding:1.1rem 1rem 1rem; border-radius:16px; }
			.history-timeline-item{
				grid-template-columns:1fr;
				gap:.35rem;
				padding-left:1.2rem;
			}
			.history-timeline-year{
				justify-self:start;
				width:fit-content;
			}
			.org-grid{ grid-template-columns: 1fr; }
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

