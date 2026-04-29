@php($title = 'Admin · Messages')
@extends('layouts.app')

@section('content')
	<section class="section">
		<div class="container">
			<h1 class="text-3xl mb-3">Contact Messages (Read-only)</h1>
			<div class="card">
				<div style="overflow:auto">
					<table style="width:100%; border-collapse:collapse">
						<thead>
							<tr style="text-align:left">
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Tanggal</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Nama</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Email</th>
								<th style="padding:.75rem; border-bottom:1px solid #e5e7eb">Pesan</th>
							</tr>
						</thead>
						<tbody>
							@forelse($messages as $m)
								<tr>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $m->created_at->format('Y-m-d H:i') }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $m->name }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ $m->email }}</td>
									<td style="padding:.75rem; border-bottom:1px solid #f1f5f9">{{ Str::limit($m->message, 120) }}</td>
								</tr>
							@empty
								<tr><td colspan="4" class="text-center" style="padding:1rem">Belum ada data</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="mt-3 text-sm text-muted">{{ $messages->links() }}</div>
			</div>
		</div>
	</section>
@endsection


