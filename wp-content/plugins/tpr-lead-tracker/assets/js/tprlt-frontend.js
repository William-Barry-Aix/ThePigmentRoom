/*
 * TPR Lead Tracker: front-end capture for the Amelia Step-by-step booking form.
 * Hooks: InitiateCheckout (lead), beforeBooking (booking submitted). Attribution and the Meta Pixel are consent-gated.
 */
(function () {
	'use strict';

	var cfg = window.TPRLT || {};
	var JOURNEY_KEY = 'tprlt_journey';
	var ATTR_KEY = 'tprlt_attr';
	var UTM_KEYS = [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term' ];
	var ATTR_TTL_MS = (cfg.attributionTtlDays || 30) * 24 * 60 * 60 * 1000;
	var memoryJourney = null;

	function storageGet(key) {
		try {
			return window.sessionStorage.getItem(key);
		} catch (e) {
			return null;
		}
	}

	function storageSet(key, value) {
		try {
			window.sessionStorage.setItem(key, value);
		} catch (e) {
			// Storage unavailable (private mode): tracking degrades gracefully.
		}
	}

	function storageRemove(key) {
		try {
			window.sessionStorage.removeItem(key);
		} catch (e) {
			// Nothing to clean up.
		}
	}

	function getCookie(name) {
		var parts = document.cookie ? document.cookie.split(';') : [];

		for (var i = 0; i < parts.length; i++) {
			var part = parts[i].replace(/^\s+/, '');
			var eq = part.indexOf('=');

			if (eq > 0 && part.slice(0, eq) === name) {
				try {
					return decodeURIComponent(part.slice(eq + 1));
				} catch (e) {
					return part.slice(eq + 1);
				}
			}
		}

		return null;
	}

	// Mirrors TPRLT_Meta::consent_granted() on the server.
	function hasConsent() {
		if (cfg.consentPaused) {
			return true;
		}

		if (!cfg.consentCookieName || !cfg.consentCookieValue) {
			return false;
		}

		var raw = getCookie(cfg.consentCookieName);

		if (raw === null) {
			return false;
		}

		return raw === cfg.consentCookieValue || raw.split(/[,|:\s]+/).indexOf(cfg.consentCookieValue) !== -1;
	}

	function readAttribution() {
		var raw = storageGet(ATTR_KEY);

		if (!raw) {
			return null;
		}

		try {
			var stored = JSON.parse(raw);

			if (!stored || typeof stored.saved_at !== 'number' || Date.now() - stored.saved_at > ATTR_TTL_MS) {
				storageRemove(ATTR_KEY);
				return null;
			}

			return stored.data || null;
		} catch (e) {
			storageRemove(ATTR_KEY);
			return null;
		}
	}

	// First touch wins. Without consent, nothing is stored and anything stored earlier is removed.
	function captureAttribution() {
		if (!hasConsent()) {
			storageRemove(ATTR_KEY);
			return;
		}

		if (readAttribution()) {
			return;
		}

		var params = new URLSearchParams(window.location.search);
		var data = {};

		UTM_KEYS.forEach(function (key) {
			if (params.get(key)) {
				data[key] = params.get(key);
			}
		});

		var fbclid = params.get('fbclid');

		if (fbclid) {
			data.fbclid = fbclid;
			data.fbc = getCookie('_fbc') || ('fb.1.' + Date.now() + '.' + fbclid);
		}

		var fbp = getCookie('_fbp');

		if (fbp) {
			data.fbp = fbp;
		}

		data.landing_page = window.location.origin + window.location.pathname;

		if (document.referrer) {
			data.referrer = document.referrer.split('#')[0].split('?')[0];
		}

		storageSet(ATTR_KEY, JSON.stringify({ saved_at: Date.now(), data: data }));
	}

	function newId() {
		if (window.crypto && typeof window.crypto.randomUUID === 'function') {
			return window.crypto.randomUUID();
		}

		return 'j' + Date.now().toString(36) + Math.random().toString(36).slice(2, 12);
	}

	function journeyId() {
		var id = storageGet(JOURNEY_KEY) || memoryJourney || newId();

		memoryJourney = id;
		storageSet(JOURNEY_KEY, id);

		return id;
	}

	function endJourney() {
		memoryJourney = null;
		storageRemove(JOURNEY_KEY);
	}

	// Loads the Pixel only with consent. Reuses an existing window.fbq when the theme or another plugin already loaded it.
	function loadPixel() {
		if (!cfg.pixelId || !hasConsent()) {
			return false;
		}

		if (!window.fbq) {
			var n = window.fbq = function () {
				if (n.callMethod) {
					n.callMethod.apply(n, arguments);
				} else {
					n.queue.push(arguments);
				}
			};

			if (!window._fbq) {
				window._fbq = n;
			}

			n.push = n;
			n.loaded = true;
			n.version = '2.0';
			n.queue = [];

			var script = document.createElement('script');
			script.async = true;
			script.src = 'https://connect.facebook.net/en_US/fbevents.js';

			var first = document.getElementsByTagName('script')[0];
			first.parentNode.insertBefore(script, first);

			window.fbq('init', cfg.pixelId);
		}

		return true;
	}

	function trackLead(journey) {
		if (loadPixel()) {
			// Only Lead is sent. Amelia's own integration already sends InitiateCheckout, and Purchase is never sent.
			window.fbq('track', 'Lead', {}, { eventID: 'tprlt-' + journey });
		}
	}

	function pick(data) {
		var booking = (data && data.booking) || {};
		var customer = booking.customer || (data && data.customer) || {};
		var service = (data && data.service) || {};

		return {
			amelia_booking_id: booking.id,
			service_id: service.id || booking.serviceId,
			service_name: service.name,
			first_name: customer.firstName,
			last_name: customer.lastName,
			email: customer.email,
			phone: customer.phone
		};
	}

	// Resolves to { journey, result } or null. Never rejects, so the booking flow is never blocked.
	function send(event, fields) {
		var email = fields.email ? String(fields.email).trim() : '';

		if (!cfg.restUrl || !email) {
			return Promise.resolve(null);
		}

		var journey = journeyId();
		var body = {
			event: event,
			journey_id: journey,
			first_name: fields.first_name,
			last_name: fields.last_name,
			email: email,
			phone: fields.phone,
			service_name: fields.service_name,
			service_id: fields.service_id,
			amelia_booking_id: fields.amelia_booking_id,
			attribution: hasConsent() ? readAttribution() : null
		};

		return fetch(cfg.restUrl, {
			method: 'POST',
			credentials: 'same-origin',
			keepalive: true,
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': cfg.nonce
			},
			body: JSON.stringify(body)
		})
			.then(function (response) {
				return response.ok ? response.json() : null;
			})
			.then(function (result) {
				return result ? { journey: journey, result: result } : null;
			})
			.catch(function () {
				return null;
			});
	}

	// Amelia calls ameliaActions[name](success, error, data). The handler must call success (or chain to the previous handler), or the booking flow stalls.
	function registerHook(name, handler) {
		window.ameliaActions = window.ameliaActions || {};

		var previous = window.ameliaActions[name];

		window.ameliaActions[name] = function (success, error, data) {
			try {
				handler(data);
			} catch (e) {
				// Tracking errors must never block the booking.
			}

			if (typeof previous === 'function') {
				return previous(success, error, data);
			}

			if (typeof success === 'function') {
				success();
			}
		};
	}

	captureAttribution();

	registerHook('InitiateCheckout', function (data) {
		send('checkout_started', pick(data)).then(function (sent) {
			if (sent && sent.result.created) {
				trackLead(sent.journey);
			}
		});
	});

	registerHook('beforeBooking', function (data) {
		send('booking_submitted', pick(data));
		endJourney();
	});
})();
