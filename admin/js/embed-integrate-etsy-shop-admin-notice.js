(function ($) {
	'use strict';

	$(document).on(
		'click',
		'.ee-listings-genie-admin-notice-wrap .ee-lg-banner__dismiss',
		function () {
			var $notice = $(this).closest('.ee-listings-genie-admin-notice-wrap');

			$notice.fadeTo(100, 0, function () {
				$notice.slideUp(100, function () {
					$notice.remove();
				});
			});

			if (typeof ee_embed_admin === 'undefined') {
				return;
			}

			$.post(ee_embed_admin.ajaxurl, {
				action: 'ee_dismiss_listings_genie_notice',
				nonce: ee_embed_admin.listingsGenieDismissNonce
			});
		}
	);
})(jQuery);
