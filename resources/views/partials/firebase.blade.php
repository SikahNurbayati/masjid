@php
	$__pushSettings = \App\Models\NotificationSetting::instance();
	$__firebaseProjectId = (string) config('services.firebase.project_id');
	$__firebaseWebConfig = [
		'apiKey' => config('services.firebase.api_key'),
		'authDomain' => $__firebaseProjectId !== '' ? $__firebaseProjectId.'.firebaseapp.com' : null,
		'projectId' => $__firebaseProjectId,
		'messagingSenderId' => config('services.firebase.messaging_sender_id'),
		'appId' => config('services.firebase.app_id'),
	];
@endphp
{{--
  Push web — alur:
  1) Toggle ON: dialog izin browser otomatis saat load (Chrome/Edge/Firefox).
  2) Safari: popup native hanya setelah klik tombol footer (aturan browser).
  3) Tab aktif: onMessage → toast in-page. Tab tidak aktif: service worker → notifikasi sistem.
--}}
<style>
	#masjid-push-toast-stack {
		position: fixed;
		top: 1rem;
		right: 1rem;
		z-index: 2147483000;
		display: flex;
		flex-direction: column;
		gap: 0.65rem;
		width: min(380px, calc(100vw - 2rem));
		pointer-events: none;
	}
	.masjid-push-toast {
		pointer-events: auto;
		display: flex;
		gap: 0.75rem;
		align-items: flex-start;
		padding: 0.85rem 0.9rem;
		border-radius: 14px;
		background: #fff;
		color: #111827;
		border: 1px solid rgba(172, 148, 84, 0.35);
		box-shadow: 0 12px 32px rgba(17, 24, 39, 0.14);
		animation: masjid-push-toast-in 0.28s ease-out;
	}
	.masjid-push-toast.is-leaving {
		animation: masjid-push-toast-out 0.22s ease-in forwards;
	}
	.masjid-push-toast__thumb {
		width: 52px;
		height: 52px;
		border-radius: 10px;
		object-fit: cover;
		flex-shrink: 0;
		background: #f3f4f6;
	}
	.masjid-push-toast__body { flex: 1; min-width: 0; }
	.masjid-push-toast__title {
		font-family: 'Playfair Display', Georgia, serif;
		font-weight: 700;
		font-size: 0.95rem;
		color: #ac9454;
		margin: 0 0 0.2rem;
		line-height: 1.25;
	}
	.masjid-push-toast__text {
		margin: 0;
		font-size: 0.82rem;
		line-height: 1.45;
		color: #4b5563;
	}
	.masjid-push-toast__actions {
		display: flex;
		align-items: center;
		gap: 0.35rem;
		margin-top: 0.45rem;
	}
	.masjid-push-toast__link {
		font-size: 0.75rem;
		font-weight: 600;
		color: #ac9454;
		text-decoration: none;
	}
	.masjid-push-toast__link:hover { text-decoration: underline; }
	.masjid-push-toast__close {
		border: 0;
		background: transparent;
		color: #9ca3af;
		font-size: 1.15rem;
		line-height: 1;
		cursor: pointer;
		padding: 0 0 0 0.25rem;
		flex-shrink: 0;
	}
	@keyframes masjid-push-toast-in {
		from { opacity: 0; transform: translateX(12px); }
		to { opacity: 1; transform: translateX(0); }
	}
	@keyframes masjid-push-toast-out {
		from { opacity: 1; transform: translateX(0); }
		to { opacity: 0; transform: translateX(12px); }
	}
