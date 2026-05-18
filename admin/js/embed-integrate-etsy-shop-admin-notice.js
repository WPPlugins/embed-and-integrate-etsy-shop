(function ($) {
	'use strict';

	$(document).on(
		'click',
		'.ee-listings-genie-admin-notice-wrap .notice-dismiss',
		function () {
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
