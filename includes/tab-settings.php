<?php
/*
	settings tab - lets the admin define the default account/branch/folder/
	file and output-formatting options used by the [github-file] shortcode,
	and provides a button to clear the cache of previously fetched files.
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

$settings = get_settings();
?>

<p><?php esc_html_e( 'These are the default values used by the [github-file] shortcode when a given attribute isn\'t supplied in the shortcode itself. Every value below (except "repository", which has no default) can also be overridden per-shortcode.', 'azrcrv-gghf' ); ?></p>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_save_settings" />
	<?php wp_nonce_field( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ); ?>

	<table class="form-table azrcrv-gghf-settings" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><label for="default_account"><?php esc_html_e( 'Default Account', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="default_account" value="<?php echo esc_attr( $settings['default_account'] ); ?>" class="regular-text" id="default_account" />
					<p class="description"><?php esc_html_e( 'Default GitHub account.', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="default_folder"><?php esc_html_e( 'Default Folder', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="default_folder" value="<?php echo esc_attr( $settings['default_folder'] ); ?>" class="regular-text" id="default_folder" />
					<p class="description"><?php esc_html_e( 'Default GitHub folder (only required if file not in root).', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="default_branch"><?php esc_html_e( 'Default Branch', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="default_branch" value="<?php echo esc_attr( $settings['default_branch'] ); ?>" class="regular-text" id="default_branch" />
					<p class="description"><?php esc_html_e( 'Default GitHub branch. Many repositories now default to "main" rather than "master" - check the repository if the file cannot be found.', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="default_file"><?php esc_html_e( 'Default File', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="default_file" value="<?php echo esc_attr( $settings['default_file'] ); ?>" class="regular-text" id="default_file" />
					<p class="description"><?php esc_html_e( 'Default GitHub file.', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Output HTML as text?', 'azrcrv-gghf' ); ?></th>
				<td>
					<fieldset><legend class="screen-reader-text"><span><?php esc_html_e( 'HTML output as text', 'azrcrv-gghf' ); ?></span></legend>
						<label for="html_as_text"><input name="html_as_text" type="checkbox" id="html_as_text" value="1" <?php checked( 1, (int) $settings['html_as_text'] ); ?> /><?php esc_html_e( 'Output HTML as simple text', 'azrcrv-gghf' ); ?></label>
					</fieldset>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Output shortcodes as text?', 'azrcrv-gghf' ); ?></th>
				<td>
					<fieldset><legend class="screen-reader-text"><span><?php esc_html_e( 'Shortcode output as text', 'azrcrv-gghf' ); ?></span></legend>
						<label for="shortcodes_as_text"><input name="shortcodes_as_text" type="checkbox" id="shortcodes_as_text" value="1" <?php checked( 1, (int) $settings['shortcodes_as_text'] ); ?> /><?php esc_html_e( 'Output shortcodes as simple text', 'azrcrv-gghf' ); ?></label>
					</fieldset>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="start_from_section"><?php esc_html_e( 'Start reading from...', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="start_from_section" value="<?php echo esc_attr( $settings['start_from_section'] ); ?>" class="regular-text" id="start_from_section" />
					<p class="description"><?php esc_html_e( 'Start reading file from section of text such as "== Description ==".', 'azrcrv-gghf' ); ?></p>
					<p class="description"><?php esc_html_e( 'If the entered text cannot be found, the whole file is read.', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="wordpress_titles"><?php esc_html_e( 'ClassicPress titles?', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<select name="wordpress_titles" id="wordpress_titles">
						<option value="convert" <?php selected( $settings['wordpress_titles'], 'convert' ); ?>><?php esc_html_e( 'Convert using settings below', 'azrcrv-gghf' ); ?></option>
						<option value="remove" <?php selected( $settings['wordpress_titles'], 'remove' ); ?>><?php esc_html_e( 'Remove from output', 'azrcrv-gghf' ); ?></option>
						<option value="leave" <?php selected( $settings['wordpress_titles'], 'leave' ); ?>><?php esc_html_e( 'Leave in output untouched', 'azrcrv-gghf' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'What should be done with ==ClassicPress titles==? If "Convert" is selected, the settings below will be used.', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="heading3"><?php esc_html_e( 'Convert Heading "=" to:', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="heading3" value="<?php echo esc_attr( $settings['heading3'] ); ?>" class="regular-text" id="heading3" />
					<p class="description"><?php esc_html_e( 'Convert "=" heading to markdown tag such as "#####".', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="heading2"><?php esc_html_e( 'Convert Heading "==" to:', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="heading2" value="<?php echo esc_attr( $settings['heading2'] ); ?>" class="regular-text" id="heading2" />
					<p class="description"><?php esc_html_e( 'Convert "==" heading to markdown tag such as "###".', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="heading1"><?php esc_html_e( 'Convert Heading "===" to:', 'azrcrv-gghf' ); ?></label></th>
				<td>
					<input type="text" name="heading1" value="<?php echo esc_attr( $settings['heading1'] ); ?>" class="regular-text" id="heading1" />
					<p class="description"><?php esc_html_e( 'Convert "===" heading to markdown tag such as "#".', 'azrcrv-gghf' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>

	<?php submit_button( __( 'Save Settings', 'azrcrv-gghf' ) ); ?>
</form>

<hr />

<h2><?php esc_html_e( 'Cached Files', 'azrcrv-gghf' ); ?></h2>
<p><?php esc_html_e( 'Fetched files are cached for a period of time so that a page using the [github-file] shortcode does not fetch from GitHub on every single page view. If you have just updated the source file on GitHub and want visitors to see the change immediately, clear the cache below.', 'azrcrv-gghf' ); ?></p>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="azrcrv-gghf-clear-cache-form">
	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_clear_cache" />
	<?php wp_nonce_field( PLUGIN_HYPHEN . '-clear-cache', PLUGIN_HYPHEN . '-nonce' ); ?>
	<?php submit_button( __( 'Clear Cached Files', 'azrcrv-gghf' ), 'secondary', 'submit', false, array( 'id' => 'azrcrv-gghf-clear-cache-button' ) ); ?>
</form>
