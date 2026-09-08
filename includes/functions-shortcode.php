<?php
/*
	[github-file] shortcode - fetches a file from a GitHub repository (via
	raw.githubusercontent.com) and outputs it, with optional trimming to a
	starting section, optional conversion/removal of "== ClassicPress-style
	==" headings into markdown headings, and optional escaping of HTML/
	shortcodes found in the fetched content.

	Fetching is done via wp_remote_get() (the WordPress/ClassicPress HTTP
	API) rather than file_get_contents() against a hand-built URL string -
	this respects site-configured HTTP proxies/timeouts, distinguishes
	between "couldn't reach GitHub" and "GitHub returned an error", and
	doesn't depend on the server's allow_url_fopen setting. A successful
	fetch is cached in a transient (see get_cache_ttl()) so that a page
	containing this shortcode doesn't make a fresh outbound HTTP request to
	GitHub on every single page view.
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
 * How long a successfully fetched file is cached for, in seconds. Default
 * one hour; filterable so a site that edits its GitHub source frequently
 * can shorten it (or a site that never changes it can lengthen it) without
 * needing to use the "Clear cached files" button every time.
 */
function get_cache_ttl() {
	/**
	 * Filters how long (in seconds) a fetched GitHub file is cached for.
	 *
	 * @param int $ttl Cache lifetime in seconds. Default HOUR_IN_SECONDS.
	 */
	return (int) apply_filters( 'azrcrv_gghf_cache_ttl', HOUR_IN_SECONDS );
}

/**
 * How long, in seconds, to wait for GitHub to respond before giving up.
 * Filterable for slower/less reliable hosting environments.
 */
function get_fetch_timeout() {
	/**
	 * Filters the timeout (in seconds) used when fetching a file from GitHub.
	 *
	 * @param int $timeout Timeout in seconds. Default 10.
	 */
	return (int) apply_filters( 'azrcrv_gghf_fetch_timeout', 10 );
}

/**
 * Build the transient key used to cache a given fetch URL under. Kept short
 * (an md5 hash) since the full "_transient_" + key is limited by WordPress
 * to 172 characters, and a raw.githubusercontent.com URL (account/repo/
 * branch/folder/file) can comfortably exceed that on its own.
 */
function get_cache_key( $url ) {
	return CACHE_TRANSIENT_PREFIX . md5( $url );
}

/**
 * Delete every transient this plugin has cached a fetched file under.
 * There is no core API for "delete transients matching a prefix", so this
 * runs a direct, tightly-scoped query against wp_options - the standard
 * pattern used across the ClassicPress/WordPress plugin ecosystem for
 * clearing a plugin's own transients in bulk.
 */
function clear_all_cached_files() {
	global $wpdb;

	$like = $wpdb->esc_like( '_transient_' . CACHE_TRANSIENT_PREFIX ) . '%';
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- no core API for bulk-deleting transients by prefix.

	$like_timeout = $wpdb->esc_like( '_transient_timeout_' . CACHE_TRANSIENT_PREFIX ) . '%';
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $like_timeout ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- no core API for bulk-deleting transients by prefix.
}

/**
 * Fetch a file's raw content from GitHub, using the transient cache when
 * available. Returns the file content as a string on success, or a
 * WP_Error on failure (unreachable host, timeout, non-200 response, etc).
 * Errors are never cached, so the next page view retries the fetch.
 */
