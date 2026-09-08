<?php
/*
	setup - registration of activation/deactivation hooks, actions,
	filters and the shortcode. The admin_post_azrcrv_gghf_save_settings and
	admin_post_azrcrv_gghf_clear_cache handlers are registered directly in
	functions-settings.php, alongside the functions they call.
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

// Activation / deactivation.
register_activation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\activate_plugin' );
register_deactivation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\deactivate_plugin' );

// Admin menu.
add_action( 'admin_menu', __NAMESPACE__ . '\\create_admin_menu' );
// Registered against this plugin's own basename-specific hook (rather than
// the generic 'plugin_action_links' filter the pre-2.0.0 plugin used) so
// this callback only runs for this plugin's row on the Plugins list page.
add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), __NAMESPACE__ . '\\add_plugin_action_link' );

// Update Manager: tell it where to find this plugin's own icon/banner
// images (assets/images) rather than falling back to a generic default.
$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url', __NAMESPACE__ . '\\custom_image_url' );

// Admin assets.
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_assets' );

// Front-end assets.
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_frontend_assets' );

// Language.
add_action( 'plugins_loaded', __NAMESPACE__ . '\\load_languages' );

// Shortcode.
add_shortcode( 'github-file', __NAMESPACE__ . '\\get_github_file_shortcode' );
