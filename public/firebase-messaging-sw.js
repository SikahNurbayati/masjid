self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', () => self.clients.claim());

importScripts('https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging-compat.js');

firebase.initializeApp({
	apiKey: '___API_KEY___',
	projectId: '___PROJECT_ID___',
	messagingSenderId: '___SENDER_ID___',
	appId: '___APP_ID___'
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function(payload){
	self.registration.showNotification(payload.notification.title, {
		body: payload.notification.body,
		icon: '/favicon.ico'
	});
});


