/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — Pure Vanilla JS Explicit Widget Engine
 *
 * Originally created by popcorner (https://github.com/popcorner/discuz_recaptcha)
 * Refactored & maintained for Discuz! X5.0 by Discuz! TH (https://www.discuzth.com)
 * Repository: https://github.com/jaideejung007/discuz_recaptcha
 *
 * @package cdc_recaptcha
 * @author popcorner (Original Author)
 * @maintainer jaideejung007 — Discuz! TH (https://www.discuzth.com)
 * @copyright 2019 popcorner; 2027 Discuz! TH
 * @license https://www.apache.org/licenses/LICENSE-2.0 Apache License 2.0
 * @version 2.0.4
 */

(function (window, document) {
	'use strict';

	if (window.dzthRecaptcha && window.dzthRecaptcha.__initialized) {
		return;
	}

	/**
	 * Provider Adapter สำหรับ Google reCAPTCHA v2
	 * สำหรับการต่อยอดเป็น Cloudflare Turnstile ให้สลับเฉพาะออบเจกต์ PROVIDER นี้
	 */
	var PROVIDER = {
		id: 'recaptcha',
		globalCallback: 'dzthRecaptchaOnload',
		isReady: function () {
			return typeof window.grecaptcha !== 'undefined' && typeof window.grecaptcha.render === 'function';
		},
		render: function (container, opts) {
			return window.grecaptcha.render(container, {
				sitekey: opts.sitekey,
				theme: opts.theme,
				size: opts.size,
				tabindex: opts.tabindex,
				callback: opts.onSuccess,
				'expired-callback': opts.onExpired,
				'error-callback': opts.onError
			});
		},
		reset: function (widgetId) {
			if (typeof window.grecaptcha !== 'undefined' && typeof window.grecaptcha.reset === 'function') {
				window.grecaptcha.reset(widgetId);
			}
		}
	};

	var widgets = {};
	var pendingQueue = [];
	var apiRequested = false;

	function getText(jsKey, fallback) {
		if (typeof window.$L === 'function') {
			var translated = window.$L(jsKey);
			if (translated && translated !== jsKey) {
				return translated;
			}
		}
		return fallback || '';
	}

	function parseRgbLuminance(bgColor) {
		if (!bgColor || bgColor === 'transparent') {
			return null;
		}
		var m = bgColor.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)(?:\s*,\s*([\d.]+))?\s*\)/i);
		if (!m) {
			return null;
		}
		if (typeof m[4] !== 'undefined' && parseFloat(m[4]) === 0) {
			return null;
		}
		var r = parseInt(m[1], 10) / 255;
		var g = parseInt(m[2], 10) / 255;
		var b = parseInt(m[3], 10) / 255;
		return 0.2126 * r + 0.7152 * g + 0.0722 * b;
	}

	function detectTheme(mode, showEl) {
		if (mode === 'light' || mode === 'dark') {
			return mode;
		}
		var body = document.body;
		if (body && (body.classList.contains('dzth_hei') || body.classList.contains('comiis_hei'))) {
			return 'dark';
		}
		if (typeof window.getComputedStyle === 'function') {
			var el = showEl || body;
			var depth = 0;
			while (el && el.nodeType === 1 && depth < 12) {
				var lum = parseRgbLuminance(window.getComputedStyle(el).backgroundColor);
				if (lum !== null) {
					return lum < 0.5 ? 'dark' : 'light';
				}
				el = el.parentNode;
				depth++;
			}
			if (body) {
				var bodyLum = parseRgbLuminance(window.getComputedStyle(body).backgroundColor);
				if (bodyLum !== null) {
					return bodyLum < 0.5 ? 'dark' : 'light';
				}
			}
		}
		if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
			return 'dark';
		}
		return 'light';
	}

	function detectSize(mode, isMobile, showEl) {
		if (mode === 'normal' || mode === 'compact') {
			return mode;
		}
		var vw = window.innerWidth || document.documentElement.clientWidth || 1024;
		if (vw < 360 || (isMobile && vw < 390)) {
			return 'compact';
		}
		if (showEl && typeof showEl.closest === 'function') {
			var box = showEl.closest('.comiis_login_from, .dzth_login_from, .fwin, .rfm');
			if (box && box.clientWidth > 0 && box.clientWidth < 310) {
				return 'compact';
			}
		}
		return 'normal';
	}

	function createHiddenInput(name, value, id) {
		var input = document.createElement('input');
		input.type = 'hidden';
		input.name = name;
		input.value = value;
		if (id) {
			input.id = id;
		}
		return input;
	}

	function ensureApiLoaded(apiUrl) {
		if (PROVIDER.isReady() || apiRequested || !apiUrl) {
			return;
		}
		apiRequested = true;
		var script = document.createElement('script');
		script.type = 'text/javascript';
		script.src = apiUrl;
		script.async = true;
		script.defer = true;
		script.onerror = function () {
			apiRequested = false;
			for (var i = 0; i < pendingQueue.length; i++) {
				showFallback(pendingQueue[i]);
			}
		};
		(document.head || document.getElementsByTagName('head')[0] || document.body).appendChild(script);
	}

	function showFallback(idhash) {
		var state = widgets[idhash];
		if (!state || state.rendered) {
			return;
		}
		var cfg = state.config;
		var statusEl = state.statusEl;
		if (!statusEl) {
			return;
		}
		statusEl.innerHTML = '';
		statusEl.className = 'dzth-cap__status dzth-cap__status--error';

		var msgEl = document.createElement('span');
		msgEl.className = 'dzth-cap__error-text';
		msgEl.textContent = cfg.errormsg || getText('cdc_rc_error', '');
		statusEl.appendChild(msgEl);

		if (cfg.loadicon === 2) {
			var spinner = document.createElement('span');
			spinner.className = 'dzth-cap__spinner';
			spinner.setAttribute('aria-hidden', 'true');
			statusEl.appendChild(spinner);
		}
		if (cfg.helpicon === 2 && state.helpEl) {
			state.helpEl.style.display = '';
		}
	}

	function setNotice(idhash, text) {
		var state = widgets[idhash];
		if (!state || !state.noticeEl) {
			return;
		}
		if (!text) {
			state.noticeEl.textContent = '';
			state.noticeEl.style.display = 'none';
			return;
		}
		state.noticeEl.textContent = text;
		state.noticeEl.style.display = '';
	}

	function setCheckState(idhash, passed) {
		var checkEl = document.getElementById('checkseccodeverify_' + idhash);
		if (!checkEl) {
			return;
		}
		checkEl.innerHTML = passed ? '<i class="fico-check_right fic4 fc-v fnmr vm"></i>' : '';
	}

	function clearVerifyValue(idhash) {
		var verifyEl = document.getElementById('seccodeverify_' + idhash);
		if (verifyEl) {
			verifyEl.value = '';
		}
		setCheckState(idhash, false);
	}

	function bindAutoRefresh(idhash) {
		var state = widgets[idhash];
		if (!state || !state.config.autoref) {
			return;
		}
		var verifyEl = document.getElementById('seccodeverify_' + idhash);
		var form = verifyEl ? verifyEl.form : null;
		if (!form && state.showEl && typeof state.showEl.closest === 'function') {
			form = state.showEl.closest('form');
		}
		if (!form) {
			return;
		}
		var boundAttr = 'data-dzth-cap-bound-' + idhash;
		if (form.getAttribute(boundAttr) === '1') {
			return;
		}
		form.setAttribute(boundAttr, '1');

		var scheduleReset = function () {
			var currentVerify = document.getElementById('seccodeverify_' + idhash);
			if (!currentVerify || currentVerify.value === '') {
				return;
			}
			window.setTimeout(function () {
				window.dzthRecaptcha.reset(idhash);
			}, state.config.refdelay || 2000);
		};

		form.addEventListener('submit', scheduleReset, false);

		// รองรับการส่งฟอร์มผ่าน .formdialog บน Discuz! X5.0 Mobile Touch
		if (state.config.isMobile) {
			form.addEventListener('click', function (evt) {
				var target = evt.target;
				if (!target) {
					return;
				}
				var btn = typeof target.closest === 'function' ? target.closest('.formdialog') : null;
				if (btn) {
					scheduleReset();
				}
			}, false);
		}
	}

	function buildHelpControl(cfg, helpTipEl) {
		var helpType = cfg.helptype;
		var hasLink = (helpType === 0 || helpType === 3) && cfg.helplink;
		var hasHover = !cfg.isMobile && (helpType === 1 || helpType === 3);
		var hasClick = helpType === 2 || (cfg.isMobile && (helpType === 1 || helpType === 3));

		var el = document.createElement(hasLink ? 'a' : 'button');
		el.className = 'dzth-cap__btn dzth-cap__btn--help';
		el.textContent = getText('cdc_rc_help', cfg.lang && cfg.lang.help ? cfg.lang.help : '?');

		if (hasLink) {
			el.href = cfg.helplink;
			if (/^https?:\/\//i.test(cfg.helplink)) {
				el.target = '_blank';
				el.rel = 'noopener noreferrer';
			}
		} else {
			el.type = 'button';
		}

		if (cfg.helpcont) {
			el.title = cfg.helpcont;
			if (hasHover && typeof window.showTip === 'function') {
				el.setAttribute('tip', cfg.helpcont);
				el.addEventListener('mouseover', function () {
					window.showTip(el);
				}, false);
			} else if (hasClick && !hasLink) {
				el.addEventListener('click', function (evt) {
					evt.preventDefault();
					if (helpTipEl) {
						helpTipEl.style.display = helpTipEl.style.display === 'none' ? '' : 'none';
					}
				}, false);
			}
		}
		return el;
	}

	function prepareContainer(showEl, cfg) {
		var idhash = cfg.idhash;
		var modid = cfg.modid || '';

		if (showEl.getAttribute('data-dzth-cap-init') === '1') {
			var existingSlot = document.getElementById('vseccode_' + idhash);
			if (existingSlot) {
				return existingSlot;
			}
		}

		if (cfg.isMobile) {
			showEl.innerHTML = '';
			showEl.classList.add('dzth-cap-host', 'dzth-cap-host--mobile');
			showEl.appendChild(createHiddenInput('seccodehash', idhash));
			showEl.appendChild(createHiddenInput('seccodemodid', modid));
			showEl.appendChild(createHiddenInput('seccodeverify', '', 'seccodeverify_' + idhash));

			var mobileSlot = document.createElement('span');
			mobileSlot.id = 'vseccode_' + idhash;
			mobileSlot.className = 'dzth-cap-slot';
			showEl.appendChild(mobileSlot);
			showEl.setAttribute('data-dzth-cap-init', '1');
			return mobileSlot;
		}

		var rawTpl = (window.seccheck_tpl && typeof window.seccheck_tpl[idhash] === 'string') ? window.seccheck_tpl[idhash] : '';
		var sectpl = rawTpl !== '' ? rawTpl.replace(/<hash>/g, 'code' + idhash).replace(/_menu/g, '_hidden') : '';
		var sectplcode = sectpl !== '' ? sectpl.split('<sec>') : ['<br />', ': ', '<br />', ''];
		while (sectplcode.length < 4) {
			sectplcode.push('');
		}

		var labelId = 'dzth_rc_label_' + idhash;
		var tailPart = sectplcode[2] === '<br />' ? '' : sectplcode[2];
		var slotHtml = sectplcode[0]
			+ '<span id="' + labelId + '" class="dzth-cap-label"></span>'
			+ sectplcode[1]
			+ '<input name="seccodehash" type="hidden" value="' + idhash + '" />'
			+ '<input name="seccodemodid" type="hidden" value="' + modid + '" />'
			+ '<input name="seccodeverify" id="seccodeverify_' + idhash + '" type="hidden" value="" />'
			+ '<span id="checkseccodeverify_' + idhash + '" class="dzth-cap-check"></span>'
			+ '<span id="vseccode_' + idhash + '" class="dzth-cap-slot"></span>'
			+ tailPart
			+ sectplcode[3];

		showEl.innerHTML = slotHtml;
		showEl.classList.add('dzth-cap-host');
		showEl.setAttribute('data-dzth-cap-init', '1');

		var labelEl = document.getElementById(labelId);
		if (labelEl) {
			labelEl.textContent = cfg.label || '';
		}
		return document.getElementById('vseccode_' + idhash);
	}

	function renderWidget(idhash) {
		var state = widgets[idhash];
		if (!state || state.rendered || !state.widgetBox) {
			return;
		}
		if (!PROVIDER.isReady()) {
			if (pendingQueue.indexOf(idhash) === -1) {
				pendingQueue.push(idhash);
			}
			ensureApiLoaded(state.config.apiUrl);
			return;
		}

		var cfg = state.config;
		var theme = detectTheme(cfg.theme, state.showEl);
		var size = detectSize(cfg.size, cfg.isMobile, state.showEl);

		try {
			state.widgetId = PROVIDER.render(state.widgetBox, {
				sitekey: cfg.sitekey,
				theme: theme,
				size: size,
				tabindex: cfg.tabindex || 0,
				onSuccess: function (token) {
					var verifyEl = document.getElementById('seccodeverify_' + idhash);
					if (verifyEl) {
						verifyEl.value = token || '';
					}
					setCheckState(idhash, Boolean(token));
					setNotice(idhash, '');
				},
				onExpired: function () {
					clearVerifyValue(idhash);
					setNotice(idhash, getText('cdc_rc_expired', ''));
				},
				onError: function () {
					clearVerifyValue(idhash);
					setNotice(idhash, cfg.errormsg || getText('cdc_rc_error', ''));
				}
			});
			state.rendered = true;
			if (state.timer) {
				window.clearTimeout(state.timer);
				state.timer = null;
			}
			if (state.statusEl) {
				state.statusEl.style.display = 'none';
			}
		} catch (e) {
			showFallback(idhash);
		}
	}

	function mount(idhash) {
		if (!idhash) {
			return;
		}
		var mountEl = document.getElementById('dzth_rc_mount_' + idhash);
		if (!mountEl || mountEl.getAttribute('data-mounted') === '1') {
			return;
		}
		var cfgText = mountEl.getAttribute('data-config');
		if (!cfgText) {
			return;
		}
		var cfg;
		try {
			cfg = JSON.parse(cfgText);
		} catch (e) {
			return;
		}
		mountEl.setAttribute('data-mounted', '1');

		var showEl = document.getElementById('seccode_' + idhash);
		if (!showEl) {
			return;
		}

		if (widgets[idhash] && widgets[idhash].timer) {
			window.clearTimeout(widgets[idhash].timer);
		}

		var slotEl = prepareContainer(showEl, cfg);
		if (!slotEl) {
			return;
		}

		slotEl.innerHTML = '';

		var root = document.createElement('div');
		root.className = 'dzth-cap' + (cfg.isMobile ? ' dzth-cap--mobile' : '');
		root.addEventListener('click', function (evt) {
			evt.stopPropagation();
		}, false);

		var mainRow = document.createElement('div');
		mainRow.className = 'dzth-cap__main';

		var widgetBox = document.createElement('div');
		widgetBox.id = 'dzth_rc_widget_' + idhash;
		widgetBox.className = 'dzth-cap__widget';
		mainRow.appendChild(widgetBox);

		var statusEl = document.createElement('div');
		statusEl.className = 'dzth-cap__status';
		if (cfg.loadicon > 0) {
			var spinner = document.createElement('span');
			spinner.className = 'dzth-cap__spinner';
			spinner.setAttribute('aria-hidden', 'true');
			statusEl.appendChild(spinner);

			var loadText = document.createElement('span');
			loadText.className = 'dzth-cap__loading-text';
			loadText.textContent = getText('cdc_rc_loading', cfg.lang && cfg.lang.loading ? cfg.lang.loading : '');
			statusEl.appendChild(loadText);
		}
		mainRow.appendChild(statusEl);
		root.appendChild(mainRow);

		var noticeEl = document.createElement('div');
		noticeEl.className = 'dzth-cap__notice';
		noticeEl.style.display = 'none';
		root.appendChild(noticeEl);

		var helpTipEl = document.createElement('div');
		helpTipEl.className = 'dzth-cap__helptip';
		helpTipEl.style.display = 'none';
		helpTipEl.textContent = cfg.helpcont || '';

		var toolsEl = document.createElement('div');
		toolsEl.className = 'dzth-cap__tools';
		var hasTools = false;

		if (cfg.refresh) {
			var refreshBtn = document.createElement('button');
			refreshBtn.type = 'button';
			refreshBtn.className = 'dzth-cap__btn dzth-cap__btn--refresh';
			refreshBtn.textContent = getText('cdc_rc_refresh', cfg.lang && cfg.lang.refresh ? cfg.lang.refresh : 'Refresh');
			refreshBtn.addEventListener('click', function (evt) {
				evt.preventDefault();
				window.dzthRecaptcha.reset(idhash);
			}, false);
			toolsEl.appendChild(refreshBtn);
			hasTools = true;
		}

		var helpEl = null;
		if (cfg.helpicon > 0) {
			helpEl = buildHelpControl(cfg, helpTipEl);
			if (cfg.helpicon === 2) {
				helpEl.style.display = 'none';
			}
			toolsEl.appendChild(helpEl);
			hasTools = true;
		}

		if (hasTools) {
			root.appendChild(toolsEl);
		}
		if (cfg.helpcont) {
			root.appendChild(helpTipEl);
		}

		slotEl.appendChild(root);

		var state = {
			idhash: idhash,
			config: cfg,
			showEl: showEl,
			widgetBox: widgetBox,
			statusEl: statusEl,
			noticeEl: noticeEl,
			helpEl: helpEl,
			widgetId: null,
			rendered: false,
			timer: null
		};
		widgets[idhash] = state;

		if (cfg.delaytime >= 0) {
			state.timer = window.setTimeout(function () {
				showFallback(idhash);
			}, cfg.delaytime);
		}

		bindAutoRefresh(idhash);
		renderWidget(idhash);
	}

	function reset(idhash) {
		var state = widgets[idhash];
		if (!state) {
			return;
		}
		clearVerifyValue(idhash);
		setNotice(idhash, '');
		if (state.rendered && state.widgetId !== null) {
			try {
				PROVIDER.reset(state.widgetId);
			} catch (e) {
				if (typeof window.updateseccode === 'function') {
					window.updateseccode(idhash);
				}
			}
		} else {
			renderWidget(idhash);
		}
	}

	function scanAll() {
		var nodes = document.querySelectorAll('.dzth-cap-mount[data-idhash]:not([data-mounted="1"])');
		for (var i = 0; i < nodes.length; i++) {
			var idhash = nodes[i].getAttribute('data-idhash');
			if (idhash) {
				mount(idhash);
			}
		}
	}

	window[PROVIDER.globalCallback] = function () {
		var queue = pendingQueue.slice();
		pendingQueue = [];
		for (var i = 0; i < queue.length; i++) {
			renderWidget(queue[i]);
		}
	};

	window.dzthRecaptcha = {
		__initialized: true,
		providerId: PROVIDER.id,
		mount: mount,
		reset: reset,
		scanAll: scanAll
	};

	scanAll();
})(window, document);
