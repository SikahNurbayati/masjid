@php($title = 'Donation')
@extends('layouts.app')

@section('content')
	@php($cats = [
		['key' => 'infaq', 'title' => 'Infaq', 'desc' => 'Dukungan operasional masjid dan layanan jamaah.'],
		['key' => 'construction', 'title' => 'Pembangunan', 'desc' => 'Perbaikan & pengembangan fasilitas masjid.'],
		['key' => 'orphans', 'title' => 'Sedekah Yatim', 'desc' => 'Program santunan dan pembinaan anak yatim.'],
	])
	<section class="don2-page">
		<div class="container">
			@if(session('status'))
				<div class="don2-alert" role="alert">{{ session('status') }}</div>
			@endif

			<div class="don2-split">
				<div class="don2-left">
					<div class="don2-art" aria-hidden="true"></div>
					<div class="don2-left-inner">
						<div class="don2-kicker">About Our Donation</div>
						<h1 class="don2-title">Mari Berbagi untuk Kemaslahatan</h1>
						<p class="don2-lead">
							Donasi Anda membantu operasional masjid, pembangunan fasilitas, dan program sosial.
							Kami berkomitmen untuk pencatatan yang rapi dan transparan.
						</p>
						<div class="don2-mini">
							<div class="don2-mini-item">
								<div class="don2-mini-k">Pembayaran</div>
								<div class="don2-mini-v">Transfer bank / QRIS</div>
							</div>
							<div class="don2-mini-item">
								<div class="don2-mini-k">Konfirmasi</div>
								<div class="don2-mini-v">Upload bukti transfer</div>
							</div>
						</div>
					</div>
				</div>

				<div class="don2-right">
					<div class="don2-panel">
						<div class="don2-panel-head">
							<div class="don2-panel-kicker">Donation Form</div>
							<div class="don2-panel-title">Form Donasi</div>
						</div>

						<div class="don2-cats">
							@foreach($cats as $cat)
								@php($key = $cat['key'])
								<button type="button" class="don2-cat" data-cat="{{ $key }}" onclick="selectCategory('{{ $key }}')" aria-label="Pilih {{ $cat['title'] }}">
									<span class="don2-cat-title">{{ $cat['title'] }}</span>
									<span class="don2-cat-meta">{{ $progress[$key]['percent'] ?? 0 }}%</span>
								</button>
							@endforeach
						</div>

						<div class="don2-progress" id="don2-progress">
							<div class="don2-progress-top">
								<div class="don2-progress-label" id="don2-progress-label">Infaq</div>
								<div class="don2-progress-value" id="don2-progress-value">{{ $progress['infaq']['total'] ?? 'Rp 0' }}</div>
							</div>
							<div class="don2-bar"><span id="don2-progress-bar" style="width: {{ $progress['infaq']['percent'] ?? 0 }}%"></span></div>
							<div class="don2-progress-foot" id="don2-progress-foot">Donatur: <strong>{{ $progress['infaq']['donors'] ?? 0 }}</strong></div>
						</div>

						<form action="{{ route('donation') }}" method="post" enctype="multipart/form-data" class="don2-form">
							@csrf
							<div class="don2-grid">
								<div class="don2-field">
									<label>Nama Lengkap</label>
									<input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nama lengkap">
									@error('full_name')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Nomor HP</label>
									<input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
									@error('phone')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field don2-field--full">
									<label>Alamat</label>
									<input type="text" name="address" value="{{ old('address') }}" placeholder="Opsional">
									@error('address')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Kategori</label>
									<select name="category" id="donation-category">
										<option value="infaq" {{ old('category')==='infaq'?'selected':'' }}>Infaq</option>
										<option value="construction" {{ old('category')==='construction'?'selected':'' }}>Pembangunan</option>
										<option value="orphans" {{ old('category')==='orphans'?'selected':'' }}>Sedekah Yatim</option>
									</select>
									@error('category')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Metode Pembayaran</label>
									<select name="payment_method" id="payment_method">
										@foreach(($paymentMethods ?? []) as $pm)
											<option value="{{ $pm['key'] }}" {{ old('payment_method')===$pm['key']?'selected':'' }}>{{ $pm['label'] }}</option>
										@endforeach
									</select>
									@error('payment_method')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field don2-field--full">
									<label>Bukti Transfer</label>
									<input type="file" name="receipt">
									@error('receipt')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
							</div>
							<div class="don2-actions">
								<button class="btn" type="submit">Kirim</button>
								<a href="{{ route('donation') }}" class="btn btn-outline">Reset</a>
							</div>
						</form>

						<div class="don2-pay">
							<div class="don2-pay-head">
								<div class="don2-pay-kicker">Payment</div>
								<div class="don2-pay-title">Metode Pembayaran</div>
							</div>
							<div class="don2-pay-list">
								@foreach(($paymentMethods ?? []) as $pm)
									<div class="don2-pay-item">
										<div>
											<div class="don2-pay-label">{{ $pm['label'] }}</div>
											<div class="don2-pay-sub">{{ $pm['account'] }}</div>
										</div>
										<button type="button" class="don2-copy" onclick="copyText('{{ $pm['label'] }}')">Copy</button>
									</div>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<style>
		.don2-page{ background:#fbf3e1; padding: 3.25rem 0; }
		.don2-alert{
			margin-bottom:1.25rem;
			background:#f0fdf4;
			border:1px solid #dcfce7;
			color:#14532d;
			border-radius:14px;
			padding:.85rem 1rem;
		}

		.don2-split{
			display:grid;
			grid-template-columns: minmax(0, 1fr) minmax(0, 520px);
			gap:2.25rem;
			align-items:start;
		}
		.don2-left{
			position:relative;
			background:#fbf3e1;
			border-radius:18px;
			padding: 3rem 2.5rem;
			min-height: 520px;
			overflow:hidden;
		}
		.don2-art{
			position:absolute;
			left:-80px;
			top:50%;
			transform: translateY(-50%);
			width:420px;
			height:420px;
			background:
				radial-gradient(circle at 50% 50%, rgba(172,148,84,.16), rgba(172,148,84,0) 60%),
				radial-gradient(circle at 52% 48%, rgba(172,148,84,.10), rgba(172,148,84,0) 62%);
			filter: blur(.2px);
			opacity:.9;
			pointer-events:none;
		}
		.don2-left-inner{ position:relative; max-width: 520px; }
		.don2-kicker{
			font-size:.78rem;
			letter-spacing:.16em;
			text-transform:uppercase;
			color:rgba(46,39,32,.65);
			margin-bottom:.9rem;
		}
		.don2-title{
			margin:0 0 1rem;
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-weight:700;
			font-size: clamp(2rem, 3.2vw, 2.75rem);
			line-height:1.15;
			color:#2e2720;
		}
		.don2-lead{
			margin:0 0 1.35rem;
			color:rgba(46,39,32,.72);
			font-size:.92rem;
			line-height:1.9;
			max-width: 62ch;
		}
		.don2-mini{ display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-top:2.25rem; }
		.don2-mini-k{ font-size:.72rem; letter-spacing:.12em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.35rem; }
		.don2-mini-v{ font-size:.9rem; color:rgba(46,39,32,.86); }

		.don2-right{ min-width:0; }
		.don2-panel{
			background:#fff;
			border-radius:18px;
			box-shadow: 0 18px 52px rgba(0,0,0,.10);
			padding: 1.65rem 1.65rem 1.55rem;
			border:1px solid rgba(17,24,39,.06);
		}
		.don2-panel-kicker{
			font-size:.78rem;
			letter-spacing:.16em;
			text-transform:uppercase;
			color:rgba(46,39,32,.62);
			margin-bottom:.4rem;
		}
		.don2-panel-title{
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-weight:700;
			font-size:1.2rem;
			color:#2e2720;
			margin-bottom:1.1rem;
		}

		.don2-cats{ display:flex; gap:.5rem; flex-wrap:wrap; margin-bottom:1rem; }
		.don2-cat{
			border:1px solid rgba(172,148,84,.20);
			background:#fff;
			border-radius:999px;
			padding:.45rem .7rem;
			cursor:pointer;
			display:inline-flex;
			gap:.6rem;
			align-items:center;
			font-size:.86rem;
			color:#2e2720;
			transition: background 160ms ease, border-color 160ms ease;
		}
		.don2-cat-title{ font-weight:500; }
		.don2-cat-meta{ color:rgba(46,39,32,.60); font-size:.82rem; }
		.don2-cat.active{ background:rgba(172,148,84,.14); border-color:rgba(172,148,84,.40); }

		.don2-progress{ background:#fffaf0; border:1px solid rgba(172,148,84,.16); border-radius:14px; padding:1rem 1rem .95rem; margin-bottom:1.25rem; }
		.don2-progress-top{ display:flex; align-items:baseline; justify-content:space-between; gap:1rem; margin-bottom:.5rem; }
		.don2-progress-label{ font-weight:600; color:#2e2720; font-size:.9rem; }
		.don2-progress-value{ font-weight:700; color:#2e2720; font-size:.9rem; }
		.don2-bar{ height:8px; background:rgba(17,24,39,.08); border-radius:999px; overflow:hidden; }
		.don2-bar > span{ display:block; height:100%; background:linear-gradient(90deg, var(--primary), var(--primary-dark)); border-radius:999px; }
		.don2-progress-foot{ margin-top:.6rem; font-size:.84rem; color:rgba(46,39,32,.72); line-height:1.7; }

		.don2-form{ margin-top:.25rem; }
		.don2-grid{
			display:grid;
			grid-template-columns:1fr 1fr;
			gap: .95rem 1.05rem;
			align-items:start;
		}
		.don2-field--full{ grid-column: 1 / -1; }
		.don2-field{ min-width:0; }
		.don2-field label{
			display:block;
			font-size:.68rem;
			letter-spacing:.12em;
			text-transform:uppercase;
			color:rgba(46,39,32,.60);
			margin-bottom:.45rem;
			line-height:1.5;
		}
		.don2-field input, .don2-field select{
			width:100%;
			padding:.7rem .85rem;
			border:1px solid rgba(17,24,39,.10);
			border-radius:16px;
			background:#fff;
			outline:none;
			font-size:.88rem;
			line-height:1.6;
			min-height:44px;
			transition: border-color 160ms ease, box-shadow 160ms ease;
		}
		.don2-field input[type="file"]{
			padding:.55rem .75rem;
			min-height:auto;
			border-radius:14px;
			background:#fff;
		}
		.don2-field input:focus, .don2-field select:focus{
			border-color: rgba(172,148,84,.48);
			box-shadow: 0 0 0 4px rgba(172,148,84,.12);
		}
		.don2-err{ margin-top:.35rem; font-size:.82rem; color:#b91c1c; }
		.don2-actions{ margin-top:1.25rem; display:flex; gap:.75rem; flex-wrap:wrap; align-items:center; }
		.don2-actions .btn{ padding:.55rem 1.05rem; font-size:.82rem; }
		.don2-actions .btn.btn-outline{ border-width:1px; }

		.don2-pay{ margin-top:1.6rem; padding-top:1.2rem; border-top:1px solid rgba(17,24,39,.06); }
		.don2-pay-kicker{
			font-size:.72rem;
			letter-spacing:.12em;
			text-transform:uppercase;
			color:rgba(46,39,32,.60);
			margin-bottom:.25rem;
		}
		.don2-pay-title{
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-weight:700;
			font-size:.98rem;
			color:#2e2720;
			margin-bottom:.75rem;
		}
		.don2-pay-list{ display:flex; flex-direction:column; gap:.6rem; }
		.don2-pay-item{
			display:flex;
			align-items:flex-start;
			justify-content:space-between;
			gap:1rem;
			padding:.7rem .8rem;
			border-radius:12px;
			border:1px solid rgba(17,24,39,.06);
			background:#fff;
		}
		.don2-pay-label{ font-size:.92rem; font-weight:600; color:#2e2720; }
		.don2-pay-sub{ font-size:.84rem; color:rgba(46,39,32,.70); margin-top:.2rem; }
		.don2-copy{
			border:1px solid rgba(172,148,84,.22);
			background:rgba(172,148,84,.14);
			color:var(--primary-dark);
			border-radius:999px;
			padding:.3rem .6rem;
			cursor:pointer;
			font-weight:600;
			font-size:.84rem;
		}
		.don2-copy:hover{ background:rgba(172,148,84,.20); }

		@media (max-width: 1000px){
			.don2-split{ grid-template-columns: 1fr; }
			.don2-left{ min-height: auto; padding: 2.25rem 1.5rem; }
			.don2-mini{ grid-template-columns: 1fr; margin-top:1.5rem; }
		}
		@media (max-width: 700px){
			.don2-page{ padding: 2.25rem 0; }
			.don2-panel{ padding: 1.25rem 1.1rem 1.1rem; }
			.don2-grid{ grid-template-columns: 1fr; }
		}
	</style>

	<script>
		function selectCategory(key){
			const select = document.getElementById('donation-category');
			if(select) select.value = key;

			document.querySelectorAll('.don2-cat').forEach((el) => {
				el.classList.toggle('active', el.getAttribute('data-cat') === key);
			});

			const progress = @json($progress ?? []);
			const mapTitle = { infaq:'Infaq', construction:'Pembangunan', orphans:'Sedekah Yatim' };
			const label = document.getElementById('don2-progress-label');
			const value = document.getElementById('don2-progress-value');
			const bar = document.getElementById('don2-progress-bar');
			const foot = document.getElementById('don2-progress-foot');

			if(progress && progress[key]){
				label && (label.textContent = mapTitle[key] || key);
				value && (value.textContent = progress[key].total || 'Rp 0');
				bar && (bar.style.width = (progress[key].percent || 0) + '%');
				foot && (foot.innerHTML = 'Donatur: <strong>' + (progress[key].donors || 0) + '</strong>');
			}
		}

		async function copyText(text){
			try{
				await navigator.clipboard.writeText(text);
			}catch(e){
				// fallback
				const t = document.createElement('textarea');
				t.value = text;
				document.body.appendChild(t);
				t.select();
				document.execCommand('copy');
				document.body.removeChild(t);
			}
		}

		(function init(){
			const initial = document.getElementById('donation-category')?.value || 'infaq';
			selectCategory(initial);
		})();
	</script>
@endsection

