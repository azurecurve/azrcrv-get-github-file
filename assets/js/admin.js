/**
 * Admin settings-page behaviour — vanilla JS (no jQuery dependency).
 *
 * The only interactive behaviour this plugin needs beyond the shared tab
 * component (admin-standard.js) is a confirmation prompt before clearing
 * the cache of previously fetched GitHub files.
 */
document.addEventListener( 'DOMContentLoaded', function () {
	'use strict';

	var clearCacheForm = document.getElementById( 'azrcrv-gghf-clear-cache-form' );

	if ( ! clearCacheForm ) {
		return;
	}

	clearCacheForm.addEventListener( 'submit', function ( e ) {
		var confirmed = window.confirm( azrcrvGghfAdmin.confirmClearCache );

		if ( ! confirmed ) {
			e.preventDefault();
		}
	} );

} );
