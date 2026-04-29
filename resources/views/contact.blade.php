@php($title = 'Contact')
@extends('layouts.app')

@section('content')
	<section class="section">
		<div class="container">
			<h1 class="text-3xl mb-3">Kontak</h1>
			@if(session('status'))
				<div class="card" style="border-color:#dcfce7; background:#f0fdf4" role="alert">{{ session('status') }}</div>
			@endif
			<div class="grid" style="grid-template-columns:1fr 1fr; gap:2rem">
				<div class="card">
					<div class="card-header">Informasi Kontak</div>
					<p class="text-sm text-muted m-0">Alamat: <strong>{{ $address ?? '-' }}</strong></p>
					<p class="text-sm text-muted m-0">Telepon/WhatsApp: <strong>{{ $phone ?? '-' }}</strong></p>
					<p class="text-sm text-muted m-0">Email: <strong>{{ $email ?? '-' }}</strong></p>
				</div>
				<div class="card">
					<div class="card-header">Form Pesan</div>
					<form action="{{ route('contact') }}" method="post">
						@csrf
						<div class="grid" style="grid-template-columns:1fr 1fr; gap:1rem">
							<div>
								<label class="text-sm text-muted">Nama</label>
							<input type="text" name="name" value="{{ old('name') }}" style="width:100%; padding:.75rem; border:1px solid #e5e7eb; border-radius:.5rem">
							@error('name')<div class="text-sm" style="color:#b91c1c">{{ $message }}</div>@enderror
							</div>
							<div>
								<label class="text-sm text-muted">Email</label>
							<input type="email" name="email" value="{{ old('email') }}" style="width:100%; padding:.75rem; border:1px solid #e5e7eb; border-radius:.5rem">
							@error('email')<div class="text-sm" style="color:#b91c1c">{{ $message }}</div>@enderror
							</div>
							<div style="grid-column:1/-1">
								<label class="text-sm text-muted">Pesan</label>
							<textarea name="message" rows="5" style="width:100%; padding:.75rem; border:1px solid #e5e7eb; border-radius:.5rem">{{ old('message') }}</textarea>
							@error('message')<div class="text-sm" style="color:#b91c1c">{{ $message }}</div>@enderror
							</div>
						</div>
						<div class="mt-3">
							<button class="btn" type="submit">Kirim</button>
						</div>
					</form>
				</div>
			</div>
			<div class="card mt-4">
				<div class="card-header">Peta Lokasi</div>
				<div style="position:relative; padding-top:56.25%; border-radius:.5rem; overflow:hidden">
					<iframe src="{{ $mapUrl ?? 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed' }}" loading="lazy" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0"></iframe>
				</div>
			</div>
		</div>
	</section>
@endsection

