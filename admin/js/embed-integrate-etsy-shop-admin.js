(function( $ ) {
	'use strict';

	$( document ).on( 'click', '.ee-listings-genie-admin-notice-wrap .notice-dismiss', function () {
		if ( typeof ee_embed_admin === 'undefined' ) {
			return;
		}
		$.post( ee_embed_admin.ajaxurl, {
			action: 'ee_dismiss_listings_genie_notice',
			nonce: ee_embed_admin.listingsGenieDismissNonce
		} );
	} );

    jQuery(document).on('click', '#validate-token-button', function (e) {
		e.preventDefault();
		
		var input_token = jQuery('#user_token').val();

        var data = {
			action: "save_user_token",
			token: input_token
		  };

		jQuery
		.post(ajaxurl, data, function () {})
		.done(function (results) {
			jQuery('.ee-field-description').html('Token was saved successfully.');
		});

	});
	
})( jQuery );
