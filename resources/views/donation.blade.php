@php($title = $pageTitle ?? 'Donasi')
@extends('layouts.app')

@section('content')
	@include('partials.page-hero', [
		'pageTitle' => $pageTitle ?? 'Donasi',
		'crumbCurrent' => $pageTitle ?? 'Donasi',
	])
	@php($cats = $categories ?? [])
	<section class="don2-page">
		<div class="container">
			@if(session('status'))
				<div class="don2-alert" role="alert">{{ session('status') }}</div>
			@endif
			@if($errors->any())
				<div class="don2-alert don2-alert--error" role="alert">
					<strong>Form belum lengkap.</strong>
					<ul class="don2-alert-list">
						@foreach($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<div class="don2-stack">
				<div class="don2-intro">
					<div class="don2-art" aria-hidden="true"></div>
					<div class="don2-intro-inner">
						<div class="don2-kicker">{{ $introKicker ?? 'About Our Donation' }}</div>
						<h1 class="don2-title">{{ $introTitle ?? 'Mari Berbagi untuk Kemaslahatan' }}</h1>
						<p class="don2-lead">
							{{ $introLead ?? 'Donasi Anda membantu operasional masjid, pembangunan fasilitas, dan program sosial. Kami berkomitmen untuk pencatatan yang rapi dan transparan.' }}
						</p>
						<div class="don2-mini">
							<div class="don2-mini-item">
								<div class="don2-mini-k">{{ $introMiniPaymentLabel ?? 'Pembayaran' }}</div>
								<div class="don2-mini-v">{{ $introMiniPaymentValue ?? 'Transfer bank / QRIS' }}</div>
							</div>
							<div class="don2-mini-item">
								<div class="don2-mini-k">{{ $introMiniConfirmLabel ?? 'Konfirmasi' }}</div>
								<div class="don2-mini-v">{{ $introMiniConfirmValue ?? 'Upload bukti transfer' }}</div>
							</div>
						</div>
					</div>
				</div>

				<div class="don2-main">
					<div class="don2-panel">
						<div class="don2-panel-head">
							<div class="don2-panel-kicker">{{ $formKicker ?? 'Donation Form' }}</div>
							<div class="don2-panel-title">{{ $formTitle ?? 'Form Donasi' }}</div>
						</div>

						<div class="don2-cats">
							@foreach($cats as $cat)
								@php($key = $cat['key'])
								<button type="button" class="don2-cat" data-cat="{{ $key }}" onclick="selectCategory('{{ $key }}')" aria-label="Pilih {{ $cat['title'] }}">
									<span class="don2-cat-title">{{ $cat['title'] }}</span>
									<span class="don2-cat-meta">{{ \App\Support\DonationTotals::formatPercentId((float) ($progress[$key]['percent'] ?? 0)) }}%</span>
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

						<form action="{{ route('donation.store') }}" method="post" enctype="multipart/form-data" class="don2-form">
							@csrf
							<div class="don2-grid">
								<div class="don2-field">
									<label>Nama Lengkap</label>
									<input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nama lengkap" required>
									@error('full_name')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Nomor HP</label>
									<input type="text" name="phone" value="{{ old('phone') }}">
									@error('phone')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field don2-field--full">
									<label>Alamat</label>
									<input type="text" name="address" value="{{ old('address') }}">
									@error('address')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Jumlah donasi (Rp)</label>
									<input type="text" name="amount" id="donation-amount" value="{{ old('amount') }}" inputmode="numeric" autocomplete="off" placeholder="Contoh: 100.000" required>
									@error('amount')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Kategori</label>
									<select name="category" id="donation-category" required>
										@foreach($cats as $cat)
											@php($catKey = $cat['key'] ?? '')
											<option value="{{ $catKey }}" @selected(old('category', $cats[0]['key'] ?? '') === $catKey)>{{ $cat['title'] ?? $catKey }}</option>
										@endforeach
									</select>
									@error('category')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field">
									<label>Metode Pembayaran</label>
									<select name="payment_method" id="payment_method" required>
										@foreach(($paymentMethods ?? []) as $pm)
											<option value="{{ $pm['key'] }}" {{ old('payment_method')===$pm['key']?'selected':'' }}>{{ $pm['label'] }}</option>
										@endforeach
									</select>
									@error('payment_method')<div class="don2-err">{{ $message }}</div>@enderror
								</div>
								<div class="don2-field don2-field--full">
									<label for="donation-receipt">Bukti Transfer <span class="don2-req">*</span></label>
									<label class="don2-file @error('receipt') is-invalid @enderror" for="donation-receipt" id="donation-receipt-wrap">
										<span class="don2-file-btn">Pilih berkas</span>
										<span class="don2-file-name" id="donation-receipt-name">Belum ada file dipilih</span>
										<input type="file" name="receipt" id="donation-receipt" class="don2-file-input" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required>
									</label>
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
								<div class="don2-pay-kicker">{{ $paymentSectionKicker ?? 'Payment' }}</div>
								<div class="don2-pay-title">{{ $paymentSectionTitle ?? 'Metode Pembayaran' }}</div>
							</div>
							<div class="don2-pay-list">
								@foreach(($paymentMethods ?? []) as $pm)
									@php($payLabel = (string) ($pm['label'] ?? ''))
									@php($accountToCopy = str_contains($payLabel, ' - ') ? trim(\Illuminate\Support\Str::afterLast($payLabel, ' - ')) : '')
									<div class="don2-pay-item">
										<div>
											<div class="don2-pay-label">{{ $pm['label'] }}</div>
											<div class="don2-pay-sub">{{ $pm['account'] }}</div>
										</div>
										<button
											type="button"
											class="don2-copy"
											data-copy="{{ $accountToCopy }}"
											onclick="copyAccountNumber(this)"
											@disabled($accountToCopy === '')
										>Copy</button>
									</div>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<div id="don2-toast" class="don2-toast" role="status" aria-live="polite" hidden></div>

	<style>
		.don2-page{
			background:#fbf3e1;
			padding:3.25rem 0;
			overflow-x:clip;
		}
		.don2-alert{
			margin-bottom:1.25rem;
			background:#f0fdf4;
			border:1px solid #dcfce7;
			color:#14532d;
			border-radius:14px;
			padding:.85rem 1rem;
		}
		.don2-alert--error{
			background:#fef2f2;
			border-color:#fecaca;
			color:#991b1b;
		}
		.don2-alert-list{
			margin:.45rem 0 0;
			padding-left:1.1rem;
		}
		.don2-alert-list li{ margin:.15rem 0; }
		.don2-file.is-invalid{
			border-color:#f87171;
			background:#fff1f2;
		}

		.don2-stack{
			display:flex;
			flex-direction:column;
			gap:1.35rem;
			max-width:760px;
			width:100%;
			margin:0 auto;
			min-width:0;
		}
		.don2-intro{
			position:relative;
			text-align:center;
			padding:.25rem 0 .35rem;
			overflow:hidden;
		}
		.don2-art{
			position:absolute;
			left:50%;
			top:50%;
			transform: translate(-50%, -50%);
			width:min(360px, 90vw);
			height:min(360px, 90vw);
			background:
				radial-gradient(circle at 50% 50%, rgba(172,148,84,.14), rgba(172,148,84,0) 60%),
				radial-gradient(circle at 52% 48%, rgba(172,148,84,.08), rgba(172,148,84,0) 62%);
			filter: blur(.2px);
			opacity:.75;
			pointer-events:none;
		}
		.don2-intro-inner{ position:relative; max-width:640px; margin:0 auto; }
		.don2-kicker{
			font-size:.72rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			color:rgba(46,39,32,.65);
			margin-bottom:.55rem;
		}
		.don2-title{
			margin:0 0 .75rem;
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-weight:700;
			font-size: clamp(1.75rem, 4vw, 2.35rem);
			line-height:1.18;
			color:#2e2720;
		}
		.don2-lead{
			margin:0 auto 1rem;
			color:rgba(46,39,32,.72);
			font-size:.9rem;
			line-height:1.75;
			max-width:58ch;
		}
		.don2-mini{
			display:grid;
			grid-template-columns:1fr 1fr;
			gap:.85rem 1.25rem;
			margin:0 auto;
			max-width:420px;
		}
		.don2-mini-k{ font-size:.68rem; letter-spacing:.1em; text-transform:uppercase; color:rgba(46,39,32,.62); margin-bottom:.25rem; }
		.don2-mini-v{ font-size:.86rem; color:rgba(46,39,32,.86); }

		.don2-main{ min-width:0; width:100%; }
		.don2-panel{
			background:#fff;
			border-radius:16px;
			box-shadow: 0 14px 40px rgba(17,24,39,.08);
			padding: 1.25rem 1.25rem 1.15rem;
			border:1px solid rgba(17,24,39,.07);
		}
		.don2-panel-head{ margin-bottom:.65rem; }
		.don2-panel-kicker{
			font-size:.72rem;
			letter-spacing:.14em;
			text-transform:uppercase;
			color:rgba(46,39,32,.62);
			margin-bottom:.25rem;
		}
		.don2-panel-title{
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-weight:600;
			font-size:1.05rem;
			color:#2e2720;
			margin-bottom:.75rem;
		}

		/* tiga kategori satu baris di layout lebar penuh */
		.don2-cats{
			display:grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap:.45rem;
			margin-bottom:.85rem;
		}
		.don2-cat{
			border:1px solid rgba(172,148,84,.22);
			background:#fff;
			border-radius:999px;
			padding:.38rem .65rem;
			cursor:pointer;
			display:inline-flex;
			gap:.6rem;
			align-items:center;
			justify-content:center;
			width:100%;
			min-width:0;
			font-size:.86rem;
			color:#2e2720;
			transition: background 160ms ease, border-color 160ms ease;
		}
		.don2-cat-title{ font-weight:500; }
		.don2-cat-meta{ color:rgba(46,39,32,.60); font-size:.82rem; }
		.don2-cat.active{ background:rgba(172,148,84,.14); border-color:rgba(172,148,84,.40); }

		.don2-progress{ background:#fffaf0; border:1px solid rgba(172,148,84,.16); border-radius:14px; padding:.8rem .85rem .75rem; margin-bottom:.95rem; }
		.don2-progress-top{ display:flex; align-items:baseline; justify-content:space-between; gap:.75rem; margin-bottom:.4rem; }
		.don2-progress-label{ font-weight:500; color:#2e2720; font-size:.86rem; }
		.don2-progress-value{ font-weight:600; color:#2e2720; font-size:.86rem; }
		.don2-bar{ height:7px; background:rgba(17,24,39,.08); border-radius:999px; overflow:hidden; }
		.don2-progress-foot{ margin-top:.45rem; font-size:.8rem; color:rgba(46,39,32,.72); line-height:1.5; }

		.don2-form{ margin-top:0; padding-top:.95rem; border-top:1px solid rgba(17,24,39,.06); }
		.don2-grid{
			display:grid;
			grid-template-columns:1fr 1fr;
			gap: .7rem .8rem;
			align-items:start;
		}
		.don2-field--full{ grid-column: 1 / -1; }
		.don2-field{ min-width:0; }
		.don2-bar > span{ display:block; height:100%; background:linear-gradient(90deg, var(--primary), var(--primary-dark)); border-radius:999px; }
		.don2-field label{
			display:block;
			font-size:.64rem;
			letter-spacing:.1em;
			text-transform:uppercase;
			color:rgba(46,39,32,.60);
			margin-bottom:.3rem;
			line-height:1.4;
		}
		.don2-field input:not([type="file"]), .don2-field select{
			width:100%;
			padding:.58rem .75rem;
			border:1px solid rgba(17,24,39,.09);
			border-radius:12px;
			background:#fff;
			outline:none;
			font-size:.86rem;
			line-height:1.45;
			min-height:40px;
			transition: border-color 160ms ease, box-shadow 160ms ease;
		}
		.don2-field select{
			-webkit-appearance:none;
			-moz-appearance:none;
			appearance:none;
			padding-right:2.65rem; /* ruang untuk icon dropdown */
			background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M7 10l5 5 5-5' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
			background-repeat:no-repeat;
			background-position:right 1rem center; /* biar tidak mepet kanan */
			background-size:16px 16px;
		}
		.don2-field input[type="file"]{
			padding:0;
			min-height:auto;
			border:none;
			background:transparent;
		}
		.don2-file{
			position:relative;
			display:flex;
			align-items:center;
			gap:.5rem;
			flex-wrap:wrap;
			padding:.4rem .55rem;
			border:1px dashed rgba(172,148,84,.34);
			border-radius:12px;
			background:rgba(255,250,240,.55);
			cursor:pointer;
			overflow:hidden;
			transition:border-color 160ms ease, background 160ms ease;
		}
		.don2-file:hover{
			border-color:rgba(172,148,84,.48);
			background:rgba(255,250,240,.85);
		}
		.don2-file-input{
			position:absolute;
			inset:0;
			width:100%;
			height:100%;
			opacity:0;
			cursor:pointer;
		}
		.don2-file-btn{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			padding:.32rem .65rem;
			border-radius:999px;
			background:rgba(172,148,84,.16);
			color:#2e2720;
			font-size:.7rem;
			font-weight:500;
			line-height:1.2;
			flex-shrink:0;
		}
		.don2-file-name{
			font-size:.72rem;
			color:rgba(46,39,32,.62);
			line-height:1.35;
			word-break:break-all;
		}
		.don2-file-name.is-selected{ color:rgba(46,39,32,.82); }
		.don2-field input:focus:not([type="file"]), .don2-field select:focus{
			border-color: rgba(172,148,84,.48);
			box-shadow: 0 0 0 4px rgba(172,148,84,.12);
		}
		.don2-err{ margin-top:.35rem; font-size:.82rem; color:#b91c1c; }
		.don2-req{ color:#b91c1c; }
		.don2-actions{
			margin-top:.95rem;
			display:flex;
			gap:.6rem;
			flex-wrap:wrap;
			align-items:stretch;
		}
		.don2-actions .btn{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			min-width:6.25rem;
			min-height:2.35rem;
			padding:.5rem 1.15rem;
			font-size:.8rem;
			font-weight:500;
			line-height:1;
			box-shadow:none;
			text-decoration:none;
			border-radius:999px;
		}
		.don2-actions button.btn{
			border:none;
			appearance:none;
			-webkit-appearance:none;
			cursor:pointer;
		}
		.don2-actions .btn-outline{
			border:1.5px solid rgba(172,148,84,.48);
			background:transparent;
			color:var(--primary-dark);
		}
		.don2-actions .btn-outline:hover{
			background:rgba(172,148,84,.08);
			color:var(--primary-dark);
		}

		.don2-pay{ margin-top:1.15rem; padding-top:.95rem; border-top:1px solid rgba(17,24,39,.06); }
		.don2-pay-kicker{
			font-size:.72rem;
			letter-spacing:.12em;
			text-transform:uppercase;
			color:rgba(46,39,32,.60);
			margin-bottom:.25rem;
		}
		.don2-pay-title{
			font-family:'Playfair Display', Georgia, 'Times New Roman', serif;
			font-weight:600;
			font-size:.92rem;
			color:#2e2720;
			margin-bottom:.55rem;
		}
		.don2-pay-list{ display:flex; flex-direction:column; gap:.45rem; }
		.don2-pay-item{
			display:flex;
			align-items:flex-start;
			justify-content:space-between;
			gap:0.5rem;
			padding:.65rem .75rem;
			border-radius:12px;
			border:1px solid rgba(17,24,39,.07);
			background:#fff;
		}
		.don2-pay-label{ font-size:.92rem; font-weight:500; color:#2e2720; line-height:1.35; }
		.don2-pay-sub{ font-size:.70rem; color:rgba(46,39,32,.62); margin-top:.15rem; line-height:1.55; }
		.don2-copy{
			border:1px solid rgba(17,24,39,.10);
			background:rgba(17,24,39,.04);
			color:rgba(46,39,32,.78);
			border-radius:999px;
			padding:.32rem .65rem;
			cursor:pointer;
			font-weight:500;
			font-size:.78rem;
			letter-spacing:.02em;
			transition: background 160ms ease, border-color 160ms ease, transform 160ms ease;
		}
		.don2-copy:hover{ background:rgba(17,24,39,.06); border-color:rgba(172,148,84,.24); transform: translateY(-1px); }
		.don2-copy:disabled{
			opacity:.45;
			cursor:not-allowed;
			transform:none;
		}
		.don2-copy.is-copied{
			background:rgba(22,101,52,.10);
			border-color:rgba(22,101,52,.22);
			color:#166534;
		}

		.don2-toast{
			position:fixed;
			left:50%;
			bottom:1.5rem;
			transform:translateX(-50%) translateY(12px);
			z-index:9999;
			max-width:min(92vw, 22rem);
			padding:.65rem 1rem;
			border-radius:12px;
			background:#166534;
			color:#fff;
			font-size:.84rem;
			font-weight:500;
			line-height:1.45;
			text-align:center;
			box-shadow:0 12px 32px rgba(17,24,39,.18);
			opacity:0;
			pointer-events:none;
			transition:opacity 180ms ease, transform 180ms ease;
		}
		.don2-toast.is-visible{
			opacity:1;
			transform:translateX(-50%) translateY(0);
		}
		.don2-toast--error{ background:#991b1b; }

		@media (max-width: 1000px){
			.don2-page{ padding:2.75rem 0; }
			.don2-stack{ gap:1.15rem; max-width:100%; }
			.don2-mini{ grid-template-columns:1fr; max-width:100%; }
			.don2-cats{ grid-template-columns:1fr; }
			.don2-grid{ grid-template-columns:1fr; }
			.don2-panel{ padding:1.25rem 1.15rem 1.1rem; }
		}
		@media (max-width: 640px){
			.don2-page{ padding:2.25rem 0; }
			.don2-stack{ gap:1.1rem; }
			.don2-panel{ padding:1.25rem 1.1rem 1.1rem; }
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
			const mapTitle = @json($categoryTitleMap ?? []);
			const label = document.getElementById('don2-progress-label');
			const value = document.getElementById('don2-progress-value');
			const bar = document.getElementById('don2-progress-bar');
			const foot = document.getElementById('don2-progress-foot');

			if(progress && progress[key]){
				label && (label.textContent = mapTitle[key] || key);
				value && (value.textContent = progress[key].total || 'Rp 0');
				bar && (bar.style.width = Math.min(100, parseFloat(progress[key].percent) || 0) + '%');
				foot && (foot.innerHTML = 'Donatur: <strong>' + (progress[key].donors || 0) + '</strong>');
			}
		}

		let don2ToastTimer = null;

		function showDon2Toast(message, type){
			const toast = document.getElementById('don2-toast');
			if (!toast) return;

			clearTimeout(don2ToastTimer);
			toast.textContent = message;
			toast.hidden = false;
			toast.classList.toggle('don2-toast--error', type === 'error');
			toast.classList.add('is-visible');

			don2ToastTimer = setTimeout(() => {
				toast.classList.remove('is-visible');
				setTimeout(() => { toast.hidden = true; }, 180);
			}, 2200);
		}

		async function writeClipboard(text){
			try{
				await navigator.clipboard.writeText(text);
				return true;
			}catch(e){
				const t = document.createElement('textarea');
				t.value = text;
				t.setAttribute('readonly', '');
				t.style.position = 'fixed';
				t.style.left = '-9999px';
				document.body.appendChild(t);
				t.select();
				const ok = document.execCommand('copy');
				document.body.removeChild(t);
				return ok;
			}
		}

		async function copyAccountNumber(button){
			const text = (button.getAttribute('data-copy') || '').trim();
			if (!text){
				showDon2Toast('Tidak ada nomor rekening untuk disalin', 'error');
				return;
			}

			const ok = await writeClipboard(text);
			if (!ok){
				showDon2Toast('Gagal menyalin nomor rekening', 'error');
				return;
			}

			showDon2Toast('Nomor rekening berhasil disalin');
			const original = button.textContent;
			button.textContent = 'Tersalin';
			button.classList.add('is-copied');
			setTimeout(() => {
				button.textContent = original;
				button.classList.remove('is-copied');
			}, 1600);
		}

		(function init(){
			const form = document.querySelector('.don2-form');
			const receiptInput = document.getElementById('donation-receipt');
			const receiptWrap = document.getElementById('donation-receipt-wrap');
			const receiptName = document.getElementById('donation-receipt-name');

			if (form && receiptInput) {
				form.addEventListener('submit', (event) => {
					const hasReceipt = receiptInput.files && receiptInput.files.length > 0;
					if (! hasReceipt) {
						event.preventDefault();
						receiptInput.setCustomValidity('Unggah bukti transfer terlebih dahulu.');
						receiptWrap?.classList.add('is-invalid');
						receiptInput.reportValidity();
						receiptWrap?.scrollIntoView({ behavior: 'smooth', block: 'center' });
						return;
					}

					receiptInput.setCustomValidity('');
					receiptWrap?.classList.remove('is-invalid');
				});
			}

			if(receiptInput && receiptName){
				receiptInput.addEventListener('change', () => {
					const file = receiptInput.files && receiptInput.files[0];
					if(file){
						receiptName.textContent = file.name;
						receiptName.classList.add('is-selected');
						receiptInput.setCustomValidity('');
						receiptWrap?.classList.remove('is-invalid');
					}else{
						receiptName.textContent = 'Belum ada file dipilih';
						receiptName.classList.remove('is-selected');
					}
				});
			}

			const params = new URLSearchParams(window.location.search);
			const fromQuery = params.get('category');
			const allowed = @json(collect($cats)->pluck('key')->filter()->values()->all());
			const initial = allowed.includes(fromQuery)
				? fromQuery
				: (document.getElementById('donation-category')?.value || 'infaq');
			selectCategory(initial);
		})();

		(function setupAmountRupiah(){
			const el = document.getElementById('donation-amount');
			if (!el) return;
			function fmt(v){
				const d = String(v ?? '').replace(/\D/g, '');
				if (!d) return '';
				return d.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
			}
			el.addEventListener('input', function(){
				const next = fmt(el.value);
				if (el.value === next) return;
				el.value = next;
				try { el.setSelectionRange(next.length, next.length); } catch (e) {}
			});
			if (el.value) el.value = fmt(el.value);
		})();
	</script>
@endsection

