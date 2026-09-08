<?php
/*
	admin & front-end script/style enqueue functions. Admin assets are only
	loaded on this plugin's own admin screen (or the shared azurecurve
	cross-plugin menu page); the front-end stylesheet is loaded on every
	front-end page load, since it's a single, trivial CSS rule and the
	[github-file] shortcode can appear in places (widgets, template code via
	do_shortcode()) that a content-based has_shortcode() check would miss.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\GetGitHubFile;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Enqueue admin CSS/JS, only on this plugin's own admin page or the shared
 * azurecurve cross-plugin menu page (both of which can render the
 * azrcrv-ui-tabs component and the plugin-index grid).
 */
function enqueue_admin_assets( $hook ) {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page identifier, not a state-changing action.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( PLUGIN_HYPHEN !== $page && 'azrcrv-plugin-menu' !== $page ) {
		return;
	}

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin-standard',
		plugins_url( 'assets/css/admin-standard.css', PLUGIN_FILE ),
		array(),
		'2.0.0'
	);

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin-pluginmenu',
		plugins_url( 'assets/css/admin-pluginmenu.css', PLUGIN_FILE ),
		array(),
		'2.0.0'
	);

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin',
		plugins_url( 'assets/css/admin.css', PLUGIN_FILE ),
		array( PLUGIN_HYPHEN . '-admin-standard' ),
		'2.0.0'
	);

	wp_enqueue_script(
		PLUGIN_HYPHEN . '-admin-standard',
		plugins_url( 'assets/js/admin-standard.js', PLUGIN_FILE ),
		array(),
		'2.0.0',
		true
	);

	wp_enqueue_script(
		PLUGIN_HYPHEN . '-admin',
		plugins_url( 'assets/js/admin.js', PLUGIN_FILE ),
		array( PLUGIN_HYPHEN . '-admin-standard' ),
		'2.0.0',
		true
	);

	wp_localize_script(
		PLUGIN_HYPHEN . '-admin',
		'azrcrvGghfAdmin',
		array(
			'confirmClearCache' => esc_html__( 'Clear all cached GitHub files? The next page view for each [github-file] shortcode will re-fetch from GitHub.', 'azrcrv-gghf' ),
		)
	);
}

/**
 * Enqueue the front-end stylesheet for [github-file] shortcode output.
 *
 * The fetched file is markdown/plain text separated only by "\n"
 * characters; without this rule the output would render as one unbroken
 * block with no visible line breaks, since browsers collapse plain
 * newlines inside HTML. See assets/css/frontend.css for details.
 */
function enqueue_frontend_assets() {

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-frontend',
		plugins_url( 'assets/css/frontend.css', PLUGIN_FILE ),
		array(),
		'2.0.0'
	);
}
