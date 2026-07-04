<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="theme-color" content="#ac9454">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="{{ $mosqueName ?? 'Masjid' }}">
	<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
	<script>document.documentElement.classList.add('js');</script>
	<title>{{ $title ?? 'Masjid' }}</title>
	<link rel="manifest" href="{{ asset('site.webmanifest') }}">
	<link rel="apple-touch-icon" href="{{ asset('img/logo1.png') }}">
	{{-- Favicon tab browser (HTML saja, tidak dipakai push notification). Tambahkan file di public/ lalu uncomment: --}}
	{{-- <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}"> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cinzel:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
	<style>
		*, *::before, *::after {box-sizing: border-box;}
        :root { --primary:#ac9454; --primary-dark:#8f7a43; --accent:#ac9454; --text:#111827; --muted:#6b7280; --bg:#ffffff; --bg-soft:#fafafa; }
        html, body { margin:0; padding:0; font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif; color:var(--text); background:var(--bg); overflow-x:clip; max-width:100%; }
        h1, h2, h3, .display, .brand { font-family: 'Playfair Display', Georgia, 'Times New Roman', serif; }
		.container { width:100%; max-width:1200px; margin:0 auto; padding:0 3rem; }
		@media (max-width: 1024px){
			.container { padding:0 1.25rem; }
		}
		@media (max-width: 480px){
			.container { padding:0 0.875rem; }
		}
        .btn { display:inline-block; padding:.50rem 1rem; background:var(--primary); color:#fff; text-decoration:none; font-weight:400; transition:background .2s ease; font-size:0.8rem; border-radius:999px; }
		.btn:hover { background:var(--primary-dark); color: #fff}
		.btn-outline { background:transparent; border:2px solid var(--primary); color:var(--primary); border-radius:999px; }
		.section { padding:3rem 0; }
		.grid { display:grid; gap:1rem; }
		.card { background:#fff; padding:1rem; box-shadow:0 1px 2px rgba(172, 148, 84, .6); border:0.3px solid #ac955424; box-shadow: 2px 2px 10px rgba(0,0,0,0.08); }
		.card-header { font-weight:700; margin-bottom:.5rem; }
		.badge { padding:.25rem .5rem; font-size:1rem; background:var(--primary); color:#fff; font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;}
		.kpi { font-size:1.5rem; font-weight:800; }
		.progress { height:10px; background:#e5e7eb; border-radius:999px; overflow:hidden; }
		.progress > span { display:block; height:100%; background:var(--accent); }
		.title { font-family: 'Playfair Display', Georgia, 'Times New Roman', serif; color: var(--primary); font-weight: bold; }
		/* Top Header */
		.topbar { background:#fff; border-bottom:1px solid rgba(17,24,39,.08); }
		.topbar-inner { display:flex; align-items:center; justify-content:space-between; min-height:84px; padding: 1.1rem 0; gap:1rem; }

		.brand { display:flex; align-items:center; gap:.75rem; text-decoration:none; color:var(--text); }
		.brand .logo-image { 
    		width: 80px; /* Atur lebar gambar logo */
    		height: 80px; /* Atur tinggi gambar logo */
    		object-fit: contain; /* Memastikan gambar tidak terdistorsi */
    		border-radius: .5rem; /* Memberikan sedikit sudut melengkung pada gambar */
    		vertical-align: middle; 
			margin-right: 10px;
		}
		.brand .name { font-weight:800; font-size:1.5rem; letter-spacing:.2px; color:var(--primary); }
		.header-right{ display:flex; flex-direction:column; align-items:flex-end; gap:.5rem; }
		.header-meta { color:rgba(46,39,32,.68); font-size:.75rem; }
		.prayer-widget{
			display:flex;
			align-items:center;
			gap:.65rem;
			padding:.55rem .7rem;
			border:1px solid rgba(17,24,39,.10);
			border-radius:16px;
			background: radial-gradient(120% 90% at 0% 0%, rgba(172,148,84,.10) 0%, rgba(255,255,255,0) 55%), #fff;
			box-shadow: 0 10px 24px rgba(17,24,39,.06);
		}
		.prayer-now{
			display:flex;
			flex-direction:column;
			gap:.05rem;
			min-width: 170px;
		}
		.prayer-now .label{ font-size:.72rem; letter-spacing:.14em; text-transform:uppercase; color:rgba(46,39,32,.60); }
		.prayer-now .value{ font-weight:800; color:#2e2720; font-size:.95rem; line-height:1.15; }
		.prayer-times{ display:flex; gap:.4rem; flex-wrap:wrap; justify-content:flex-end; }
		.prayer-pill{
			padding:.35rem .55rem;
			border-radius:999px;
			background:rgba(172,148,84,.10);
			border:1px solid rgba(172,148,84,.20);
			color:#2e2720;
			font-size:.72rem;
			font-weight:600;
			white-space:nowrap;
		}
		.prayer-pill strong{ font-weight:900; }
		@media (max-width: 900px){
			.topbar-inner{ flex-direction:column; align-items:flex-start; }
			.header-right{ align-items:flex-start; width:100%; }
			.prayer-widget{ width:100%; justify-content:space-between; }
			.prayer-times{ justify-content:flex-start; }
			.prayer-now{ min-width: 0; }
		}

		/* Navbar */
		.nav { position:sticky; top:0; z-index:50; background:var(--primary);  }
		.nav-inner { display:flex; align-items:center; justify-content:space-between; height:56px; }

		.menu { display:flex; gap:1rem; align-items:center; }
        .menu a { color:#ffff; text-decoration:none; font-weight:300; padding:.5rem .75rem; border-radius:.5rem; font-size: 0.9rem; }
        
		.menu a:hover, .menu a.active { color:#2e2720;}
		.menu-toggle { display:none; }
		@media (max-width: 900px) {
			.menu { display:none; position:absolute; top:56px; left:0; right:0; background:#fff; border-bottom:1px solid #eef2f7; flex-direction:column; padding:1rem; }
			.menu a {color: var(--primary)}
			.menu a:hover { color: #2e2720;}
			.menu.show { display:flex; }
			.menu-toggle { display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border:1px solid #e5e7eb; border-radius:.5rem; background:#fff; }
		}
		/* Footer */
		.site-footer{
			position:relative;
			background: #0b0f0e;
			border-top:1px solid rgba(255,255,255,.10);
			padding:3.25rem 0 2.25rem;
			color:rgba(255,255,255,.74);
			font-size:.88rem;
			line-height:1.75;
			overflow:hidden;
		}
		.site-footer::before{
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
		.site-footer a{ color:inherit; text-decoration:none; }
		.site-footer a:hover{ color: rgba(172,148,84,.95); }
		.site-footer-inner{ position:relative; z-index:1; display:grid; grid-template-columns: 1.45fr 1fr 1fr; gap:2.25rem; align-items:start; }
		.site-footer-brand .name{
			font-family:'Cinzel', Georgia, serif;
			font-size:1.05rem;
			font-weight:500;
			letter-spacing:.10em;
			text-transform:uppercase;
			color: rgba(255,255,255,.92);
			margin:0 0 .6rem;
		}
		.site-footer-brand .tagline{ margin:0; max-width: 28rem; color:rgba(255,255,255,.72); font-size:.86rem; }
		.site-footer-col .label{
			font-size:.72rem;
			letter-spacing:.18em;
			text-transform:uppercase;
			color:rgba(255,255,255,.62);
			margin:0 0 .9rem;
			font-weight:400;
		}
		.site-footer-links{ list-style:none; margin:0; padding:0; display:flex; flex-direction:column; gap:.45rem; }
		.site-footer-links a{ color:rgba(255,255,255,.78); font-weight:400; }
		.site-footer-contact p{ margin:0 0 .45rem; color:rgba(255,255,255,.78); }
		.site-footer-bottom{
			margin-top:2rem;
			padding-top:1.25rem;
			border-top:1px solid rgba(255,255,255,.10);
			display:flex;
			align-items:center;
			justify-content:space-between;
			gap:1rem;
			flex-wrap:wrap;
			font-size:.82rem;
			color:rgba(255,255,255,.60);
			position:relative;
			z-index:1;
		}
		@media (max-width: 900px){
			.site-footer-inner{ grid-template-columns: 1fr; gap:1.75rem; }
			.site-footer-bottom{ flex-direction:column; align-items:flex-start; }
		}
		/* Utility */
		.m-0{margin:0}.mt-1{margin-top:.25rem}.mt-2{margin-top:.5rem}.mt-3{margin-top:1rem}.mt-4{margin-top:1.5rem}.mt-6{margin-top:2rem}
		.mb-2{margin-bottom:.5rem}.mb-3{margin-bottom:1rem}.mb-4{margin-bottom:1.5rem}.mb-6{margin-bottom:2rem}
		.flex{display:flex}.items-center{align-items:center}.justify-between{justify-content:space-between}.gap-2{gap:.5rem}.gap-3{gap:1rem}.gap-4{gap:1.5rem}
		.text-center{text-align:center}.text-muted{color:var(--muted)}.text-sm{font-size:.7rem; line-height: 1.9}.text-lg{font-size:1.125rem}.text-xl{font-size:1.35rem}.text-2xl{font-size:1.6rem}.text-3xl{font-size:2rem}
		.leading-tight{line-height:1.2}.rounded{border-radius:.5rem}
        /* Hero utility */
        .hero { position:relative; color:#fff; min-height:100vh; display:flex; align-items:center; }
        .hero .overlay { position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,.28), rgba(0,0,0,.55)); }
        .hero .inner { position:relative; z-index:1; }
		.btn-sm { padding:.4rem .75rem; font-size:.85rem; border-width:1px; border-radius:999px; }

		/* Global fixed header (match reference screenshots) */
		.site-header{
			position:fixed;
			top:0;
			left:0;
			right:0;
			z-index:80;
			padding: 1rem 0 .85rem;
			background: transparent;
			backdrop-filter: none;
			border-bottom:1px solid rgba(255,255,255,0);
			transition: background 220ms ease, backdrop-filter 220ms ease, border-color 220ms ease;
			overflow-x: clip;
		}
		.site-header.is-scrolled{
			background: rgba(0,0,0,.26);
			backdrop-filter: blur(10px);
			border-bottom-color: rgba(255,255,255,.10);
		}
		.site-header-inner{
			display:flex;
			flex-direction:column;
			align-items:stretch;
			gap:.55rem;
		}
		.site-toprow{
			width:100%;
			display:flex;
			align-items:center;
			justify-content:space-between;
			gap:1rem;
			color: rgba(255,255,255,.78);
			font-size:.72rem;
			letter-spacing:.10em;
			text-transform:uppercase;
		}
		.site-toprow a{ color: inherit; text-decoration:none; border-bottom:1px solid rgba(255,255,255,.18); }
		.site-toprow a:hover{ color:#fff; border-bottom-color: rgba(255,255,255,.35); }
		.site-toprow a.right{ white-space:nowrap; }
		.site-toprow .spacer{ flex: 1 1 auto; }
		.site-toprow-start{
			display:flex;
			align-items:center;
			gap:.4rem;
			min-width:0;
			flex:1 1 auto;
		}
		.site-dates{
			display:flex;
			flex-direction:row;
			flex-wrap:wrap;
			align-items:center;
			gap:.2rem .45rem;
			min-width:0;
		}
		.site-date-line{
			line-height:1.2;
			white-space:nowrap;
		}
		.site-date-sep{
			opacity:.55;
		}
		.site-date-hijri{
			color:rgba(255,255,255,.72);
			letter-spacing:.06em;
			text-transform:none;
		}
		.site-toprow-actions{
			display:flex;
			align-items:center;
			gap:.5rem;
			flex-shrink:0;
			flex-wrap:nowrap;
		}
		.site-admin-login{
			position:relative;
			font-size:.62rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			color:rgba(255,255,255,.82);
			text-decoration:none;
			border:1px solid rgba(255,255,255,.28);
			border-bottom:1px solid rgba(255,255,255,.28);
			border-radius:999px;
			padding:.22rem .55rem;
			line-height:1.2;
			white-space:nowrap;
			flex-shrink:0;
			transition: color 160ms ease, border-color 160ms ease, background 160ms ease;
		}
		.site-admin-login::after{
			content:attr(data-tooltip);
			position:absolute;
			top:calc(100% + .4rem);
			right:0;
			white-space:nowrap;
			padding:.4rem .6rem;
			border-radius:.45rem;
			background:rgba(18,16,14,.94);
			color:rgba(255,255,255,.92);
			font-size:.62rem;
			letter-spacing:.02em;
			text-transform:none;
			font-weight:400;
			line-height:1.35;
			opacity:0;
			visibility:hidden;
			transform:translateY(-3px);
			transition:opacity 160ms ease, transform 160ms ease, visibility 160ms ease;
			pointer-events:none;
			z-index:90;
			box-shadow:0 10px 28px rgba(0,0,0,.28);
		}
		.site-admin-login:hover::after,
		.site-admin-login:focus-visible::after{
			opacity:1;
			visibility:visible;
			transform:translateY(0);
		}
		.site-admin-login:hover{
			color:#fff;
			border-color:rgba(255,255,255,.45);
			background:rgba(255,255,255,.08);
		}
		.site-brand{
			display:flex;
			align-items:center;
			gap:.55rem;
			text-decoration:none;
			color:#fff;
		}
		.site-brand .logo{
			width:36px;
			height:36px;
			border-radius:999px;
			background: rgba(172,148,84,.92);
			display:inline-flex;
			align-items:center;
			justify-content:center;
			box-shadow: 0 10px 30px rgba(0,0,0,.28);
			overflow:hidden;
			flex-shrink:0;
		}
		.site-brand .logo.has-image{
			background:transparent;
			box-shadow:none;
			border-radius:0;
		}
		.site-brand .logo img{
			width:100%;
			height:100%;
			object-fit:contain;
			display:block;
		}
		.site-brand .brand-text{
			font-family:'Cinzel', Georgia, serif;
			letter-spacing:.12em;
			text-transform:uppercase;
			font-weight:500;
			font-size:.95rem;
			line-height:1.15;
			white-space:nowrap;
		}
		.site-nav{
			display:flex;
			align-items:center;
			justify-content:center;
			gap:1.35rem;
			flex-wrap:wrap;
		}
		.site-nav a{
			color:rgba(255,255,255,.90);
			text-decoration:none;
			font-size:.78rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			font-weight:400;
			padding:.35rem .1rem;
		}
		.site-nav a:hover{ color:#fff; }
		.site-nav a.active{ color: rgba(172,148,84,.95); }
		.site-mainbar{
			width:100%;
			display:flex;
			align-items:center;
			justify-content:center;
			position:relative;
		}
		.site-nav-toggle{
			display:none;
			align-items:center;
			justify-content:center;
			width:30px;
			height:30px;
			padding:0;
			border:1px solid rgba(255,255,255,.24);
			border-radius:8px;
			background:rgba(0,0,0,.16);
			cursor:pointer;
			flex-shrink:0;
			transition: background 160ms ease, border-color 160ms ease;
		}
		.site-nav-toggle:hover{
			background:rgba(255,255,255,.10);
			border-color:rgba(255,255,255,.42);
		}
		.site-nav-toggle-bar{
			display:block;
			width:14px;
			height:1.5px;
			margin:2px 0;
			border-radius:999px;
			background:#fff;
			transition: transform 180ms ease, opacity 180ms ease;
		}
		.site-nav-toggle[aria-expanded="true"] .site-nav-toggle-bar:nth-child(1){
			transform:translateY(5.5px) rotate(45deg);
		}
		.site-nav-toggle[aria-expanded="true"] .site-nav-toggle-bar:nth-child(2){
			opacity:0;
		}
		.site-nav-toggle[aria-expanded="true"] .site-nav-toggle-bar:nth-child(3){
			transform:translateY(-5.5px) rotate(-45deg);
		}

		@media (max-width: 1024px){
			.site-nav-toggle{ display:inline-flex; flex-direction:column; }
			.site-toprow .spacer{ display:none; }
			.site-toprow-actions--with-admin{
				flex-direction:column;
				align-items:flex-end;
				gap:.2rem;
			}
			.site-toprow-actions--with-admin .site-toprow a.right{
				font-size:.6rem;
			}
			.site-dates{
				flex-direction:column;
				align-items:flex-start;
				gap:.08rem;
			}
			.site-date-sep{ display:none; }
			.site-date-line{
				font-size:.62rem;
				letter-spacing:.06em;
				white-space:normal;
			}
			.site-date-hijri{ font-size:.58rem; }
			.site-mainbar{
				width:100%;
				display:flex;
				justify-content:center;
				align-items:center;
			}
			.site-brand{ justify-content:center; }
			.site-brand .brand-text{
				font-size:clamp(.64rem, 2.2vw, .82rem);
				letter-spacing:.06em;
			}
			.site-brand .logo.has-image{ width:34px; height:34px; }
			.site-nav{
				display:none;
				width:100%;
				flex-direction:column;
				align-items:stretch;
				gap:0;
				padding:.35rem 0 .65rem;
				border-top:1px solid rgba(255,255,255,.12);
				background:transparent;
			}
			.site-nav.is-open{
				display:flex;
				background:#12100e;
			}
			.site-header.is-nav-open{
				background:#12100e;
				backdrop-filter:none;
				-webkit-backdrop-filter:none;
				border-bottom-color:rgba(255,255,255,.10);
			}
			.site-nav a{
				font-size:.78rem;
				letter-spacing:.12em;
				padding:.7rem .15rem;
				text-align:left;
				border-bottom:1px solid rgba(255,255,255,.08);
			}
			.site-nav a:last-child{ border-bottom:0; }
		}
		@media (max-width: 600px){
			.site-header{ padding:.85rem 0 .7rem; }
			.site-toprow{ font-size:.64rem; letter-spacing:.08em; gap:.5rem; }
			.site-admin-login{ font-size:.58rem; padding:.2rem .5rem; }
			.site-brand .logo{ width:30px; height:30px; }
			.site-brand .logo.has-image{ width:32px; height:32px; }
		}
		@media (max-width: 480px){
			.site-header{ padding:.7rem 0 .6rem; }
			.site-toprow-actions{ gap:.3rem; }
			.site-toprow a.right{ font-size:.58rem; }
			.site-brand{ gap:.3rem; }
			.site-brand .brand-text{
				font-size:clamp(.58rem, 2.6vw, .66rem);
				letter-spacing:.04em;
			}
		}

		/* (Front-end accordions removed; admin uses collapsible sections) */
	</style>
</head>
<body>
	<header class="site-header">
		<div class="container site-header-inner">
			<div class="site-toprow" aria-label="Info singkat">
				<div class="site-toprow-start">
					<button type="button" class="site-nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="site-primary-nav">
						<span class="site-nav-toggle-bar"></span>
						<span class="site-nav-toggle-bar"></span>
						<span class="site-nav-toggle-bar"></span>
					</button>
					<div class="site-dates">
						<span class="site-date-line">{{ $headerGregorianDate ?? now()->translatedFormat('D, d M Y') }}</span>
						@if(filled($headerIslamicDate ?? null))
							<span class="site-date-sep" aria-hidden="true">·</span>
							<span class="site-date-line site-date-hijri">{{ $headerIslamicDate }}</span>
						@endif
					</div>
				</div>
				<span class="spacer" aria-hidden="true"></span>
				<div class="site-toprow-actions{{ request()->routeIs('home') ? ' site-toprow-actions--with-admin' : '' }}">
					@if(filled($phoneTop ?? null))
						<a class="right" href="tel:{{ preg_replace('/\\s+/', '', (string) $phoneTop) }}">{{ $phoneTop }}</a>
					@endif
					@if(request()->routeIs('home'))
						<a
							class="site-admin-login"
							href="{{ route('admin.sign-in') }}"
							data-tooltip="Hanya admin yang dapat mengakses"
							aria-label="Sign in — hanya admin yang dapat mengakses"
						>Sign in</a>
					@endif
				</div>
			</div>
			<div class="site-mainbar">
				<a class="site-brand" href="{{ route('home') }}">
					<span class="logo{{ !empty($site?->logo_path) ? ' has-image' : '' }}" aria-hidden="true">
						@if(!empty($site?->logo_path))
							<img src="{{ \App\Support\CmsStorage::publicUrl($site->logo_path) }}" alt="">
						@endif
					</span>
					<span class="brand-text">{{ $site?->brand_primary ?? 'Masjid' }} {{ $site?->brand_secondary ?? 'Jami Arrahmah' }}</span>
				</a>
			</div>
			<nav class="site-nav" id="site-primary-nav" aria-label="Primary">
				@foreach(($site?->mainNavigationItems() ?? []) as $nav)
					<a href="{{ $nav['url'] }}" class="{{ !empty($nav['active']) ? 'active' : '' }}">{{ $nav['label'] }}</a>
				@endforeach
			</nav>
		</div>
	</header>

	<main>
		@yield('content')
	</main>

	@includeWhen(config('services.firebase.web_push_enabled'), 'partials.firebase')

	<footer class="site-footer">
		<div class="container site-footer-inner">
			<div class="site-footer-brand">
				<p class="name">{{ $mosqueName ?? 'Masjid' }}</p>
				<p class="tagline">{{ $footerTagline ?? '' }}</p>
			</div>
			<div class="site-footer-col">
				<p class="label">Menu</p>
				<ul class="site-footer-links">
					@foreach(($site?->mainNavigationItems() ?? []) as $nav)
						<li><a href="{{ $nav['url'] }}">{{ $nav['label'] }}</a></li>
					@endforeach
				</ul>
			</div>
			<div class="site-footer-col site-footer-contact">
				<p class="label">Kontak</p>
				<p>{{ $emailTop ?? '' }}</p>
				<p>{{ $phoneTop ?? '' }}</p>
				<p>{{ $addressShort ?? '' }}</p>
			</div>
		</div>
		<div class="container site-footer-bottom">
			<span>© {{ date('Y') }} {{ $mosqueName ?? 'Masjid' }}. Hak cipta dilindungi.</span>
			<span>{{ $addressShort ?? '' }}</span>
			@if(config('services.firebase.web_push_enabled'))
				<span style="flex:1 1 100%;text-align:center;margin-top:0.65rem;">
					<button type="button" data-masjid-push-subscribe class="btn btn-outline" style="font-size:0.78rem;padding:0.4rem 0.95rem;">
						Izinkan notifikasi
					</button>
				</span>
			@endif
		</div>
	</footer>

	<script>
		(function(){
			const header = document.querySelector('.site-header');
			if(!header) return;
			const onScroll = () => {
				header.classList.toggle('is-scrolled', window.scrollY > 12);
			};
			onScroll();
			window.addEventListener('scroll', onScroll, { passive: true });
		})();

		(function(){
			const header = document.querySelector('.site-header');
			const toggle = document.querySelector('.site-nav-toggle');
			const nav = document.getElementById('site-primary-nav');
			if(!toggle || !nav) return;

			const setOpen = (open) => {
				nav.classList.toggle('is-open', open);
				if(header) header.classList.toggle('is-nav-open', open);
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
			};

			toggle.addEventListener('click', function(){
				setOpen(!nav.classList.contains('is-open'));
			});

			nav.querySelectorAll('a').forEach(function(link){
				link.addEventListener('click', function(){
					setOpen(false);
				});
			});

			window.addEventListener('resize', function(){
				if(window.innerWidth > 1024) setOpen(false);
			});
		})();
	</script>
</body>
</html>
