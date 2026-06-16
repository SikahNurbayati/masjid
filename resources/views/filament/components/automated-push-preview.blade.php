@php
	$muted = $muted ?? false;
@endphp
<div @class([
	'rounded-xl border p-4 max-w-md',
	'border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900' => ! $muted,
	'border-gray-200 bg-gray-50 opacity-75 dark:border-gray-700 dark:bg-gray-800/50' => $muted,
])>
	<p class="mb-3 text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
		Pratinjau tampilan push
	</p>
	<div class="flex gap-3 rounded-lg border border-gray-100 bg-gray-50 p-3 shadow-sm dark:border-gray-700 dark:bg-gray-800">
		<img
			src="{{ $iconUrl }}"
			alt=""
			class="h-11 w-11 shrink-0 rounded-lg object-cover bg-gray-200"
			onerror="this.src='{{ asset('img/push-default-icon.jpg') }}'"
		/>
		<div class="min-w-0 flex-1">
			<p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</p>
			<p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ $body }}</p>
		</div>
	</div>
	<dl class="mt-3 grid gap-1 text-xs text-gray-500 dark:text-gray-400">
		<div class="flex gap-2">
			<dt class="shrink-0 font-medium">Jadwal kirim:</dt>
			<dd>{{ $schedule }}</dd>
		</div>
		<div class="flex gap-2">
			<dt class="shrink-0 font-medium">Saat diklik:</dt>
			<dd>Halaman {{ $click }}</dd>
		</div>
	</dl>
</div>