function fetch_github_file( $account, $repository, $branch, $folder, $file ) {

	// Each path segment is encoded independently (rather than encoding the
	// whole assembled path in one go) so that a legitimate multi-level
	// folder value such as "docs/guides" keeps its slash as a path
	// separator instead of being encoded into "%2F".
	$folder_segments = array();
	if ( '' !== $folder ) {
		foreach ( explode( '/', trim( $folder, '/' ) ) as $segment ) {
			if ( '' !== $segment ) {
				$folder_segments[] = rawurlencode( $segment );
			}
		}
	}
	$encoded_folder = ! empty( $folder_segments ) ? implode( '/', $folder_segments ) . '/' : '';

	$url = sprintf(
		'https://raw.githubusercontent.com/%s/%s/%s/%s%s',
		rawurlencode( $account ),
		rawurlencode( $repository ),
		rawurlencode( $branch ),
		$encoded_folder,
		rawurlencode( $file )
	);

	$cache_key = get_cache_key( $url );
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		return $cached;
	}

	$response = wp_remote_get(
		$url,
		array(
			'timeout' => get_fetch_timeout(),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$response_code = wp_remote_retrieve_response_code( $response );

	if ( 200 !== (int) $response_code ) {
		return new \WP_Error(
			'azrcrv_gghf_fetch_failed',
			sprintf(
				/* translators: %d: HTTP response code returned by GitHub. */
				__( 'GitHub returned an error (HTTP %d) while fetching this file. Please check the account, repository, branch, folder and file name are correct.', 'azrcrv-gghf' ),
				(int) $response_code
			)
		);
	}

	$content = wp_remote_retrieve_body( $response );

	set_transient( $cache_key, $content, get_cache_ttl() );

	return $content;
}

/**
 * The [github-file] shortcode handler.
 */
function get_github_file_shortcode( $atts ) {

	$options = get_settings();

	$args = shortcode_atts(
		array(
			'account'          => $options['default_account'],
			'branch'           => $options['default_branch'],
			'folder'           => $options['default_folder'],
			'file'             => $options['default_file'],
			'repository'       => '',
			'startfrom'        => $options['start_from_section'],
			'htmlastext'       => $options['html_as_text'],
			'shortcodesastext' => $options['shortcodes_as_text'],
			'wordpresstitles'  => $options['wordpress_titles'],
		),
		$atts,
		'github-file'
	);

	$account          = $args['account'];
	$repository       = $args['repository'];
	$branch           = $args['branch'];
	$folder           = $args['folder'];
	$file             = $args['file'];
	$startfrom        = $args['startfrom'];
	$htmlastext       = $args['htmlastext'];
	// Fixes a bug present since the pre-2.0.0 plugin: this previously read
	// $args['htmlastext'] a second time instead of $args['shortcodesastext'],
	// so the "Output shortcodes as text?" setting/attribute never actually
	// took effect.
	$shortcodesastext = $args['shortcodesastext'];
	$wordpresstitles  = $args['wordpresstitles'];

	if ( '' === trim( (string) $account ) || '' === trim( (string) $repository ) ) {
		return '<div class="azrcrv-gghf">' . esc_html__( 'Please specify at least an account and a repository for the github-file shortcode.', 'azrcrv-gghf' ) . '</div>';
	}

	$fetched = fetch_github_file( $account, $repository, $branch, $folder, $file );

	if ( is_wp_error( $fetched ) ) {
		return '<div class="azrcrv-gghf">' . esc_html( $fetched->get_error_message() ) . '</div>';
	}

	$lines = explode( "\n", $fetched );
	$output = array();

	// An empty $startfrom means "no start-from filter, output the whole
	// file" - so output collection should begin immediately rather than
	// waiting for a line that trims to an empty string (which is what the
	// pre-2.0.0 plugin did: with the default, un-overridden $startfrom of
	// '', it would only start collecting output once it happened to reach
	// a genuinely blank line, silently dropping everything before it).
	$started = ( '' === trim( (string) $startfrom ) );

	foreach ( $lines as $line ) {

		$line = trim( $line );

		if ( $line === $startfrom ) {
			$started = true;
		}

		if ( $started ) {
			if ( substr( $line, -3 ) === '===' && 'convert' === $wordpresstitles ) {
				$line = substr( $line, 3, -3 );
				$line = esc_html( $options['heading1'] ) . ' ' . $line;
			} elseif ( substr( $line, -2 ) === '==' && 'convert' === $wordpresstitles ) {
				$line = substr( $line, 2, -2 );
				$line = esc_html( $options['heading2'] ) . ' ' . $line;
			} elseif ( substr( $line, -1 ) === '=' && 'convert' === $wordpresstitles ) {
				$line = substr( $line, 1, -1 );
				$line = esc_html( $options['heading3'] ) . ' ' . $line;
			} elseif ( 'remove' === $wordpresstitles && substr( $line, -1 ) === '=' ) {
				$line = '';
			}

			$output[] = $line;
		}
	}

	if ( ! $started ) {
		$output[] = $fetched;
	}

	$output = implode( "\n", $output );

	if ( 1 === (int) $shortcodesastext ) {
		global $shortcode_tags;
		foreach ( $shortcode_tags as $shortcode => $function ) {
			$quoted = preg_quote( $shortcode, '/' );
			// [shortcode parameters]content[/shortcode]
			$output = preg_replace( "/\[$quoted (.*?)\](.*?)\[\/$quoted\]/", "[[$shortcode $1]]$2[[$shortcode]]", $output );
			// [shortcode parameters]
			$output = preg_replace( "/\[$quoted (.*?)\]/", "[[$shortcode $1]]", $output );
			// [shortcode=value]
			$output = preg_replace( "/\[$quoted=(.*?)\]/", "[[$shortcode=$1]]", $output );
			// [shortcode]
			$output = preg_replace( "/\[$quoted\]/", "[[$shortcode]]", $output );
		}
	}

	if ( 1 === (int) $htmlastext ) {
		$output = str_replace( '<', '&lt;', str_replace( '>', '&gt;', $output ) );
	}

	return '<div class="azrcrv-gghf" markdown="1">' . $output . '</div>';
}
