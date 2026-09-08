<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-gghf' ); ?></h2>

<p><?php esc_html_e( 'This plugin fetches the content of a file from a public GitHub repository and outputs it wherever you place the [github-file] shortcode.', 'azrcrv-gghf' ); ?></p>

<p><?php esc_html_e( 'Output is in markdown - use a plugin such as Markdown by azurecurve to convert it to HTML if needed.', 'azrcrv-gghf' ); ?></p>

<h3><?php esc_html_e( 'Shortcode attributes', 'azrcrv-gghf' ); ?></h3>
<p><?php esc_html_e( 'Every attribute below is optional and falls back to the matching default configured on the Settings tab, except "repository" which has no default and must always be supplied.', 'azrcrv-gghf' ); ?></p>
<ul>
	<li><code>account</code> - <?php esc_html_e( 'account on GitHub', 'azrcrv-gghf' ); ?></li>
	<li><code>repository</code> - <?php esc_html_e( 'name of the GitHub repository (required, no default)', 'azrcrv-gghf' ); ?></li>
	<li><code>branch</code> - <?php esc_html_e( 'branch to get the file from', 'azrcrv-gghf' ); ?></li>
	<li><code>folder</code> - <?php esc_html_e( 'folder containing the file', 'azrcrv-gghf' ); ?></li>
	<li><code>file</code> - <?php esc_html_e( 'file to get from the GitHub repository', 'azrcrv-gghf' ); ?></li>
	<li><code>startfrom</code> - <?php esc_html_e( 'text in the file to start outputting from, e.g. "# Description"', 'azrcrv-gghf' ); ?></li>
	<li><code>htmlastext</code> - <?php esc_html_e( '1 to output HTML as text, 0 to output as HTML', 'azrcrv-gghf' ); ?></li>
	<li><code>shortcodesastext</code> - <?php esc_html_e( '1 to output shortcodes as text, 0 to output as an active shortcode', 'azrcrv-gghf' ); ?></li>
	<li><code>wordpresstitles</code> - <?php esc_html_e( 'convert, remove, or leave', 'azrcrv-gghf' ); ?></li>
</ul>

<h3><?php esc_html_e( 'Example', 'azrcrv-gghf' ); ?></h3>
<p><code>[github-file account="azurecurve" branch="master" repository="azrcrv-get-github-file"]</code></p>

<h3><?php esc_html_e( 'Caching', 'azrcrv-gghf' ); ?></h3>
<p>
	<?php esc_html_e( 'Fetched files are cached for a period of time so pages using this shortcode don\'t fetch from GitHub on every page view. If the source file has changed on GitHub and you want the change to show immediately, use the "Clear Cached Files" button on the Settings tab.', 'azrcrv-gghf' ); ?>
</p>
