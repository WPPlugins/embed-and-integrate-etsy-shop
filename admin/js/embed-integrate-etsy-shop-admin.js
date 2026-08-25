(function ($) {
	'use strict';

	var VALID_TABS = { welcome: true, 'whats-new': true, plans: true };

	function dismissWhatsNewModal() {
		if (typeof ee_embed_admin === 'undefined' || !ee_embed_admin.whatsNewDismissNonce) {
			return;
		}
		$.post(ee_embed_admin.ajaxurl, {
			action: 'ee_dismiss_whats_new_modal',
			nonce: ee_embed_admin.whatsNewDismissNonce
		});
	}

	function readTabId($el) {
		return $el.attr('data-ee-tab') || '';
	}

	function readPanelId($panel) {
		return $panel.attr('data-ee-tab-panel') || '';
	}

	function setActiveTab(tabId, updateHash) {
		if (!VALID_TABS[tabId]) {
			tabId = 'welcome';
		}

		$('.ee-menuItem[data-ee-tab]').removeClass('isActive');
		$('.ee-menuItem[data-ee-tab="' + tabId + '"]').addClass('isActive');

		$('[data-ee-tab-panel]').each(function () {
			var $panel = $(this);
			var isActive = readPanelId($panel) === tabId;
			$panel.toggleClass('is-active', isActive);
			$panel.prop('hidden', !isActive);
		});

		if (tabId === 'plans') {
			prefetchPlansEmbedData();
			updatePlansEmbedState();
			trimPlansEmbedPadding();
		}

		if (updateHash !== false && window.location.hash.replace(/^#/, '') !== tabId) {
			if (window.history && window.history.replaceState) {
				window.history.replaceState(null, '', '#' + tabId);
			} else {
				window.location.hash = tabId;
			}
		}
	}

	function closeWhatsNewModal(persistDismiss) {
		var $modal = $('#ee-whats-new-modal');
		if (!$modal.length) {
			return;
		}
		$modal.prop('hidden', true);
		$('body').removeClass('ee-whats-new-modal-open');
		if (persistDismiss) {
			dismissWhatsNewModal();
		}
	}

	function openWhatsNewModal() {
		var $modal = $('#ee-whats-new-modal');
		if (!$modal.length || $modal.prop('hidden') === false) {
			return;
		}
		$modal.prop('hidden', false);
		$('body').addClass('ee-whats-new-modal-open');
		$modal.find('.ee-whats-new-modal__close').trigger('focus');
	}

	function tabFromHash() {
		var hash = window.location.hash.replace(/^#/, '');
		return VALID_TABS[hash] ? hash : 'welcome';
	}

	function prefetchPlansEmbedData() {
		if (window.__eePlansDataPrefetchStarted || typeof ee_embed_admin === 'undefined' || !ee_embed_admin.plansDataUrl) {
			return;
		}

		window.__eePlansDataPrefetchStarted = true;

		fetch(ee_embed_admin.plansDataUrl, {
			method: 'GET',
			credentials: 'omit',
			mode: 'cors',
			headers: {
				Accept: 'application/json'
			}
		}).catch(function () {
			window.__eePlansDataPrefetchStarted = false;
		});
	}

	function schedulePlansEmbedWarmup() {
		var run = function () {
			prefetchPlansEmbedData();
		};

		if (window.requestIdleCallback) {
			window.requestIdleCallback(run, { timeout: 1500 });
			return;
		}

		window.setTimeout(run, 200);
	}

	function trimPlansEmbedPadding() {
		document.querySelectorAll('[data-embed360-plans]').forEach(function (container) {
			var shadowRoot = container.shadowRoot;
			if (!shadowRoot || shadowRoot.getElementById('ee-plans-embed-reset')) {
				return;
			}

			var style = document.createElement('style');
			style.id = 'ee-plans-embed-reset';
			style.textContent = '.embed360-plans-root{padding:0 !important;}';
			shadowRoot.appendChild(style);
		});
	}

	function isPlansEmbedError(container) {
		var shadowRoot = container.shadowRoot;
		var mountNode;

		if (!shadowRoot) {
			return false;
		}

		mountNode = shadowRoot.getElementById('embed360-plans-shadow-root');
		return !!(mountNode && mountNode.textContent.indexOf('Unable to load plans') !== -1);
	}

	function isPlansEmbedDomReady(container) {
		var shadowRoot = container.shadowRoot;
		var root;

		if (!shadowRoot) {
			return false;
		}

		root = shadowRoot.querySelector('.embed360-plans-root');
		if (!root) {
			return false;
		}

		if (root.offsetHeight < 200) {
			return false;
		}

		return !!root.querySelector('table, button, a[href]');
	}

	function waitForShadowStylesheets(shadowRoot) {
		return new Promise(function (resolve) {
			var links = shadowRoot.querySelectorAll('link[rel="stylesheet"]');
			var pending = 0;

			if (!links.length) {
				window.setTimeout(resolve, 0);
				return;
			}

			links.forEach(function (link) {
				if (link.sheet) {
					return;
				}

				pending += 1;
				link.addEventListener('load', onStylesheetDone, { once: true });
				link.addEventListener('error', onStylesheetDone, { once: true });
			});

			if (pending === 0) {
				resolve();
				return;
			}

			function onStylesheetDone() {
				pending -= 1;
				if (pending <= 0) {
					resolve();
				}
			}
		});
	}

	function waitForNextFrames(frameCount) {
		return new Promise(function (resolve) {
			function step(remaining) {
				if (remaining <= 0) {
					resolve();
					return;
				}

				window.requestAnimationFrame(function () {
					step(remaining - 1);
				});
			}

			step(frameCount);
		});
	}

	function markPlansEmbedReady() {
		var $wrap = $('#ee-plans-embed');

		if (!$wrap.length || $wrap.hasClass('is-ready')) {
			return true;
		}

		$wrap.addClass('is-ready').removeClass('is-loading is-error');
		$wrap.find('.ee-plans-embed__loading').attr('aria-busy', 'false');
		$wrap.find('.ee-plans-embed__mount').attr('aria-hidden', 'false');
		trimPlansEmbedPadding();
		return true;
	}

	function markPlansEmbedError() {
		var $wrap = $('#ee-plans-embed');
		var message = (typeof ee_embed_admin !== 'undefined' && ee_embed_admin.plansErrorMessage)
			? ee_embed_admin.plansErrorMessage
			: 'Unable to load plans right now. Please refresh or try again.';

		$wrap
			.addClass('is-error')
			.removeClass('is-loading is-ready')
			.attr('data-error-message', message);
		$wrap.find('.ee-plans-embed__loading').attr('aria-busy', 'false');
		$wrap.find('.ee-plans-embed__mount').attr('aria-hidden', 'true');
	}

	function tryRevealPlansEmbed(container) {
		var $wrap = $('#ee-plans-embed');

		if (!$wrap.length || $wrap.hasClass('is-ready') || $wrap.hasClass('is-error')) {
			return;
		}

		if (container.__eePlansRevealPending) {
			return;
		}

		if (isPlansEmbedError(container)) {
			markPlansEmbedReady();
			return;
		}

		if (!isPlansEmbedDomReady(container)) {
			return;
		}

		container.__eePlansRevealPending = true;

		waitForShadowStylesheets(container.shadowRoot)
			.then(function () {
				return waitForNextFrames(2);
			})
			.then(function () {
				if (isPlansEmbedError(container) || isPlansEmbedDomReady(container)) {
					markPlansEmbedReady();
				}
			})
			.finally(function () {
				container.__eePlansRevealPending = false;
			});
	}

	function updatePlansEmbedState() {
		var container = document.querySelector('#ee-plans-embed [data-embed360-plans]');

		if (!container) {
			return false;
		}

		tryRevealPlansEmbed(container);
		return $('#ee-plans-embed').hasClass('is-ready');
	}

	function watchPlansEmbedMount() {
		var $wrap = $('#ee-plans-embed');

		if (!$wrap.length) {
			return;
		}

		$wrap.addClass('is-loading').removeClass('is-ready is-error');
		$wrap.find('.ee-plans-embed__mount').attr('aria-hidden', 'true');

		if (typeof ee_embed_admin !== 'undefined' && ee_embed_admin.plansErrorMessage) {
			$wrap.attr('data-error-message', ee_embed_admin.plansErrorMessage);
		}

		if (updatePlansEmbedState()) {
			return;
		}

		var attempts = 0;
		var maxAttempts = 120;
		var pollTimer = window.setInterval(function () {
			attempts += 1;

			if (updatePlansEmbedState() || attempts >= maxAttempts) {
				window.clearInterval(pollTimer);

				if (!$wrap.hasClass('is-ready')) {
					markPlansEmbedError();
				}
			}
		}, 500);

		document.querySelectorAll('[data-embed360-plans]').forEach(function (container) {
			if (container.__eePlansEmbedObserved) {
				return;
			}

			container.__eePlansEmbedObserved = true;

			var onContainerChange = function () {
				updatePlansEmbedState();
				trimPlansEmbedPadding();
			};

			var containerObserver = new MutationObserver(onContainerChange);
			containerObserver.observe(container, {
				attributes: true,
				attributeFilter: ['data-embed360-plans-mounted']
			});

			var watchShadowRoot = function () {
				if (!container.shadowRoot || container.__eePlansShadowObserved) {
					return;
				}

				container.__eePlansShadowObserved = true;

				var shadowObserver = new MutationObserver(function () {
					updatePlansEmbedState();
					trimPlansEmbedPadding();
				});

				shadowObserver.observe(container.shadowRoot, {
					childList: true,
					subtree: true
				});

				updatePlansEmbedState();
				trimPlansEmbedPadding();
			};

			watchShadowRoot();

			var shadowPoll = window.setInterval(function () {
				watchShadowRoot();

				if ($wrap.hasClass('is-ready') || $wrap.hasClass('is-error')) {
					window.clearInterval(shadowPoll);
				}
			}, 200);
		});
	}

	$(document).on('click', '.ee-Header-nav .ee-menuItem[data-ee-tab]', function (e) {
		e.preventDefault();
		setActiveTab(readTabId($(this)));
	});

	$(document).on('mouseenter focus', '.ee-Header-nav .ee-menuItem[data-ee-tab="plans"]', prefetchPlansEmbedData);

	$(document).on('click', '[data-ee-modal-close], [data-ee-modal-dismiss]', function () {
		closeWhatsNewModal(true);
	});

	$(document).on('click', '[data-ee-modal-see-all]', function () {
		closeWhatsNewModal(true);
		setActiveTab('whats-new');
	});

	$(window).on('hashchange', function () {
		setActiveTab(tabFromHash(), false);
	});

	$(document).on('keydown', function (e) {
		if (e.key === 'Escape' && !$('#ee-whats-new-modal').prop('hidden')) {
			closeWhatsNewModal(true);
		}
	});

	$(document).on('click', '#validate-token-button', function (e) {
		e.preventDefault();

		var input_token = $('#user_token').val();
		var data = {
			action: 'save_user_token',
			token: input_token
		};

		$.post(ajaxurl, data)
			.done(function () {
				$('.ee-field-description-helper').html('Token was saved successfully.');
			});
	});

	$(function () {
		var initialTab = tabFromHash();
		setActiveTab(initialTab, false);
		schedulePlansEmbedWarmup();
		watchPlansEmbedMount();

		if ($('#ee-whats-new-modal').length && initialTab === 'welcome') {
			openWhatsNewModal();
		}
	});
})(jQuery);