</style>
<script>
(function () {
	'use strict';

	const CTX = {
		shouldPrompt: @json((bool) $__pushSettings->prompt_on_load),
		registerUrl: @json(route('fcm.register', [], false)),
		fallbackClickUrl: '/',
		csrf: @json(csrf_token()),
		vapidKey: @json(config('services.firebase.vapid_key')),
		firebase: @json($__firebaseWebConfig),
		appUrl: @json(rtrim((string) config('app.url'), '/')),
	};

	let fcmLoadPromise = null;
	let permissionPromptStarted = false;
	let serviceWorkerRegistrationPromise = null;
	let lastTokenRegisterAt = 0;

	function isLocalhost() {
		const h = location.hostname;
		return h === 'localhost' || h === '127.0.0.1' || h === '[::1]';
	}

	function isSecurePushContext() {
		if (typeof window.isSecureContext === 'boolean') {
			return window.isSecureContext;
		}
		return location.protocol === 'https:' || isLocalhost();
	}

	/** Safari (desktop/iOS) menolak requestPermission() tanpa klik pengguna. */
	function requiresNotificationUserGesture() {
		const ua = navigator.userAgent;
		const isAppleWebKit =
			/iPhone|iPad|iPod|Macintosh/.test(ua) && /AppleWebKit/i.test(ua);
		const isOtherBrowserOnApple =
			/Chrome|CriOS|FxiOS|EdgiOS|OPR|OPiOS|SamsungBrowser/i.test(ua);
		return isAppleWebKit && !isOtherBrowserOnApple;
	}

	function isIosDevice() {
		return /iPhone|iPad|iPod/.test(navigator.userAgent) ||
			(navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
	}

	function isStandaloneWebApp() {
		return window.navigator.standalone === true ||
			window.matchMedia('(display-mode: standalone)').matches ||
			window.matchMedia('(display-mode: fullscreen)').matches;
	}

	/** Edge/Chromium sering menekan Notification API saat tab aktif — andalkan toast + SW. */
	function isEdgeChromium() {
		return /Edg\//.test(navigator.userAgent);
	}

	function readCsrfToken() {
		const el = document.querySelector('meta[name="csrf-token"]');
		const fromMeta = el && el.getAttribute('content');
		return fromMeta && fromMeta.length ? fromMeta : CTX.csrf;
	}

	function resolveNotificationLink(link) {
		if (!link || typeof link !== 'string') {
			return CTX.fallbackClickUrl;
		}

		const trimmed = link.trim();
		if (trimmed === '') {
			return CTX.fallbackClickUrl;
		}

		try {
			if (/^https?:\/\//i.test(trimmed)) {
				const parsed = new URL(trimmed);
				if (parsed.origin === window.location.origin) {
					return parsed.pathname + parsed.search + parsed.hash;
				}

				return trimmed;
			}

			const path = trimmed.startsWith('/') ? trimmed : '/' + trimmed.replace(/^\/+/, '');
			const resolved = new URL(path, window.location.origin);

			return resolved.pathname + resolved.search + resolved.hash;
		} catch (e) {
			return CTX.fallbackClickUrl;
		}
	}

	function readLinkFromPayload(payload) {
		const data = payload?.data || {};
		const notification = payload?.notification || {};
		const fcmLink = payload?.fcmOptions?.link || payload?.fcm_options?.link;

		return data.link || fcmLink || notification.click_action || CTX.fallbackClickUrl;
	}

	function resolvePushMediaUrl(url) {
		if (!url || typeof url !== 'string') {
			return null;
		}
		const trimmed = url.trim();
		if (trimmed === '') {
			return null;
		}
		let path = trimmed;
		if (/^https?:\/\//i.test(trimmed)) {
			try {
				const parsed = new URL(trimmed);
				if (parsed.pathname.startsWith('/storage/') || parsed.pathname.startsWith('/img/')) {
					path = parsed.pathname;
				} else {
					return trimmed;
				}
			} catch (e) {
				return trimmed;
			}
		} else if (!trimmed.startsWith('/')) {
			path = trimmed.startsWith('img/')
				? '/' + trimmed
				: '/storage/' + trimmed.replace(/^\/+/, '');
		}
		return new URL(path, window.location.origin).href;
	}

	function ensurePushToastStack() {
		let stack = document.getElementById('masjid-push-toast-stack');
		if (!stack) {
			stack = document.createElement('div');
			stack.id = 'masjid-push-toast-stack';
			stack.setAttribute('aria-live', 'polite');
			stack.setAttribute('aria-relevant', 'additions');
			document.body.appendChild(stack);
		}
		return stack;
	}

	function dismissPushToast(toastEl) {
		if (!toastEl || toastEl.classList.contains('is-leaving')) {
			return;
		}
		toastEl.classList.add('is-leaving');
		toastEl.addEventListener(
			'animationend',
			function () {
				toastEl.remove();
			},
			{ once: true },
		);
	}

	function showForegroundPushToast(payload) {
		const notification = payload?.notification || {};
		const data = payload?.data || {};
		const title =
			notification.title || data.title || 'Notifikasi masjid';
		const body = notification.body || data.body || '';
		const link = resolveNotificationLink(readLinkFromPayload(payload));
		const imageUrl = resolvePushMediaUrl(
			notification.image || data.image || notification.icon || data.icon,
		);

		const stack = ensurePushToastStack();
		while (stack.children.length >= 3) {
			dismissPushToast(stack.firstElementChild);
		}

		const toast = document.createElement('div');
		toast.className = 'masjid-push-toast';
		toast.setAttribute('role', 'status');

		if (imageUrl) {
			const thumb = document.createElement('img');
			thumb.className = 'masjid-push-toast__thumb';
			thumb.src = imageUrl;
			thumb.alt = '';
			thumb.loading = 'lazy';
			thumb.addEventListener('error', function () {
				thumb.remove();
			});
			toast.appendChild(thumb);
		}

		const bodyWrap = document.createElement('div');
		bodyWrap.className = 'masjid-push-toast__body';

		const titleEl = document.createElement('p');
		titleEl.className = 'masjid-push-toast__title';
		titleEl.textContent = title;
		bodyWrap.appendChild(titleEl);

		if (body) {
			const textEl = document.createElement('p');
			textEl.className = 'masjid-push-toast__text';
			textEl.textContent = body;
			bodyWrap.appendChild(textEl);
		}

		const actions = document.createElement('div');
		actions.className = 'masjid-push-toast__actions';
		const linkEl = document.createElement('a');
		linkEl.className = 'masjid-push-toast__link';
		linkEl.href = link;
		linkEl.textContent = 'Lihat detail';
		linkEl.addEventListener('click', function () {
			dismissPushToast(toast);
		});
		actions.appendChild(linkEl);
		bodyWrap.appendChild(actions);

		toast.appendChild(bodyWrap);

		const closeBtn = document.createElement('button');
		closeBtn.type = 'button';
		closeBtn.className = 'masjid-push-toast__close';
		closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
		closeBtn.textContent = '×';
		closeBtn.addEventListener('click', function () {
			dismissPushToast(toast);
		});
		toast.appendChild(closeBtn);

		toast.addEventListener('click', function (e) {
			if (e.target.closest('a, button')) {
				return;
			}
			window.location.href = link;
		});

		stack.appendChild(toast);
		window.setTimeout(function () {
			dismissPushToast(toast);
		}, 10000);
	}

	/** Firebase onMessage hanya saat tab/halaman aktif. */
	function handleForegroundPushMessage(payload) {
		showForegroundPushToast(payload);

		// Tab fokus / Edge: pop-up sistem sering tidak muncul — SW + toast sudah cukup.
		if (document.visibilityState === 'visible' && (document.hasFocus() || isEdgeChromium())) {
			return;
		}

		if (Notification.permission !== 'granted') {
			return;
		}

		const notification = payload?.notification || {};
		const data = payload?.data || {};
		const title = notification.title || data.title || 'Notifikasi masjid';
		const body = notification.body || data.body || '';
		const link = resolveNotificationLink(readLinkFromPayload(payload));
		const icon = resolvePushMediaUrl(notification.icon || data.icon) || '/img/push-default-icon.jpg';
		const image = resolvePushMediaUrl(notification.image || data.image);

		try {
			const options = { body: body, icon: icon, data: { link: link } };
			if (image) {
				options.image = image;
			}
			let notice;
			try {
				notice = new Notification(title, options);
			} catch (firstErr) {
				if (options.image) {
					delete options.image;
					notice = new Notification(title, options);
				} else {
					throw firstErr;
				}
			}
			notice.onclick = function () {
				window.location.href = link;
				notice.close();
			};
		} catch (err) {
			console.warn('[push] Notifikasi sistem foreground tidak ditampilkan', err);
		}
	}

	function showPushStatusBar(id, message, options) {
		options = options || {};
		if (document.getElementById(id)) {
			return document.getElementById(id);
		}
		const bar = document.createElement('div');
		bar.id = id;
		bar.setAttribute('role', options.alert ? 'alert' : 'status');
		bar.style.cssText = [
			'position:fixed',
			'z-index:2147482000',
			options.bottom ? 'bottom:0' : 'top:0',
			'left:0',
			'right:0',
			'padding:10px 14px',
			'display:flex',
			'flex-wrap:wrap',
			'align-items:center',
			'justify-content:center',
			'gap:10px',
			'font-size:13px',
			'line-height:1.45',
			'box-shadow:0 4px 20px rgba(0,0,0,.12)',
			'background:' + (options.bg || '#1f2937'),
			'color:' + (options.color || '#f9fafb'),
		].join(';');

		const text = document.createElement('span');
		text.style.maxWidth = 'min(720px, 100%)';
		text.textContent = message;
		bar.appendChild(text);

		if (typeof options.buttonLabel === 'string' && typeof options.onButtonClick === 'function') {
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.textContent = options.buttonLabel;
			btn.setAttribute('data-masjid-push-subscribe', '1');
			btn.style.cssText =
				'cursor:pointer;border:0;border-radius:999px;padding:8px 16px;font-weight:600;background:#ac9454;color:#fff;font:inherit;';
			btn.addEventListener('click', options.onButtonClick);
			bar.appendChild(btn);
		}

		document.body.appendChild(bar);
		return bar;
	}

	function removePushStatusBar(id) {
		const el = document.getElementById(id);
		if (el) {
			el.remove();
		}
	}

	function showInsecurePushNotice() {
		console.warn(
			'[push] Notifikasi push membutuhkan HTTPS. Pakai https://masjid.test (Valet) atau http://127.0.0.1:8000 (artisan serve) — sesuaikan APP_URL di .env.',
		);
	}

	function showPushRegistrationError(err) {
		const origin = location.origin;
		const message = err && err.message ? String(err.message) : '';
		const isServiceWorker =
			/(service worker|pushmanager|subscribe)/i.test(message) ||
			(err && err.name === 'AbortError');

		if (isServiceWorker) {
			console.error(
				'[push] Service worker notifikasi belum siap. Muat ulang halaman (Ctrl+R), lalu izinkan notifikasi lagi.',
				err,
			);
			return;
		}

		console.error(
			'[push] Registrasi notifikasi gagal untuk ' +
				origin +
				'. Periksa konfigurasi Firebase (API key, VAPID, referrer). Domain: ' +
				origin +
				' | APP_URL: ' +
				CTX.appUrl +
				'. Periksa FIREBASE_* di .env, VAPID key, dan HTTP referrer ' +
				origin +
				'/* di Google Cloud.',
			err,
		);
	}

	async function waitForServiceWorkerActive(registration) {
		if (registration.active) {
			return registration;
		}

		const worker = registration.installing || registration.waiting;
		if (!worker) {
			await navigator.serviceWorker.ready;
			return registration;
		}

		if (worker.state === 'activated') {
			return registration;
		}

		await new Promise(function (resolve, reject) {
			function onStateChange() {
				if (worker.state === 'activated') {
					worker.removeEventListener('statechange', onStateChange);
					resolve();
				} else if (worker.state === 'redundant') {
					worker.removeEventListener('statechange', onStateChange);
					reject(new Error('Service worker tidak dapat diaktifkan.'));
				}
			}
			worker.addEventListener('statechange', onStateChange);
			onStateChange();
		});

		return registration;
	}

	function showDeniedHint() {
		showPushStatusBar(
			'masjid-push-denied-hint',
			'Notifikasi diblokir untuk situs ini. Klik ikon gembok di bilah alamat → izinkan Notifikasi, lalu muat ulang halaman.',
			{ alert: true, bg: '#374151', color: '#f3f4f6', bottom: true },
		);
	}

	function showIosHomeScreenHint() {
		showPushStatusBar(
			'masjid-push-ios-homescreen-hint',
			'Untuk iPhone, buka website dari ikon Layar Utama. Di Safari: ketuk Bagikan, pilih Tambah ke Layar Utama, buka ikon Masjid, lalu tekan Izinkan notifikasi.',
			{ alert: true, bg: '#374151', color: '#f3f4f6', bottom: true },
		);
	}

	function showUnsupportedNotificationHint() {
		showPushStatusBar(
			'masjid-push-unsupported-hint',
			'Browser ini belum mendukung notifikasi web untuk situs ini. Coba perbarui iOS/Safari, lalu buka dari ikon Layar Utama.',
			{ alert: true, bg: '#374151', color: '#f3f4f6', bottom: true },
		);
	}

	function requestBrowserNotificationPermission(fromUserClick) {
		if (fromUserClick && isIosDevice() && !isStandaloneWebApp()) {
			showIosHomeScreenHint();
			return Promise.resolve();
		}

		if (typeof Notification === 'undefined') {
			if (fromUserClick) {
				showUnsupportedNotificationHint();
			}
			return Promise.resolve();
		}

		if (Notification.permission === 'denied') {
			showDeniedHint();
			return Promise.resolve();
		}

		if (Notification.permission === 'granted') {
			removePushStatusBar('masjid-push-denied-hint');
			void loadFirebaseMessagingAndRegister();
			return Promise.resolve();
		}

		if (!fromUserClick && requiresNotificationUserGesture()) {
			return Promise.resolve();
		}

		if (fromUserClick) {
			permissionPromptStarted = false;
		} else if (permissionPromptStarted) {
			return Promise.resolve();
		}

		permissionPromptStarted = true;

		const settled = Notification.requestPermission();

		return Promise.resolve(settled)
			.then(function (perm) {
				if (perm === 'granted') {
					removePushStatusBar('masjid-push-denied-hint');
					removePushStatusBar('masjid-push-config-error');
					void loadFirebaseMessagingAndRegister();
					return;
				}

				if (perm === 'denied') {
					showDeniedHint();
					return;
				}

				permissionPromptStarted = false;
			})
			.catch(function (err) {
				permissionPromptStarted = false;
				console.error('[push] requestPermission', err);
			});
	}

	/** Daftarkan SW lebih dulu agar terlihat di DevTools & siap saat izin sudah Allow. */
	function ensureServiceWorkerRegistered() {
		if (!('serviceWorker' in navigator) || !isSecurePushContext()) {
			return Promise.resolve(null);
		}
		if (!serviceWorkerRegistrationPromise) {
			serviceWorkerRegistrationPromise = navigator.serviceWorker
				.register('/firebase-messaging-sw.js', { updateViaCache: 'none' })
				.then(function (registration) {
					return waitForServiceWorkerActive(registration);
				})
				.catch(function (err) {
					serviceWorkerRegistrationPromise = null;
					console.error('[push] Gagal mendaftarkan service worker', err);
					throw err;
				});
		}
		return serviceWorkerRegistrationPromise;
	}

	function watchNotificationPermissionChanges() {
		if (!navigator.permissions || typeof navigator.permissions.query !== 'function') {
			return;
		}
		navigator.permissions
			.query({ name: 'notifications' })
			.then(function (result) {
				if (result.state === 'granted') {
					removePushStatusBar('masjid-push-denied-hint');
					void loadFirebaseMessagingAndRegister();
				}
				result.onchange = function () {
					if (result.state === 'granted') {
						removePushStatusBar('masjid-push-denied-hint');
						removePushStatusBar('masjid-push-config-error');
						void loadFirebaseMessagingAndRegister();
					} else if (result.state === 'denied') {
						showDeniedHint();
					}
				};
			})
			.catch(function () {
				/* Safari lama: abaikan */
			});
	}

	async function loadFirebaseMessagingAndRegister() {
		if (!isSecurePushContext()) {
			return;
		}
		if (Notification.permission !== 'granted') {
			return;
		}

		try {
			if (window.__MASJID_FCM_REF) {
				await registerTokenOnly();
				return;
			}
			if (!fcmLoadPromise) {
				fcmLoadPromise = (async () => {
					const [{ initializeApp }, { getMessaging, getToken, onMessage }] = await Promise.all([
						import('https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js'),
						import('https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging.js'),
					]);

					const app = initializeApp(CTX.firebase);
					const messaging = getMessaging(app);
					window.__MASJID_FCM_REF = { messaging, getToken, onMessage };

					onMessage(messaging, function (payload) {
						handleForegroundPushMessage(payload);
					});
				})().catch((err) => {
					fcmLoadPromise = null;
					window.__MASJID_FCM_REF = undefined;
					throw err;
				});
			}
			await fcmLoadPromise;
			await registerTokenOnly();
			removePushStatusBar('masjid-push-config-error');
			console.info('[push] Token FCM terdaftar ke server.');
		} catch (e) {
			console.error('[push] Registrasi token gagal', e);
			showPushRegistrationError(e);
		}
	}

	async function registerTokenOnly() {
		const ref = window.__MASJID_FCM_REF;
		if (!ref?.getToken || !ref.messaging) {
			throw new Error('Firebase messaging belum siap.');
		}
		const registration = await ensureServiceWorkerRegistered();
		if (!registration) {
			throw new Error('Service worker tidak tersedia.');
		}
		if (registration.waiting) {
			registration.waiting.postMessage({ type: 'SKIP_WAITING' });
		}
		const token = await ref.getToken(ref.messaging, {
			vapidKey: CTX.vapidKey,
			serviceWorkerRegistration: registration,
		});
		if (!token || String(token).trim() === '') {
			throw new Error('Token FCM kosong.');
		}
		const res = await fetch(CTX.registerUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				Accept: 'application/json',
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': readCsrfToken(),
			},
			body: JSON.stringify({ token }),
			credentials: 'same-origin',
		});
		if (!res.ok) {
			const body = await res.text();
			throw new Error('Server /fcm/register ' + res.status + ': ' + body.slice(0, 200));
		}

		lastTokenRegisterAt = Date.now();
	}

	function runInit() {
		if (!isSecurePushContext()) {
			showInsecurePushNotice();
			return;
		}

		watchNotificationPermissionChanges();

		if (Notification.permission === 'granted') {
			void ensureServiceWorkerRegistered().then(function () {
				void loadFirebaseMessagingAndRegister();
			});
			return;
		}

		if (Notification.permission === 'denied') {
			showDeniedHint();
			return;
		}

		void ensureServiceWorkerRegistered()
			.catch(function (err) {
				console.error('[push] Service worker belum siap', err);
			})
			.finally(function () {
				if (!CTX.shouldPrompt) {
					return;
				}

				if (requiresNotificationUserGesture()) {
					return;
				}

				window.setTimeout(function () {
					requestBrowserNotificationPermission(false);
				}, 400);
			});
	}

	function runWhenReady(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', () => queueMicrotask(fn), { once: true });
		} else {
			queueMicrotask(fn);
		}
	}

	runWhenReady(runInit);

	function shouldRefreshTokenRegistration() {
		return Date.now() - lastTokenRegisterAt > 5 * 60 * 1000;
	}

	document.addEventListener('visibilitychange', function () {
		if (
			document.visibilityState === 'visible' &&
			Notification.permission === 'granted' &&
			shouldRefreshTokenRegistration()
		) {
			void loadFirebaseMessagingAndRegister();
		}
	});

	window.addEventListener('focus', function () {
		if (Notification.permission === 'granted' && shouldRefreshTokenRegistration()) {
			void loadFirebaseMessagingAndRegister();
		}
	});

	document.addEventListener(
		'click',
		function (e) {
			const t = e.target && e.target.closest && e.target.closest('[data-masjid-push-subscribe]');
			if (!t) {
				return;
			}
			e.preventDefault();
			requestBrowserNotificationPermission(true);
		},
		false,
	);

	window.masjidRequestPushFromUser = function () {
		requestBrowserNotificationPermission(true);
	};
})();
</script>
