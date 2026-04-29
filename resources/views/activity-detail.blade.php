@php($title = ($item['title'] ?? 'Detail Kegiatan'))
@extends('layouts.app')

@section('content')
	@php($cover = ($item['image'] ?? ($item['images'][0] ?? null)) ?: 'https://picsum.photos/seed/cover/1400/900')
	<section class="actd-hero" style="--hero-image:url('{{ $cover }}')">
		<div class="actd-hero-overlay"></div>
		<div class="container actd-hero-inner">
			<div class="actd-breadcrumb">
				<a href="{{ route('activities') }}">Kegiatan</a>
				<span aria-hidden="true">/</span>
				<span>{{ $type === 'holiday' ? 'Hari Besar' : 'Pengajian Rutin' }}</span>
			</div>
			<div class="actd-kicker">{{ $type === 'holiday' ? 'Hari Besar' : 'Pengajian Rutin' }}</div>
			<h1 class="actd-title">{{ $item['title'] ?? 'Kegiatan' }}</h1>
			<div class="actd-meta">
				@if($type === 'routine')
					<span class="actd-chip">{{ $item['schedule'] ?? '' }}</span>
					@if(!empty($item['speaker'])) <span class="actd-chip actd-chip--soft">{{ $item['speaker'] }}</span> @endif
				@else
					@if(!empty($item['year'])) <span class="actd-chip">{{ $item['year'] }}</span> @endif
					@if(!empty($item['date'])) <span class="actd-chip actd-chip--soft">{{ $item['date'] }}</span> @endif
				@endif
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="actd-grid">
				<div class="actd-card">
					<div class="actd-card-head">
						<div class="actd-card-kicker">Overview</div>
						<div class="actd-card-title">Deskripsi Kegiatan</div>
					</div>
					<p class="actd-desc">
						{{ $item['desc'] ?? $item['summary'] ?? 'Detail kegiatan akan ditampilkan di sini.' }}
					</p>
				</div>
				<div class="actd-card actd-card--soft">
					<div class="actd-card-head">
						<div class="actd-card-kicker">Documentation</div>
						<div class="actd-card-title">Dokumentasi</div>
					</div>

					@php($imgs = $item['images'] ?? [])
					@if(count($imgs))
						<div class="actd-gallery" aria-label="Galeri dokumentasi auto swipe">
							<div id="actd-track" class="actd-track">
								@foreach($imgs as $url)
									<div class="actd-item">
										<img src="{{ $url }}" alt="Foto kegiatan">
									</div>
								@endforeach
							</div>
						</div>
						<div class="actd-hint">Auto swipe halus • hover untuk pause</div>
					@else
						<div class="actd-empty">Belum ada foto dokumentasi.</div>
					@endif
				</div>
			</div>
		</div>
	</section>

	<style>
		.actd-hero{
			position:relative;
			min-height: 56vh;
			display:flex;
			align-items:flex-end;
			padding: 4.25rem 0 3rem;
			color:#fff;
			background-image: var(--hero-image);
			background-size: cover;
			background-position: center;
			background-attachment: fixed;
		}
		.actd-hero-overlay{
			position:absolute;
			inset:0;
			background: linear-gradient(180deg, rgba(0,0,0,.22), rgba(0,0,0,.78));
		}
		.actd-hero-inner{ position:relative; z-index:1; }
		.actd-breadcrumb{ display:flex; gap:.5rem; align-items:center; font-size:.9rem; color:rgba(255,255,255,.82); margin-bottom:.75rem; }
		.actd-breadcrumb a{ color:rgba(255,255,255,.92); text-decoration:none; border-bottom:1px solid rgba(255,255,255,.32); }
		.actd-kicker{ font-size:.82rem; letter-spacing:.18em; text-transform:uppercase; opacity:.9; margin-bottom:.35rem; }
		.actd-title{
			margin:0 0 .85rem;
			font-size: clamp(1.9rem, 3.7vw, 2.9rem);
			line-height:1.12;
			letter-spacing:-.01em;
			position:relative;
			display:inline-block;
		}
		.actd-title::after{
			content:"";
			position:absolute;
			left:0;
			bottom:-10px;
			width:min(180px, 55%);
			height:3px;
			background: linear-gradient(90deg, rgba(172,148,84,1), rgba(172,148,84,.20));
			border-radius:999px;
		}
		.actd-meta{ display:flex; gap:.6rem; flex-wrap:wrap; }
		.actd-chip{ background:rgba(255,255,255,.92); color:#2e2720; border-radius:999px; padding:.45rem .75rem; font-weight:900; font-size:.85rem; }
		.actd-chip--soft{ background:rgba(255,255,255,.16); color:#fff; border:1px solid rgba(255,255,255,.24); }

		.actd-grid{
			display:grid;
			grid-template-columns: minmax(0, 1.45fr) minmax(0, .75fr);
			gap:1.25rem;
			align-items:start;
		}
		.actd-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.25rem 1.25rem 1.15rem;
			border-radius:16px;
			min-width:0; /* prevent grid overflow */
		}
		.actd-card--soft{ background:linear-gradient(180deg, #ffffff 0%, #fffaf0 100%); }
		.actd-card-head{ margin-bottom:.8rem; }
		.actd-card-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.35rem; }
		.actd-card-title{ font-weight:1000; color:#2e2720; font-size:1.1rem; }
		.actd-desc{ margin:0; color:rgba(46,39,32,.78); line-height:1.85; font-size:.88rem; }

		.actd-gallery{
			position:relative;
			overflow:hidden;
			border-radius:16px;
			background:#efe7d5;
			box-shadow: 0 14px 34px rgba(0,0,0,.10);
			max-width:100%;
		}
		.actd-track{
			display:flex;
			gap:.75rem;
			padding:.75rem;
			width:max-content;
			will-change: transform;
			animation: actd-marquee var(--actd-duration, 22s) linear infinite;
			transform: translateX(0px);
		}
		.actd-gallery:hover .actd-track{ animation-play-state: paused; }
		.actd-item{
			flex:0 0 auto;
			width: clamp(170px, 20vw, 240px);
			aspect-ratio: 4 / 3;
			border-radius:14px;
			overflow:hidden;
			background:#e5e7eb;
		}
		.actd-item img{ width:100%; height:100%; object-fit:cover; display:block; }
		.actd-hint{ margin-top:.65rem; font-size:.88rem; color:rgba(46,39,32,.68); }
		.actd-empty{ color:rgba(46,39,32,.72); }

		@keyframes actd-marquee{
			to { transform: translateX(calc(-1px * var(--actd-distance, 0))); }
		}

		@media (max-width: 900px){
			.actd-hero{ background-attachment: scroll; }
			.actd-grid{ grid-template-columns: 1fr; }
			.actd-item{ width:220px; }
		}
		@media (prefers-reduced-motion: reduce){
			.actd-track{ animation:none; }
		}
	</style>

	<script>
		(function(){
			const track = document.getElementById('actd-track');
			if(!track) return;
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
				track.style.setProperty('--actd-distance', Math.max(0, Math.round(w)));
				// speed: ~55px/s
				const duration = Math.max(14, Math.round(w / 55));
				track.style.setProperty('--actd-duration', duration + 's');
			}

			window.addEventListener('resize', () => compute());
			window.setTimeout(compute, 60);
		})();
	</script>
@endsection

