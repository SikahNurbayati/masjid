@php($title = 'Admin · Donations')
@extends('layouts.app')

@section('content')
	<section class="section">
		<div class="container">
			<h1 class="text-3xl mb-3">Donations (Read-only)</h1>
			<div class="card">
				<div style="overflow:auto">
					<table style="width:100%; border-collapse:collapse">
						<thead>
							<tr style="text-align:left">
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Tanggal</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Nama</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Kategori</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Metode</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Telepon</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Bukti</th>
							</tr>
						</thead>
						<tbody>
							@forelse($donations as $d)
								<tr>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $d->created_at->format('Y-m-d H:i') }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $d->full_name }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9"><span class="badge">{{ ucfirst($d->category) }}</span></td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $d->payment_method }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $d->phone }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">
										@if($d->receipt_path)
											<a class="btn btn-outline" target="_blank" href="{{ asset('storage/'.$d->receipt_path) }}">Lihat</a>
										@else
											<span class="text-muted">-</span>
										@endif
									</td>
								</tr>
							@empty
								<tr><td colspan="6" class="text-center" style="padding:1rem">Belum ada data</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="mt-3 text-sm text-muted">{{ $donations->links() }}</div>
			</div>
		</div>
	</section>
@endsection


