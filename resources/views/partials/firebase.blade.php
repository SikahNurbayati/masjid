<script type="module">
	import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js';
	import { getMessaging, getToken, onMessage } from 'https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging.js';

	const cfg = {
		apiKey: "{{ config('services.firebase.api_key') }}",
		projectId: "{{ config('services.firebase.project_id') }}",
		messagingSenderId: "{{ config('services.firebase.messaging_sender_id') }}",
		appId: "{{ config('services.firebase.app_id') }}",
	};
	const vapidKey = "{{ config('services.firebase.vapid_key') }}";

	if ('serviceWorker' in navigator) {
		navigator.serviceWorker.register('/firebase-messaging-sw.js');
	}

	const app = initializeApp(cfg);
	const messaging = getMessaging(app);

	async function requestPermissionAndRegister() {
		try {
			const permission = await Notification.requestPermission();
			if (permission !== 'granted') return;
			const token = await getToken(messaging, { vapidKey });
			if (!token) return;
			await fetch("{{ url('/fcm/register') }}", {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-CSRF-TOKEN': '{{ csrf_token() }}'
				},
				body: JSON.stringify({ token })
			});
		} catch (e) {
			console.error('FCM register error', e);
		}
	}

	window.addEventListener('load', requestPermissionAndRegister);

	onMessage(messaging, ({ notification }) => {
		if (!notification) return;
		new Notification(notification.title, { body: notification.body, icon: '/favicon.ico' });
	});
</script>

