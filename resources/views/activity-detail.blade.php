@php($title = ($item['title'] ?? 'Detail Kegiatan'))
@extends('layouts.app')

@section('content')
	@include('partials.page-hero', [
		'pageTitle' => ($item['title'] ?? 'Detail Kegiatan'),
		'crumbCurrent' => ($item['title'] ?? 'Detail'),
		'backgroundUrl' => (($item['image'] ?? ($item['images'][0] ?? null)) ?: (isset($site) ? $site->headerForRoute('activities', 'Activities')['backgroundUrl'] : asset('img/hero1.jpg'))),
	])
	@php($cover = ($item['image'] ?? ($item['images'][0] ?? null)) ?: 'https://picsum.photos/seed/cover/1400/900')

	<section class="section actd2">
		<div class="container">
			<div class="actd2-head">
				<div>
					<div class="actd2-kicker">Kegiatan</div>
					<h2 class="actd2-title">{{ $item['title'] ?? 'Detail Kegiatan' }}</h2>
					<div class="actd2-ornament" aria-hidden="true">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
				</div>
			</div>

			<div class="actd2-stack">
				<div class="actd2-panel">
					<div class="actd2-panel-head">
						<div class="actd2-panel-kicker">Overview</div>
						<div class="actd2-panel-title">Deskripsi Kegiatan</div>
					</div>
					<div class="actd2-prose">
						{!! nl2br(e($item['desc'] ?? $item['summary'] ?? 'Detail kegiatan akan ditampilkan di sini.')) !!}
					</div>
				</div>

				<div class="actd2-panel actd2-panel--soft">
					<div class="actd2-panel-head">
						<div class="actd2-panel-kicker">Documentation</div>
						<div class="actd2-panel-title">Dokumentasi</div>
					</div>

					@php($imgs = is_array($item['images'] ?? null) ? $item['images'] : [])
					@if(count($imgs))
						<div class="actd2-marquee" aria-label="Galeri dokumentasi auto swipe">
							<div id="actd2-track" class="actd2-track">
								@foreach($imgs as $url)
									<button type="button" class="actd2-item actd2-thumb" data-full="{{ $url }}" aria-label="Buka foto dokumentasi">
										<img src="{{ $url }}" alt="Foto kegiatan">
									</button>
								@endforeach
							</div>
						</div>
						<div class="actd2-note">Auto swipe halus • hover untuk pause • klik foto untuk memperbesar</div>
					@else
						<div class="actd2-empty">Belum ada foto dokumentasi.</div>
					@endif
				</div>
			</div>
		</div>
	</section>

	<style>
		.actd2{
			position:relative;
			background: linear-gradient(180deg, #ffffff 0%, #fffaf0 100%);
			overflow:hidden;
		}
		.actd2::before{
			content:"";
			position:absolute;
			inset:0;
			opacity:.08;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' viewBox='0 0 260 260'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.45' stroke-width='1'%3E%3Cpath d='M130 10c32 0 61 13 82 34s34 50 34 82-13 61-34 82-50 34-82 34-61-13-82-34-34-50-34-82 13-61 34-82 50-34 82-34Z'/%3E%3Cpath d='M130 0v260M0 130h260M40 40l180 180M220 40 40 220'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 340px 340px;
			background-repeat: repeat;
		}

		.actd2-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; position:relative; z-index:1; }
		.actd2-kicker{ font-size:.72rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.35rem; }
		.actd2-title{
			margin:0;
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.06em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.55rem, 2.6vw, 2.05rem);
			line-height:1.25;
		}
		.actd2-ornament{ display:flex; gap:.35rem; margin:.85rem 0 0; }
		.actd2-ornament span{
			width:5px; height:5px; border-radius:999px;
			background: rgba(172,148,84,.92);
			box-shadow: 0 0 0 6px rgba(172,148,84,.10);
		}

		.actd2-stack{
			display:flex;
			flex-direction:column;
			gap:1.15rem;
			max-width:900px;
			margin:0 auto;
			position:relative;
			z-index:1;
		}
		.actd2-panel{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
			padding:1.35rem 1.35rem 1.2rem;
			border-radius:20px;
			min-width:0;
		}
		.actd2-panel--soft{
			border-color: rgba(172,148,84,.16);
			background: radial-gradient(120% 90% at 0% 0%, rgba(172,148,84,.10) 0%, rgba(255,255,255,0) 55%), #fff;
		}
		.actd2-panel-head{ margin-bottom:.85rem; }
		.actd2-panel-kicker{ font-size:.72rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.35rem; }
		.actd2-panel-title{ font-weight:500; color:#2e2720; font-size:1.05rem; line-height:1.3; }

		.actd2-prose{
			color:rgba(46,39,32,.78);
			line-height:1.9;
			font-size:.92rem;
		}

		.actd2-marquee{
			position:relative;
			overflow:hidden;
			border-radius:18px;
			background: rgba(172,148,84,.12);
			border:1px solid rgba(172,148,84,.18);
			box-shadow: 0 14px 34px rgba(17,24,39,.08);
			max-width:100%;
		}
		.actd2-track{
			display:flex;
			gap:.85rem;
			padding:.85rem;
			width:max-content;
			will-change: transform;
			animation: actd2-marquee var(--actd2-duration, 22s) linear infinite;
			transform: translateX(0px);
		}
		.actd2-marquee:hover .actd2-track{ animation-play-state: paused; }

		.actd2-thumb{
			padding:0;
			border:1px solid rgba(17,24,39,.06);
			background:transparent;
			border-radius:16px;
			overflow:hidden;
			aspect-ratio: 4 / 3;
			cursor:pointer;
			box-shadow: 0 12px 30px rgba(17,24,39,.10);
			transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
			flex:0 0 auto;
			width: clamp(260px, 32vw, 380px);
		}
		.actd2-thumb:hover{ transform: translateY(-1px); box-shadow: 0 14px 34px rgba(17,24,39,.10); border-color: rgba(172,148,84,.22); }
		.actd2-thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
		.actd2-note{ margin-top:.7rem; font-size:.86rem; color:rgba(46,39,32,.68); }
		.actd2-empty{ color:rgba(46,39,32,.72); }

		@keyframes actd2-marquee{
			to { transform: translateX(calc(-1px * var(--actd2-distance, 0))); }
		}

		.actd2-lightbox{
			position:fixed;
			inset:0;
			z-index: 200;
			background: rgba(0,0,0,.72);
			display:none;
			align-items:center;
			justify-content:center;
			padding: 1.25rem;
		}
		.actd2-lightbox.show{ display:flex; }
		.actd2-lightbox-inner{
			max-width: min(980px, 92vw);
			max-height: 86vh;
			position:relative;
			border-radius: 18px;
			overflow:hidden;
			background:#111;
			box-shadow: 0 30px 80px rgba(0,0,0,.35);
			border:1px solid rgba(255,255,255,.10);
		}
		.actd2-lightbox img{ width:100%; height:100%; max-height:86vh; object-fit:contain; display:block; background:#0b0f0e; }
		.actd2-lightbox-close{
			position:absolute;
			top:.6rem;
			right:.6rem;
			width:40px;
			height:40px;
			border-radius:999px;
			border:1px solid rgba(255,255,255,.22);
			background: rgba(0,0,0,.35);
			color:#fff;
			cursor:pointer;
			font-size:20px;
			line-height:40px;
			text-align:center;
		}
		.actd2-lightbox-close:hover{ background: rgba(0,0,0,.55); }

		@media (max-width: 640px){
			.actd2-stack{ gap:1rem; }
			.actd2-panel{ padding:1.1rem 1rem 1rem; border-radius:16px; }
			.actd2-thumb{ width: 280px; }
		}
		@media (prefers-reduced-motion: reduce){
			.actd2-track{ animation:none; }
		}
	</style>

	<script>
		(function(){
			const track = document.getElementById('actd2-track');
			const thumbs = Array.from(document.querySelectorAll('.actd2-thumb'));
			if(!track || !thumbs.length) return;

			const lb = document.createElement('div');
			lb.className = 'actd2-lightbox';
			lb.innerHTML = `
				<div class="actd2-lightbox-inner" role="dialog" aria-modal="true" aria-label="Preview foto kegiatan">
					<button type="button" class="actd2-lightbox-close" aria-label="Tutup">×</button>
					<img alt="Preview foto kegiatan" />
				</div>
			`;
			document.body.appendChild(lb);

			const img = lb.querySelector('img');
			const closeBtn = lb.querySelector('.actd2-lightbox-close');

			function close(){
				lb.classList.remove('show');
				document.body.style.overflow = '';
			}
			function open(src){
				if(!img) return;
				img.src = src;
				lb.classList.add('show');
				document.body.style.overflow = 'hidden';
			}

			thumbs.forEach((b) => {
				b.addEventListener('click', () => {
					const src = b.getAttribute('data-full') || '';
					if(src) open(src);
				});
			});

			closeBtn && closeBtn.addEventListener('click', close);
			lb.addEventListener('click', (e) => {
				if(e.target === lb) close();
			});
			document.addEventListener('keydown', (e) => {
				if(e.key === 'Escape') close();
			});

			// Auto swipe marquee
			if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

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
				track.style.setProperty('--actd2-distance', Math.max(0, Math.round(w)));
				// speed: ~60px/s
				const duration = Math.max(14, Math.round(w / 60));
				track.style.setProperty('--actd2-duration', duration + 's');
			}

			window.addEventListener('resize', () => compute());
			window.setTimeout(compute, 60);
		})();
	</script>
@endsection

