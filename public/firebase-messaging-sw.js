self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => {
	event.waitUntil(self.clients.claim());
});
self.addEventListener('message', (event) => {
	if (event.data && event.data.type === 'SKIP_WAITING') {
		self.skipWaiting();
	}
});

importScripts('https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging-compat.js');

const SW_VERSION = 'masjid-push-3';

function resolveNotificationLink(link) {
	if (!link || typeof link !== 'string') {
		return self.location.origin + '/';
	}

	const trimmed = link.trim();
	if (trimmed === '') {
		return self.location.origin + '/';
	}

	try {
		if (/^https?:\/\//i.test(trimmed)) {
			const parsed = new URL(trimmed);
			if (parsed.origin === self.location.origin) {
				return self.location.origin + (parsed.pathname || '/') + (parsed.search || '') + (parsed.hash || '');
			}

			return trimmed;
		}

		const path = trimmed.startsWith('/') ? trimmed : '/' + trimmed.replace(/^\/+/, '');

		return new URL(path, self.location.origin).href;
	} catch (e) {
		return self.location.origin + '/';
	}
}

function readLinkFromPayload(payload) {
	const data = payload?.data || {};
	const notification = payload?.notification || {};
	const fcmLink = payload?.fcmOptions?.link || payload?.fcm_options?.link;

	return data.link || fcmLink || notification.click_action || '/';
}

async function openNotificationLink(rawLink) {
	const link = resolveNotificationLink(rawLink);
	const target = new URL(link);
	const clients = await self.clients.matchAll({
		type: 'window',
		includeUncontrolled: true,
	});

	for (const client of clients) {
		if (!('focus' in client)) {
			continue;
		}

		try {
			const clientUrl = new URL(client.url);
			if (clientUrl.origin !== target.origin) {
				continue;
			}

			if ('navigate' in client) {
				await client.navigate(link);
				return client.focus();
			}
		} catch (e) {
			/* Safari lama: navigate tidak tersedia — lanjut ke openWindow */
		}
	}

	if (self.clients.openWindow) {
		return self.clients.openWindow(link);
	}
}

self.addEventListener('notificationclick', function (event) {
	const link = event.notification?.data?.link || '/';

	event.notification.close();
	event.waitUntil(openNotificationLink(link));
});

let defaultPushIconUrl = '/img/push-default-icon.jpg';
let lastDisplayedTag = '';
let lastDisplayedAt = 0;
let firebaseBackgroundHandlerReady = false;

function toNotificationAssetUrl(url) {
	if (!url || typeof url !== 'string') {
		return null;
	}
	const trimmed = url.trim();
	if (trimmed === '') {
		return null;
	}
	if (/^https?:\/\//i.test(trimmed)) {
		try {
			const parsed = new URL(trimmed);
			if (parsed.pathname.startsWith('/storage/') || parsed.pathname.startsWith('/img/')) {
				return self.location.origin + parsed.pathname;
			}
		} catch (e) {
			return trimmed;
		}
		return trimmed;
	}
	if (trimmed.startsWith('/')) {
		return self.location.origin + trimmed;
	}
	return self.location.origin + '/' + trimmed.replace(/^\/+/, '');
}

function showMasjidPushNotification(title, options) {
	return self.registration.showNotification(title, options).catch(function (err) {
		if (options && options.image) {
			const fallback = Object.assign({}, options);
			delete fallback.image;
			return self.registration.showNotification(title, fallback);
		}
		console.error('[push] showNotification gagal', err);
		throw err;
	});
}

function buildOptionsFromPayload(payload) {
	const notification = payload?.notification || {};
	const data = payload?.data || {};
	const title = data.title || notification.title || 'Notifikasi masjid';
	const body = data.body || notification.body || '';
	const link = resolveNotificationLink(readLinkFromPayload(payload));
	const tag =
		data.notification_id != null && data.notification_id !== ''
			? 'masjid-push-' + data.notification_id
			: notification.tag || 'masjid-push-' + Date.now();

	const iconUrl = toNotificationAssetUrl(
		data.icon || notification.icon || defaultPushIconUrl,
	);
	const imageUrl = toNotificationAssetUrl(
		data.image || notification.image || data.icon || notification.icon,
	);

	const options = {
		body: body,
		icon: iconUrl || toNotificationAssetUrl(defaultPushIconUrl),
		tag: tag,
		lang: 'id',
		renotify: true,
		data: { link: link },
	};
	if (imageUrl) {
		options.image = imageUrl;
	}

	return { title: title, options: options, tag: tag };
}

function displayPushFromPayload(payload) {
	const built = buildOptionsFromPayload(payload);
	const now = Date.now();
	if (built.tag === lastDisplayedTag && now - lastDisplayedAt < 2500) {
		return Promise.resolve();
	}
	lastDisplayedTag = built.tag;
	lastDisplayedAt = now;
	return showMasjidPushNotification(built.title, built.options);
}

/** Fallback mentah — Edge kadang tidak memanggil onBackgroundMessage untuk data-only. */
self.addEventListener('push', function (event) {
	if (!event.data) {
		return;
	}

	let payload;
	try {
		payload = event.data.json();
	} catch (e) {
		return;
	}

	if (!payload || (typeof payload !== 'object')) {
		return;
	}

	event.waitUntil(
		displayPushFromPayload(payload).catch(function (err) {
			console.error('[push] push event handler', err);
		}),
	);
});

function initFirebaseMessaging(config) {
	if (!config?.ready) {
		return;
	}

	if (config.defaultIconUrl) {
		defaultPushIconUrl = config.defaultIconUrl;
	}

	firebase.initializeApp({
		apiKey: config.apiKey,
		authDomain: config.authDomain || (config.projectId ? config.projectId + '.firebaseapp.com' : undefined),
		projectId: config.projectId,
		messagingSenderId: config.messagingSenderId,
		appId: config.appId,
	});

	const messaging = firebase.messaging();

	messaging.onBackgroundMessage(function (payload) {
		firebaseBackgroundHandlerReady = true;
		return displayPushFromPayload(payload);
	});

	firebaseBackgroundHandlerReady = true;
	console.info('[push] SW', SW_VERSION, 'Firebase background handler siap');
}

fetch(new URL('/fcm/config', self.location.origin).href, { cache: 'no-store' })
	.then((response) => response.json())
	.then((config) => initFirebaseMessaging(config))
	.catch((error) => {
		console.error('[push] FCM service worker init error', error);
	});
