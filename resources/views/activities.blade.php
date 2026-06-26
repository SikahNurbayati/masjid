@php($title = 'Activities')
@extends('layouts.app')

@section('content')
	@include('partials.page-hero', [
		'pageTitle' => ($pageTitle ?? 'Activities'),
		'crumbCurrent' => ($pageTitle ?? 'Activities'),
	])
	<section class="section act2">
		<div class="act2-ornament" aria-hidden="true"></div>
		<div class="container">
			<div class="act-head act2-head">
				<div>
					<div class="act-kicker act2-kicker">{{ $pageKicker ?? 'Activities' }}</div>
					<h2 class="act2-title">{{ $pageTitle ?? 'Kegiatan' }}</h2>
					<div class="act2-ornament2" aria-hidden="true">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
					<p class="act-sub act2-sub">{{ $routineDescription ?? 'Daftar kegiatan rutin dan dokumentasi kegiatan hari besar.' }}</p>
				</div>
				<div class="act-tabs" role="tablist" aria-label="Tab Kegiatan">
					<button id="tabBtn-routine" class="act-tab active" role="tab" aria-selected="true" aria-controls="tab-routine" onclick="switchTab('routine')">{{ $routineTabLabel ?? 'Pengajian Rutin' }}</button>
					<button id="tabBtn-holidays" class="act-tab" role="tab" aria-selected="false" aria-controls="tab-holidays" onclick="switchTab('holidays')">{{ $holidayTabLabel ?? 'Hari Besar' }}</button>
				</div>
			</div>

			<div id="tab-routine" role="tabpanel" aria-labelledby="tabBtn-routine">
				<div class="act-grid">
					@foreach(($routinePrograms ?? []) as $p)
						<a class="act-card" href="{{ route('activities.show', ['type' => 'routine', 'id' => $p['id']]) }}" aria-label="Detail {{ $p['title'] }}">
							<div class="act-media">
								<img src="{{ $p['cover'] ?? $p['image'] ?? ($p['images'][0] ?? 'https://picsum.photos/seed/'.($p['id'] ?? 'x').'/960/640') }}" alt="{{ $p['title'] }}">
							</div>
							<div class="act-body">
								<div class="act-meta">{{ $p['schedule'] ?? '' }} • {{ $p['speaker'] ?? '' }}</div>
								<div class="act-title">{{ $p['title'] ?? 'Pengajian' }}</div>
								<div class="act-desc">{{ $p['desc'] ?? '' }}</div>
								<div class="act-cta">
									<span>Detail</span>
									<span class="act-arrow" aria-hidden="true">→</span>
								</div>
							</div>
						</a>
					@endforeach
				</div>
			</div>

			<div id="tab-holidays" style="display:none" role="tabpanel" aria-labelledby="tabBtn-holidays">
				<div class="hol-wrap">
					<div class="hol-years">
						<div class="hol-title">Tahun</div>
						<div class="hol-chips">
							@foreach(($years ?? []) as $year)
								<button class="hol-chip" type="button" onclick="selectYear('{{ $year }}')">{{ $year }}</button>
							@endforeach
						</div>
					</div>
					<div class="act-grid act-grid--holidays">
						@foreach(($holidayEvents ?? []) as $event)
							<a class="act-card" href="{{ route('activities.show', ['type' => 'holiday', 'id' => $event['id'] ?? ($event['title'] ?? 'x')]) }}" aria-label="Detail {{ $event['title'] ?? 'Event' }}">
								<div class="act-media">
									<img src="{{ $event['image'] ?? 'https://picsum.photos/seed/'.($event['title'] ?? 'x').'/960/640' }}" alt="{{ $event['title'] ?? '' }}">
								</div>
								<div class="act-body">
									<div class="act-meta" data-year="{{ $event['year'] ?? '' }}">{{ $event['year'] ?? '-' }} • {{ $event['date'] ?? '' }}</div>
									<div class="act-title">{{ $event['title'] ?? 'Hari Besar' }}</div>
									<div class="act-desc">{{ $event['summary'] ?? 'Dokumentasi kegiatan dan rangkaian acara.' }}</div>
									<div class="act-cta">
										<span>Detail</span>
										<span class="act-arrow" aria-hidden="true">→</span>
									</div>
								</div>
							</a>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</section>

	<style>
		.act2{
			position:relative;
			background: linear-gradient(180deg, #fffaf0 0%, #fff 55%, #fffaf0 100%);
			overflow:hidden;
		}
		.act2-ornament{
			position:absolute;
			inset:0;
			opacity:.10;
			pointer-events:none;
			background-image:
				url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' viewBox='0 0 260 260'%3E%3Cg fill='none' stroke='%23ac9454' stroke-opacity='0.45' stroke-width='1'%3E%3Cpath d='M130 10c32 0 61 13 82 34s34 50 34 82-13 61-34 82-50 34-82 34-61-13-82-34-34-50-34-82 13-61 34-82 50-34 82-34Z'/%3E%3Cpath d='M130 52c21 0 40 9 53 22s22 32 22 53-9 40-22 53-32 22-53 22-40-9-53-22-22-32-22-53 9-40 22-53 32-22 53-22Z'/%3E%3Cpath d='M130 94c10 0 20 4 27 11s11 17 11 27-4 20-11 27-17 11-27 11-20-4-27-11-11-17-11-27 4-20 11-27 17-11 27-11Z'/%3E%3Cpath d='M130 0v260M0 130h260M40 40l180 180M220 40 40 220'/%3E%3C/g%3E%3C/svg%3E");
			background-size: 340px 340px;
			background-repeat: repeat;
		}
		.act-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.act2-head{ position:relative; z-index:1; }
		.act2-kicker{ font-size:.78rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.55rem; font-weight:400; }
		.act2-title{
			margin:0;
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.05em;
			text-transform:uppercase;
			color:#2e2720;
			font-size: clamp(1.75rem, 2.9vw, 2.35rem);
			line-height:1.2;
		}
		.act2-ornament2{ display:flex; gap:.35rem; margin:.85rem 0 .75rem; }
		.act2-ornament2 span{
			width:5px; height:5px; border-radius:999px;
			background: rgba(172,148,84,.92);
			box-shadow: 0 0 0 6px rgba(172,148,84,.10);
		}
		.act2-sub{ margin:0; color:rgba(46,39,32,.72); max-width: 70ch; line-height:1.8; font-size:.92rem; font-weight:300; }
		.act-tabs{ display:flex; gap:.6rem; flex-wrap:wrap; }
		.act-tab{
			border:1px solid rgba(172,148,84,.20);
			background:rgba(255,255,255,.80);
			color:rgba(46,39,32,.86);
			padding:.55rem .85rem;
			border-radius:999px;
			cursor:pointer;
			font-weight:400;
			font-size:.78rem;
			letter-spacing:.12em;
			text-transform:uppercase;
			transition: transform 160ms ease, background 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
		}
		.act-tab.active{ background:rgba(172,148,84,.14); color:rgba(46,39,32,.92); border-color: rgba(172,148,84,.35); }
		.act-tab:hover{ transform: translateY(-1px); box-shadow:0 10px 26px rgba(0,0,0,.08); }

		.act-grid{ display:grid; grid-template-columns:repeat(4, 1fr); gap:1.1rem; }
		.act-card{
			display:block;
			text-align:left;
			background:#fff;
			border:1px solid rgba(17,24,39,.08);
			padding:0;
			cursor:pointer;
			color:inherit;
			text-decoration:none;
			overflow:hidden;
			border-radius:18px;
			box-shadow: 0 18px 50px rgba(17,24,39,.10);
			transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
		}
		.act-card:hover{
			transform: translateY(-3px);
			box-shadow: 0 22px 64px rgba(17,24,39,.14);
			border-color: rgba(172,148,84,.28);
		}
		.act-media{
			aspect-ratio: 16 / 11;
			overflow:hidden;
			background:#efe7d5;
		}
		.act-media img{ width:100%; height:100%; object-fit:cover; display:block; transition: transform 260ms ease; }
		.act-card:hover .act-media img{ transform: scale(1.06); }
		.act-body{ padding:1rem 1rem .95rem; }
		.act-meta{ font-size:.78rem; color:rgba(46,39,32,.72); margin-bottom:.5rem; }
		.act-title{
			font-family:'Cinzel', Georgia, serif;
			font-size:1.02rem;
			font-weight:500;
			color:#2e2720;
			margin-bottom:.45rem;
			line-height:1.28;
			letter-spacing:.04em;
			text-transform:uppercase;
		}
		.act-desc{
			font-size:.84rem;
			line-height:1.75;
			color:rgba(46,39,32,.78);
			margin-bottom:.85rem;
			display:-webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow:hidden;
		}
		.act-cta{
			display:flex;
			align-items:center;
			justify-content:space-between;
			color: rgba(172,148,84,.95);
			font-weight:400;
			font-size:.78rem;
			letter-spacing:.14em;
			text-transform:uppercase;
		}
		.act-arrow{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			width:34px;
			height:34px;
			border-radius:999px;
			background: rgba(172,148,84,.12);
			border:1px solid rgba(172,148,84,.18);
			transition: transform 180ms ease, background 180ms ease;
			font-size:1.1rem;
		}
		.act-card:hover .act-arrow{ transform: translateX(2px); background: rgba(172,148,84,.18); }

		.hol-wrap{
			display:flex;
			flex-direction:column;
			align-items:flex-start;
			gap:1.15rem;
		}
		.hol-years{
			display:inline-flex;
			align-items:center;
			flex-wrap:wrap;
			gap:.65rem 1rem;
			width:fit-content;
			max-width:100%;
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:.85rem 1.1rem;
			border-radius:16px;
		}
		.hol-title{
			font-weight:500;
			color:#2e2720;
			margin:0;
			font-size:.78rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			white-space:nowrap;
		}
		.hol-chips{ display:flex; flex-wrap:wrap; gap:.5rem; flex:0 1 auto; }
		.hol-chip{
			border:1px solid rgba(172,148,84,.22);
			background:#fff;
			color:#2e2720;
			padding:.45rem .75rem;
			border-radius:999px;
			cursor:pointer;
			font-weight:500;
			font-size:.88rem;
		}
		.hol-chip:hover{ background:rgba(172,148,84,.14); }
		.act-grid--holidays{ grid-template-columns: repeat(3, 1fr); }

		@media (max-width: 1000px){
			.act-head{ flex-direction:column; align-items:flex-start; }
			.act-grid{ grid-template-columns: repeat(2, 1fr); }
			.act-grid--holidays{ grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 640px){
			.act-grid,
			.act-grid--holidays{ grid-template-columns: 1fr; }
			.hol-years{
				flex-direction:column;
				align-items:flex-start;
				gap:.55rem;
			}
		}
	</style>

	<script>
		function switchTab(key){
			const routine = document.getElementById('tab-routine');
			const holidays = document.getElementById('tab-holidays');
			const b1 = document.getElementById('tabBtn-routine');
			const b2 = document.getElementById('tabBtn-holidays');
			routine.style.display = key==='routine' ? 'block' : 'none';
			holidays.style.display = key==='holidays' ? 'block' : 'none';
			b1.classList.toggle('active', key==='routine');
			b2.classList.toggle('active', key==='holidays');
			b1.setAttribute('aria-selected', key==='routine' ? 'true' : 'false');
			b2.setAttribute('aria-selected', key==='holidays' ? 'true' : 'false');
		}

		function selectYear(year){
			// Scroll to first card of that year (simple + no popup)
			const el = document.querySelector('[data-year=\"' + year + '\"]');
			if(el) el.scrollIntoView({behavior:'smooth', block:'center'});
		}
	</script>
@endsection

