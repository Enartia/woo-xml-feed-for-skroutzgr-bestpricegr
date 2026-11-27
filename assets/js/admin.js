/* global jQuery */
( function ( $ ) {
	'use strict';

	$( function () {
		if ( typeof $.fn.selectWoo === 'function' ) {
			$( '.skroutz_bestprice.form-table select' ).selectWoo();
		}

		$( document ).on( 'change', '.toggle_gtin', function () {
			$( '.gtin' ).toggle( $( '.toggle_gtin:checked' ).length > 0 );
		} );
	} );
}( jQuery ) );
