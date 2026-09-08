<?php
/*
	settings functions - the plugin's configuration is stored as a single
	option, shaped as:

	array(
		'default_account'     => '',
		'default_branch'      => 'master',
		'default_folder'      => '',
		'default_file'        => 'README.md',
		'html_as_text'        => 1,
		'shortcodes_as_text'  => 1,
		'wordpress_titles'    => 'remove',
		'heading1'            => '#####',
		'heading2'            => '###',
		'heading3'            => '#',
		'start_from_section'  => '',
	)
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
 * Render the admin page (Settings/Instructions/Other Plugins, in tabs).
 */
function display_admin_page() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-gghf' ) );
	}

	echo '<div class="wrap ' . esc_attr( PLUGIN_HYPHEN ) . '-wrap">';
	echo '<h1>';
		echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="' . esc_attr( DEVELOPER_NAME ) . '" /></a>';
		echo esc_html( get_admin_page_title() );
	echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag, not a state-changing action.
	if ( isset( $_GET[ PLUGIN_HYPHEN . '-message' ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$message_key = sanitize_key( wp_unslash( $_GET[ PLUGIN_HYPHEN . '-message' ] ) );
		render_admin_notice( $message_key );
	}

	require_once __DIR__ . '/tabs-output.php';

	echo '</div>';
}

/**
 * Show a dismissible admin notice for a given message key, set via a
 * redirect query arg after a save or cache-clear action.
 */
function render_admin_notice( $message_key ) {

	$messages = array(
		'settings-saved' => array( 'success', __( 'Settings saved.', 'azrcrv-gghf' ) ),
		'cache-cleared'  => array( 'success', __( 'Cached files cleared.', 'azrcrv-gghf' ) ),
		'invalid-nonce'  => array( 'error', __( 'Security check failed - please try again.', 'azrcrv-gghf' ) ),
	);

	if ( ! isset( $messages[ $message_key ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $message_key ];
	$css_class            = 'success' === $type ? 'notice-success' : 'notice-error';

	echo '<div class="notice ' . esc_attr( $css_class ) . ' is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Build a redirect URL back to the admin page with a status message.
 */
function redirect_with_message( $message_key, $extra_args = array() ) {
	$args = array_merge(
		array(
			'page'                      => PLUGIN_HYPHEN,
			PLUGIN_HYPHEN . '-message' => $message_key,
		),
		$extra_args
	);
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * The plugin's built-in default values - unchanged from the pre-2.0.0
 * plugin, so upgrading keeps the same defaults.
 */
function get_builtin_settings() {
	return array(
		'default_account'    => '',
		'default_branch'     => 'master',
		'default_folder'     => '',
		'default_file'       => 'README.md',
		'html_as_text'       => 1,
		'shortcodes_as_text' => 1,
		'wordpress_titles'   => 'remove',
		'heading1'           => '#####',
		'heading2'           => '###',
		'heading3'           => '#',
		'start_from_section' => '',
	);
}

/**
 * Get the saved settings, merged over the built-in defaults so every key is
 * always present even for a fresh install - fixes a bug in the pre-2.0.0
 * plugin where a fresh install's un-set option (get_option() returning
 * false) was read from directly, producing PHP warnings on every load of a
 * never-configured settings page.
 */
function get_settings() {
	$stored = get_option( SETTINGS_OPTION_NAME, array() );

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	return wp_parse_args( $stored, get_builtin_settings() );
}

/**
 * Persist the settings.
 */
function save_settings( $settings ) {
	update_option( SETTINGS_OPTION_NAME, $settings );
}

/**
 * Build a sanitized settings array from a submitted settings form ($_POST).
 * $post_data is expected to already have been through wp_unslash() by the
 * caller (see handle_save_settings()) - sanitize_text_field() alone does
 * not undo the slashing ClassicPress/WordPress applies to $_POST, so
 * skipping wp_unslash() first (as the pre-2.0.0 plugin did) could leave
 * stray backslashes in saved values that contained a quote or backslash.
 */
function sanitize_settings_from_post( $post_data ) {

	$text_fields = array( 'default_account', 'default_branch', 'default_folder', 'default_file', 'start_from_section', 'heading1', 'heading2', 'heading3' );

	$settings = array();

	foreach ( $text_fields as $field ) {
		$settings[ $field ] = isset( $post_data[ $field ] ) ? sanitize_text_field( $post_data[ $field ] ) : '';
	}

	$settings['html_as_text']       = isset( $post_data['html_as_text'] ) ? 1 : 0;
	$settings['shortcodes_as_text'] = isset( $post_data['shortcodes_as_text'] ) ? 1 : 0;

	$allowed_wordpress_titles = array( 'convert', 'remove', 'leave' );
	$settings['wordpress_titles'] = ( isset( $post_data['wordpress_titles'] ) && in_array( $post_data['wordpress_titles'], $allowed_wordpress_titles, true ) )
		? $post_data['wordpress_titles']
		: 'remove';

	return $settings;
}

/**
 * Handle the "Save Settings" form on the Settings tab.
 */
function handle_save_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-gghf' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce already verified above.
	$settings = sanitize_settings_from_post( wp_unslash( $_POST ) );

	save_settings( $settings );

	redirect_with_message( 'settings-saved' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_settings', __NAMESPACE__ . '\\handle_save_settings' );

/**
 * Handle the "Clear cached files" button on the Settings tab - deletes
 * every transient this plugin has cached a fetched GitHub file under (see
 * includes/functions-shortcode.php), so the next page view re-fetches from
 * GitHub instead of serving a stale cached copy.
 */
function handle_clear_cache() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-gghf' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-clear-cache', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	clear_all_cached_files();

	redirect_with_message( 'cache-cleared' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_clear_cache', __NAMESPACE__ . '\\handle_clear_cache' );
