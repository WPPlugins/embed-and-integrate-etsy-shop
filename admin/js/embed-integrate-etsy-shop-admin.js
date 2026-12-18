(function ($) {
	'use strict';

	var VALID_TABS = { welcome: true, 'whats-new': true, plans: true };
	var plansReadyPollTimer = null;
	var plansScriptFailed = false;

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
			startPlansReadyPoll(true);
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

	function isPlansPanelVisible() {
		var panel = document.querySelector('[data-ee-tab-panel="plans"]');
		return !!(panel && !panel.hidden);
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

	function isPlansEmbedMounted(container) {
		var shadowRoot = container.shadowRoot;
		var root;

		if (!shadowRoot) {
			return false;
		}

		root = shadowRoot.querySelector('.embed360-plans-root');
		if (!root) {
			return false;
		}

		return !!root.querySelector('table, button, a[href]');
	}

	function isPlansEmbedDomReady(container) {
		var root;

		if (!isPlansEmbedMounted(container)) {
			return false;
		}

		if (!isPlansPanelVisible()) {
			return false;
		}

		root = container.shadowRoot.querySelector('.embed360-plans-root');
		return !!(root && root.offsetHeight >= 200);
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
		$wrap.find('.ee-plans-embed__error').prop('hidden', true);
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
		$wrap.find('.ee-plans-embed__error').prop('hidden', false);
		$wrap.find('.ee-plans-embed__error-text').text(message);
	}

	function resetPlansEmbedLoading() {
		var $wrap = $('#ee-plans-embed');

		// Never hide the error once the script is known to have failed to load.
		if (!$wrap.length || plansScriptFailed) {
			return;
		}

		$wrap.addClass('is-loading').removeClass('is-ready is-error');
		$wrap.find('.ee-plans-embed__loading').attr('aria-busy', 'true');
		$wrap.find('.ee-plans-embed__mount').attr('aria-hidden', 'true');
		$wrap.find('.ee-plans-embed__error').prop('hidden', true);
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

	// Fail fast if the Plans script itself can't be loaded (network error, 401/404 from the
	// app origin, blocked request) instead of waiting out the full polling timeout.
	document.addEventListener('error', function (event) {
		var target = event.target;

		if (!target || target.tagName !== 'SCRIPT' || typeof ee_embed_admin === 'undefined' || !ee_embed_admin.plansScriptUrl) {
			return;
		}

		if (target.src && target.src.indexOf(ee_embed_admin.plansScriptUrl) === 0) {
			plansScriptFailed = true;
			if (plansReadyPollTimer) {
				window.clearInterval(plansReadyPollTimer);
				plansReadyPollTimer = null;
			}
			markPlansEmbedError();
		}
	}, true);

	function startPlansReadyPoll(resetError) {
		var $wrap = $('#ee-plans-embed');
		var attempts = 0;

		// The script already failed to load, so polling can never succeed; keep showing the error.
		if (plansScriptFailed) {
			markPlansEmbedError();
			return;
		}
		var maxAttempts = 120;

		if (!$wrap.length || $wrap.hasClass('is-ready')) {
			return;
		}

		if (resetError && $wrap.hasClass('is-error')) {
			if (plansReadyPollTimer) {
				window.clearInterval(plansReadyPollTimer);
				plansReadyPollTimer = null;
			}
			resetPlansEmbedLoading();
		}

		if (updatePlansEmbedState()) {
			return;
		}

		if (plansReadyPollTimer) {
			return;
		}

		plansReadyPollTimer = window.setInterval(function () {
			if (!isPlansPanelVisible()) {
				return;
			}

			attempts += 1;

			if (updatePlansEmbedState() || attempts >= maxAttempts) {
				window.clearInterval(plansReadyPollTimer);
				plansReadyPollTimer = null;

				if (!$wrap.hasClass('is-ready')) {
					markPlansEmbedError();
				}
			}
		}, 500);
	}

	function watchPlansEmbedMount() {
		var $wrap = $('#ee-plans-embed');

		if (!$wrap.length) {
			return;
		}

		resetPlansEmbedLoading();

		if (typeof ee_embed_admin !== 'undefined' && ee_embed_admin.plansErrorMessage) {
			$wrap.attr('data-error-message', ee_embed_admin.plansErrorMessage);
		}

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

		if (isPlansPanelVisible()) {
			startPlansReadyPoll(false);
		}
	}

	$(document).on('click', '.ee-Header-nav .ee-menuItem[data-ee-tab]', function (e) {
		e.preventDefault();
		setActiveTab(readTabId($(this)));
	});

	$(document).on('click', '#ee-plans-embed-retry', function (e) {
		e.preventDefault();

		// A script that failed to load only recovers with a fresh page load.
		if (plansScriptFailed) {
			window.location.reload();
			return;
		}

		startPlansReadyPoll(true);
	});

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

		var $button = $(this);
		var $helper = $('.ee-field-description-helper');
		var input_token = $('#user_token').val();
		var originalLabel = $button.text();

		if ($button.data('eeSaving')) {
			return;
		}

		$button.data('eeSaving', true).attr('aria-busy', 'true').text(ee_embed_admin.savingLabel || 'Saving\u2026');

		$.post(ee_embed_admin.ajaxurl, {
			action: 'save_user_token',
			nonce: ee_embed_admin.saveTokenNonce,
			token: input_token
		})
			.done(function (response) {
				if (response && response.success === false) {
					$helper.text(ee_embed_admin.saveTokenError || 'Could not save the token. Please try again.');
					return;
				}

				$helper.text('Token was saved successfully.');
				if ($.trim(input_token) !== '') {
					revealShopSetupAfterToken();
				}
			})
			.fail(function () {
				$helper.text(ee_embed_admin.saveTokenError || 'Could not save the token. Please try again.');
			})
			.always(function () {
				$button.data('eeSaving', false).removeAttr('aria-busy').text(originalLabel);
			});
	});

	function revealShopSetupAfterToken() {
		$('#ee-create-shop-page').prop('hidden', false);
		$('#ee-setup-wizard-before-token').prop('hidden', true);
		$('#ee-setup-wizard-after-token').prop('hidden', false);
	}

	function showShopPageResult(payload) {
		var viewUrl = payload.view_url || '';
		var editUrl = payload.edit_url || '';
		var createdMessage = (typeof ee_embed_admin !== 'undefined' && ee_embed_admin.shopPageCreated)
			? ee_embed_admin.shopPageCreated
			: 'Your shop page is ready.';
		var menuAddedMessage = (typeof ee_embed_admin !== 'undefined' && ee_embed_admin.shopPageMenuAdded)
			? ee_embed_admin.shopPageMenuAdded
			: 'Added to your menu.';
		var navHint = (typeof ee_embed_admin !== 'undefined' && ee_embed_admin.shopPageNavHint)
			? ee_embed_admin.shopPageNavHint
			: 'Add this page to your site menu in Appearance → Editor → Navigation (or Appearance → Menus).';

		$('#ee-create-shop-page-form').prop('hidden', true);
		$('#ee-create-shop-page-result').prop('hidden', false);
		$('#ee-shop-page-ready').text(createdMessage);
		$('#ee-shop-page-view').attr('href', viewUrl);
		$('#ee-shop-page-edit').attr('href', editUrl);

		if (payload.menu_added) {
			$('#ee-shop-page-menu-note').text(menuAddedMessage).prop('hidden', false);
		} else {
			$('#ee-shop-page-menu-note').prop('hidden', true).text('');
		}

		if (!payload.has_classic_menus) {
			$('#ee-shop-page-nav-hint').text(navHint).prop('hidden', false);
		} else {
			$('#ee-shop-page-nav-hint').prop('hidden', true);
		}
	}

	$(document).on('click', '#ee-create-shop-page-button', function (e) {
		e.preventDefault();

		if (typeof ee_embed_admin === 'undefined' || !ee_embed_admin.createShopNonce) {
			return;
		}

		var $button = $(this);
		var $status = $('#ee-create-shop-page-status');
		var errorMessage = ee_embed_admin.createShopError || 'Could not create the shop page. Please try again.';

		$button.prop('disabled', true);
		$status.removeClass('is-error').text('');

		$.post(ee_embed_admin.ajaxurl || ajaxurl, {
			action: 'ee_create_shop_page',
			nonce: ee_embed_admin.createShopNonce,
			add_to_menu: $('#ee-add-to-menu').is(':checked') ? '1' : '0',
			menu_id: $('#ee-shop-menu-id').val() || '0'
		})
			.done(function (response) {
				if (!response || !response.success || !response.data) {
					$status.addClass('is-error').text(
						(response && response.data && response.data.message) ? response.data.message : errorMessage
					);
					$button.prop('disabled', false);
					return;
				}

				showShopPageResult(response.data);
			})
			.fail(function (xhr) {
				var message = errorMessage;
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					message = xhr.responseJSON.data.message;
				}
				$status.addClass('is-error').text(message);
				$button.prop('disabled', false);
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
