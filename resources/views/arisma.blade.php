@php($title = 'Arisma')
@extends('layouts.app')

@section('content')
	@include('partials.page-hero', [
		'pageTitle' => 'Arisma',
		'crumbCurrent' => 'Arisma',
	])
	<section class="section">
		<div class="container">
			<h1 class="text-3xl mb-3">Arisma (Remaja Masjid)</h1>
			<p class="text-muted mb-4">{{ $intro ?? 'Informasi, program, dan kontak Remaja Masjid.' }}</p>
			<div class="grid" style="grid-template-columns:2fr 1fr; gap:2rem">
				<div class="card">
					<div class="card-header">Program Kegiatan</div>
					<ul class="text-sm text-muted m-0">
						@foreach(($programs ?? []) as $prog)
							<li class="mb-2">• {{ $prog }}</li>
						@endforeach
					</ul>
				</div>
				<div class="card">
					<div class="card-header">Kontak</div>
					<p class="text-sm text-muted m-0">WhatsApp: <strong>{{ $contactWa ?? ($arismaContactWa ?? '-') }}</strong></p>
					<p class="text-sm text-muted m-0">Email: <strong>{{ $contactEmail ?? ($arismaContactEmail ?? '-') }}</strong></p>
				</div>
			</div>
		</div>
	</section>
@endsection

