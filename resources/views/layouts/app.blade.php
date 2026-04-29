<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title ?? 'Masjid' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
	<style>
		*, *::before, *::after {box-sizing: border-box;}
        :root { --primary:#ac9454; --primary-dark:#8f7a43; --accent:#ac9454; --text:#111827; --muted:#6b7280; --bg:#ffffff; --bg-soft:#fafafa; }
        html, body { margin:0; padding:0; font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif; color:var(--text); background:var(--bg); }
        h1, h2, h3, .display, .brand { font-family: 'Playfair Display', Georgia, 'Times New Roman', serif; }
		.container { width:100%; max-width:1200px; margin:0 auto; padding:0 3rem; }
        .btn { display:inline-block; padding:.50rem 1rem; background:var(--primary); color:#fff; text-decoration:none;  font-weight:400; transition:background .2s ease; font-size: 0.8rem}
		.btn:hover { background:var(--primary-dark); color: #fff}
		.btn-outline { background:transparent; border:2px solid var(--primary); color:var(--primary); }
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
		.topbar { background:#fff; border-bottom:1px solid #f0f0f0; }
		.topbar-inner { display:flex; align-items:center; justify-content:space-between; min-height:80px; padding: 1.3rem 0; }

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
		.schedule { display:flex; flex-direction:column; align-items:flex-end; gap:.4rem; color:var(--text); }
		.schedule .meta { color:var(--muted); font-size:.7rem; }
		.schedule .row { display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; }
		.schedule .pill { padding:.7rem .6rem; border:1px solid #e5e7eb; border-radius:999px; font-size:.7rem; background:#fff; }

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
		.footer { background:var(--bg-soft); border-top:1px solid #e5e7eb; padding:2rem 0; color:var(--muted); font-size:.9rem; }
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
		.btn-sm { padding:.4rem .6rem; font-size:.85rem; border-width:1px; }
	</style>
</head>
<body>
	<header class="topbar">
		<div class="container topbar-inner">
			<a href="{{ route('home') }}" class="brand">
    			<img src="{{ asset('img/logo1.png') }}" alt="Logo Masjid Jami Arrahmah" class="logo-image">
    			<span class="name">{{ $mosqueName ?? 'Masjid Jami Arrahmah' }}</span>
			</a>
			<div class="schedule">
				{{-- 
					Saya menampilkan tanggal saat ini dan alamat singkat.
					prayerTimesHeader: diharapkan array [label => time] yang disiapkan controller.
					Untuk tim: jika format berubah (mis. object), sesuaikan loop berikut.
				--}}
				<div class="meta">{{ $currentDate ?? now()->format('l, d M Y') }} • {{ $addressShort ?? 'Kota' }}</div>
				<div class="row">
					@foreach(($prayerTimesHeader ?? []) as $label => $time)
						<div class="pill">{{ strtoupper($label) }}: <strong>{{ $time }}</strong></div>
					@endforeach
				</div>
			</div>
		</div>
	</header>
    <nav class="nav">
        <div class="container nav-inner">
            <div class="flex items-center gap-3">
                <button class="menu-toggle" aria-label="Toggle Menu" onclick="document.getElementById('primary-menu').classList.toggle('show')">☰</button>
                <div id="primary-menu" class="menu">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
                    <a href="{{ route('activities') }}" class="{{ request()->routeIs('activities') ? 'active' : '' }}">Activities</a>
                    <a href="{{ route('arisma') }}" class="{{ request()->routeIs('arisma') ? 'active' : '' }}">Arisma</a>
                    <a href="{{ route('donation') }}" class="{{ request()->routeIs('donation') ? 'active' : '' }}">Donation</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                </div>
            </div>
            <div class="text-sm text-muted">
                <span style="color:#ffff">{{ $emailTop ?? 'info@masjid.local' }}</span>
                
                <span style="margin-left:1rem; color:#ffff">{{ $phoneTop ?? '+62 812-3456-7890' }}</span>
            </div>
        </div>
    </nav>

	<main>
		@yield('content')
	</main>

	@includeWhen(config('services.firebase.api_key'), 'partials.firebase')

	<footer class="footer">
		<div class="container flex items-center justify-between">
			<p class="m-0">© {{ date('Y') }} {{ $mosqueName ?? 'Masjid' }}. All rights reserved.</p>
			<div class="flex gap-3 text-sm">
				<span class="text-muted">{{ $addressShort ?? 'City, Country' }}</span>
			</div>
		</div>
	</footer>
</body>
</html>

