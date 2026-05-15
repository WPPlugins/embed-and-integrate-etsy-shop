(function ($) {
	'use strict';

	var VALID_TABS = { welcome: true, 'whats-new': true };

	function dismissWhatsNewModal() {
		if (typeof ee_embed_admin === 'undefined' || !ee_embed_admin.whatsNewDismissNonce) {
			return;
		}
		$.post(ee_embed_admin.ajaxurl, {
			action: 'ee_dismiss_whats_new_modal',
			nonce: ee_embed_admin.whatsNewDismissNonce
		});
	}

	function setActiveTab(tabId, updateHash) {
		if (!VALID_TABS[tabId]) {
			tabId = 'welcome';
		}

		$('.ee-menuItem[data-ee-tab]').removeClass('isActive');
		$('.ee-menuItem[data-ee-tab="' + tabId + '"]').addClass('isActive');

		$('[data-ee-tab-panel]').each(function () {
			var $panel = $(this);
			var isActive = $panel.data('ee-tab-panel') === tabId;
			$panel.toggleClass('is-active', isActive);
			$panel.prop('hidden', !isActive);
		});

		if (updateHash !== false) {
			window.location.hash = tabId;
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

	$(document).on('click', '.ee-menuItem[data-ee-tab]', function (e) {
		e.preventDefault();
		setActiveTab($(this).data('ee-tab'));
	});

	$(document).on('click', '[data-ee-modal-close], [data-ee-modal-dismiss]', function () {
		closeWhatsNewModal(true);
	});

	$(document).on('click', '[data-ee-modal-see-all]', function () {
		closeWhatsNewModal(true);
		setActiveTab('whats-new');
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

		if ($('#ee-whats-new-modal').length && initialTab === 'welcome') {
			openWhatsNewModal();
		}
	});
})(jQuery);
