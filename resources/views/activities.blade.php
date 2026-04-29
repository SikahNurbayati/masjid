@php($title = 'Activities')
@extends('layouts.app')

@section('content')
	<section class="section" style="background:var(--bg-soft)">
		<div class="container">
			<div class="act-head">
				<div>
					<div class="act-kicker">Activities</div>
					<h1 class="title text-3xl m-0">Kegiatan</h1>
					<p class="act-sub">{{ $routineDescription ?? 'Daftar kegiatan rutin dan dokumentasi kegiatan hari besar.' }}</p>
				</div>
				<div class="act-tabs" role="tablist" aria-label="Tab Kegiatan">
					<button id="tabBtn-routine" class="act-tab active" role="tab" aria-selected="true" aria-controls="tab-routine" onclick="switchTab('routine')">Pengajian Rutin</button>
					<button id="tabBtn-holidays" class="act-tab" role="tab" aria-selected="false" aria-controls="tab-holidays" onclick="switchTab('holidays')">Hari Besar</button>
				</div>
			</div>

			<div id="tab-routine" role="tabpanel" aria-labelledby="tabBtn-routine">
				<div class="act-grid">
					@foreach(($routinePrograms ?? []) as $p)
						<a class="act-card" href="{{ route('activities.show', ['type' => 'routine', 'id' => $p['id']]) }}" aria-label="Detail {{ $p['title'] }}">
							<div class="act-media">
								<img src="{{ $p['images'][0] ?? 'https://picsum.photos/seed/'.($p['id'] ?? 'x').'/960/640' }}" alt="{{ $p['title'] }}">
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
					<div>
						<div class="act-grid">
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
		</div>
	</section>

	<style>
		.act-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem; }
		.act-kicker{ font-size:.8rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.7); margin-bottom:.35rem; }
		.act-sub{ margin:.5rem 0 0; color:rgba(46,39,32,.74); max-width: 70ch; line-height:1.7; }
		.act-tabs{ display:flex; gap:.6rem; flex-wrap:wrap; }
		.act-tab{
			border:1px solid rgba(172,148,84,.22);
			background:#fff;
			color:#2e2720;
			padding:.6rem .9rem;
			border-radius:999px;
			cursor:pointer;
			font-weight:800;
			transition: transform 160ms ease, background 160ms ease, box-shadow 160ms ease;
		}
		.act-tab.active{ background:rgba(172,148,84,.14); color:var(--primary-dark); }
		.act-tab:hover{ transform: translateY(-1px); box-shadow:0 10px 26px rgba(0,0,0,.08); }

		.act-grid{ display:grid; grid-template-columns:repeat(4, 1fr); gap:1.1rem; }
		.act-card{
			display:block;
			text-align:left;
			background:#fff7e6;
			border:1px solid rgba(172,148,84,.16);
			padding:0;
			cursor:pointer;
			color:inherit;
			text-decoration:none;
			overflow:hidden;
			border-radius:18px;
			transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
		}
		.act-card:hover{
			transform: translateY(-3px);
			box-shadow: 0 18px 46px rgba(0,0,0,.10);
			background:#fff2d6;
		}
		.act-media{
			aspect-ratio: 16 / 11;
			overflow:hidden;
			background:#efe7d5;
		}
		.act-media img{ width:100%; height:100%; object-fit:cover; display:block; transition: transform 260ms ease; }
		.act-card:hover .act-media img{ transform: scale(1.03); }
		.act-body{ padding:1rem 1rem .95rem; }
		.act-meta{ font-size:.78rem; color:rgba(46,39,32,.72); margin-bottom:.5rem; }
		.act-title{
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-size:1.08rem;
			font-weight:900;
			color:#2e2720;
			margin-bottom:.45rem;
			line-height:1.2;
			letter-spacing:-.01em;
		}
		.act-desc{
			font-size:.78rem;
			line-height:1.6;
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
			color:var(--primary);
			font-weight:900;
		}
		.act-cta span:first-child{
			font-size:.95rem;
			letter-spacing:-.01em;
		}
		.act-arrow{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			background:transparent;
			border:0;
			transition: transform 180ms ease, background 180ms ease;
			font-size:1.1rem;
		}
		.act-card:hover .act-arrow{ transform: translateX(2px); }

		.hol-wrap{ display:grid; grid-template-columns:260px 1fr; gap:1.25rem; align-items:start; }
		.hol-years{
			background:#fff;
			border:1px solid rgba(17,24,39,.06);
			box-shadow: 0 14px 34px rgba(0,0,0,.08);
			padding:1.1rem 1.1rem 1rem;
			border-radius:16px;
		}
		.hol-title{ font-weight:900; color:#2e2720; margin-bottom:.75rem; }
		.hol-chips{ display:flex; flex-wrap:wrap; gap:.5rem; }
		.hol-chip{
			border:1px solid rgba(172,148,84,.22);
			background:#fff;
			color:#2e2720;
			padding:.45rem .7rem;
			border-radius:999px;
			cursor:pointer;
			font-weight:800;
		}
		.hol-chip:hover{ background:rgba(172,148,84,.14); }

		@media (max-width: 1000px){
			.act-head{ flex-direction:column; align-items:flex-start; }
			.act-grid{ grid-template-columns: repeat(2, 1fr); }
			.hol-wrap{ grid-template-columns:1fr; }
		}
		@media (max-width: 640px){
			.act-grid{ grid-template-columns: 1fr; }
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

