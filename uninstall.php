<?php

// Check that code was called from ClassicPress with uninstallation constant declared.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Hard-coded rather than referencing the plugin's constants: ClassicPress
// calls uninstall.php standalone, without loading the main plugin file
// first, so those constants are never defined here. This is the literal
// option name the plugin has always stored its settings under (see
// SETTINGS_OPTION_NAME in the main plugin file).
//
// NOTE: the pre-2.0.0 plugin deleted the option 'azrcrv-gff' here instead
// of 'azrcrv-gghf' - a copy-paste leftover from the Gallery From Folder
// plugin's uninstaller - so this plugin's own settings were never actually
// removed on uninstall. Fixed below.
$option_name          = 'azrcrv-gghf';
$cache_transient_like = '\_transient\_azrcrv\_gghf\_%';
$cache_timeout_like   = '\_transient\_timeout\_azrcrv\_gghf\_%';

/**
 * Delete the plugin's own option and cached-file transients for the
 * current site. This plugin has no database table and no cron event, so
 * there is nothing else to clean up.
 */
function azrcrv_gghf_uninstall_cleanup( $option_name, $cache_transient_like, $cache_timeout_like ) {
	global $wpdb;

	delete_option( $option_name );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- no core API for bulk-deleting transients by prefix; uninstall.php also has no access to the plugin's own transient-clearing function.
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $cache_transient_like ) );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $cache_timeout_like ) );
}

// Remove from single site.
if ( ! is_multisite() ) {

	azrcrv_gghf_uninstall_cleanup( $option_name, $cache_transient_like, $cache_timeout_like );

	// Remove from every site on a multisite network.
} else {
	global $wpdb;

	$site_ids         = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
	$original_site_id = get_current_blog_id();

	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );

		azrcrv_gghf_uninstall_cleanup( $option_name, $cache_transient_like, $cache_timeout_like );
	}

	switch_to_blog( $original_site_id );
}
