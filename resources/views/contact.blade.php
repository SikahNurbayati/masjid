@php($title = 'Contact')
@extends('layouts.app')

@section('content')
	@include('partials.page-hero', [
		'pageTitle' => 'Contact',
		'crumbCurrent' => 'Contact',
	])
	<section class="section contact-page">
		<div class="container">
			<div class="contact-head">
				<div>
					<div class="contact-kicker">Contact</div>
					<h1 class="contact-title">Kontak</h1>
					<p class="contact-sub">Silakan hubungi kami untuk pertanyaan, saran, atau kerja sama. Kami akan merespons secepatnya.</p>
				</div>
			</div>

			@if(session('contact_sent'))
				<div class="contact-alert" role="alert">Pesan Anda telah terkirim.</div>
			@endif

			@if(session('session_expired'))
				<div class="contact-alert contact-alert--error" role="alert">
					Sesi form sudah habis. Muat ulang halaman ini (Cmd+Shift+R), lalu kirim pesan lagi.
				</div>
			@endif

			@if($errors->any())
				<div class="contact-alert contact-alert--error" role="alert">
					Form belum lengkap. Periksa field yang ditandai merah di bawah.
				</div>
			@endif

			<div class="contact-grid">
				<div class="contact-side">
					<div class="contact-card">
						<div class="contact-card-head">
							<div class="contact-card-kicker">Info</div>
							<div class="contact-card-title">Informasi Kontak</div>
						</div>
						<div class="contact-list">
							<div class="contact-item">
								<div class="contact-item-k">Alamat</div>
								<div class="contact-item-v">{{ $address ?? '-' }}</div>
							</div>
							<div class="contact-item">
								<div class="contact-item-k">Telepon / WhatsApp</div>
								<div class="contact-item-v">{{ $phone ?? '-' }}</div>
							</div>
							<div class="contact-item">
								<div class="contact-item-k">Email</div>
								<div class="contact-item-v">{{ $email ?? '-' }}</div>
							</div>
						</div>
						<div class="contact-quick">
							<a class="btn btn-outline" href="mailto:{{ $email ?? '' }}">Email</a>
							<a class="btn" href="{{ $phone ? ('https://wa.me/' . preg_replace('/\\D+/', '', $phone)) : '#' }}">WhatsApp</a>
						</div>
					</div>
				</div>

				<div class="contact-card">
					<div class="contact-card-head">
						<div class="contact-card-kicker">Message</div>
						<div class="contact-card-title">Form Pesan</div>
					</div>
					<form action="/contact" method="post" class="contact-form">
						@csrf
						<div class="contact-form-grid">
							<div class="contact-field">
								<label>Nama</label>
								<input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autocomplete="name">
								@error('name')<div class="contact-err">{{ $message }}</div>@enderror
							</div>
							<div class="contact-field">
								<label>Email</label>
								<input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required autocomplete="email">
								@error('email')<div class="contact-err">{{ $message }}</div>@enderror
							</div>
							<div class="contact-field contact-field--full">
								<label>Pesan</label>
								<textarea name="message" rows="6" placeholder="Tulis pesan Anda..." required>{{ old('message') }}</textarea>
								@error('message')<div class="contact-err">{{ $message }}</div>@enderror
							</div>
						</div>
						<div class="contact-actions">
							<button class="btn" type="submit">Kirim pesan</button>
							<a class="btn btn-outline" href="{{ route('contact') }}">Reset</a>
						</div>
					</form>
				</div>
			</div>

			<div class="contact-map-full" aria-label="Peta lokasi masjid">
				<iframe
					src="{{ $mapUrl ?? 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed' }}"
					loading="lazy"
					title="Peta lokasi masjid"
				></iframe>
			</div>
		</div>
	</section>

	<style>
		.contact-page{ background:linear-gradient(180deg, #fff 0%, #fffbf5 45%, #fff 100%); }
		.contact-head{ margin-bottom:1.35rem; }
		.contact-kicker{ font-size:.72rem; letter-spacing:.18em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.45rem; }
		.contact-title{
			margin:0 0 .55rem;
			font-family:'Cinzel', Georgia, serif;
			font-weight:500;
			letter-spacing:.05em;
			text-transform:uppercase;
			font-size: clamp(2rem, 3vw, 2.6rem);
			line-height:1.15;
			color:#2e2720;
		}
		.contact-sub{ margin:0; color:rgba(46,39,32,.72); font-size:.95rem; line-height:1.8; max-width:70ch; }

		.contact-alert{
			margin:1rem 0 1.35rem;
			background:#f0fdf4;
			border:1px solid #dcfce7;
			color:#14532d;
			border-radius:16px;
			padding:.85rem 1rem;
			font-size:.9rem;
		}
		.contact-alert--error{
			background:#fef2f2;
			border-color:#fecaca;
			color:#991b1b;
		}

		.contact-grid{ display:grid; grid-template-columns: minmax(0, 1fr) minmax(0, 560px); gap:1.35rem; align-items:start; }
		.contact-side{ display:flex; flex-direction:column; gap:1.15rem; }

		.contact-card{
			background:#fff;
			border:1px solid rgba(17,24,39,.07);
			box-shadow: 0 12px 32px rgba(17,24,39,.06);
			border-radius:20px;
			padding:1.35rem 1.35rem 1.2rem;
		}
		.contact-card-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.05rem; }
		.contact-card-kicker{ font-size:.72rem; letter-spacing:.16em; text-transform:uppercase; color:rgba(46,39,32,.58); font-weight:500; margin-bottom:.25rem; }
		.contact-card-title{ font-family:'Playfair Display', Georgia, serif; font-weight:600; color:#2e2720; font-size:1.08rem; line-height:1.3; }

		.contact-list{ display:flex; flex-direction:column; gap:.9rem; }
		.contact-item{ padding-bottom:.9rem; border-bottom:1px solid rgba(17,24,39,.06); }
		.contact-item:last-child{ border-bottom:0; padding-bottom:0; }
		.contact-item-k{ font-size:.7rem; letter-spacing:.14em; text-transform:uppercase; color:rgba(46,39,32,.58); margin-bottom:.25rem; font-weight:500; }
		.contact-item-v{ color:rgba(46,39,32,.82); font-size:.92rem; line-height:1.6; font-weight:400; }

		.contact-quick{ margin-top:1.15rem; display:flex; flex-wrap:wrap; gap:.65rem; align-items:center; }
		.contact-quick .btn,
		.contact-actions .btn{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			min-height:2.35rem;
			padding:.55rem 1.15rem;
			font-size:.84rem;
			font-weight:500;
			line-height:1;
			box-shadow:none;
			text-decoration:none;
			border-radius:999px;
		}
		.contact-quick .btn{ padding:.55rem 1.05rem; font-size:.82rem; }
		.contact-quick .btn-outline,
		.contact-actions .btn-outline{
			border:1.5px solid var(--primary);
			background:transparent;
			color:var(--primary);
		}
		.contact-actions button.btn{
			border:none;
			appearance:none;
			-webkit-appearance:none;
			cursor:pointer;
			font-family:inherit;
		}
		.contact-actions .btn:focus,
		.contact-actions .btn:focus-visible,
		.contact-quick .btn:focus,
		.contact-quick .btn:focus-visible{
			outline:2px solid rgba(172,148,84,.45);
			outline-offset:2px;
		}

		.contact-map-full{
			margin-top:1.35rem;
			height:50vh;
			border-radius:22px;
			overflow:hidden;
			border:1px solid rgba(17,24,39,.08);
			background:#e8eef5;
			box-shadow: 0 18px 50px rgba(17,24,39,.08);
		}
		.contact-map-full iframe{ width:100%; height:100%; border:0; display:block; }

		.contact-form{ margin-top:.15rem; padding-top:1.1rem; border-top:1px solid rgba(17,24,39,.06); }
		.contact-form-grid{ display:grid; grid-template-columns:1fr 1fr; gap:1.05rem 1.1rem; }
		.contact-field--full{ grid-column: 1 / -1; }
		.contact-field label{
			display:block;
			font-size:.66rem;
			letter-spacing:.12em;
			text-transform:uppercase;
			color:rgba(46,39,32,.58);
			margin-bottom:.45rem;
			font-weight:500;
		}
		.contact-field input,
		.contact-field textarea{
			width:100%;
			padding:.75rem .9rem;
			border:1px solid rgba(17,24,39,.09);
			border-radius:16px;
			background:#fff;
			outline:none;
			font-size:.9rem;
			line-height:1.7;
			transition: border-color 160ms ease, box-shadow 160ms ease;
		}
		.contact-field textarea{ resize:vertical; min-height: 160px; }
		.contact-field input:focus,
		.contact-field textarea:focus{
			border-color: rgba(172,148,84,.48);
			box-shadow: 0 0 0 4px rgba(172,148,84,.12);
		}
		.contact-err{ margin-top:.35rem; font-size:.82rem; color:#b91c1c; }
		.contact-actions{ margin-top:1.25rem; display:flex; gap:.75rem; flex-wrap:wrap; align-items:center; }

		@media (max-width: 1000px){
			.contact-grid{ grid-template-columns: 1fr; }
			.contact-side{ order:2; }
		}
		@media (max-width: 700px){
			.contact-form-grid{ grid-template-columns: 1fr; }
			.contact-map-full{ border-radius:18px; }
		}
	</style>
@endsection

