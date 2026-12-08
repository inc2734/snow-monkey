<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 */

use Framework\Helper;

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

/**
 * Generate php file for Helper::load_files().
 *
 * @param string  $directory_slug     The directory slug.
 * @param boolean $exclude_underscore Return true if exclude underscore.
 * @throws Exception If the write operation fails.
 */
function generate_load_files_target( $directory_slug, $exclude_underscore = false ) {
	if ( ! $directory_slug ) {
		return false;
	}

	$template_directory = dirname( __DIR__ );
	$directory_slug     = ltrim( $directory_slug, DIRECTORY_SEPARATOR );
	$directory          = $template_directory . DIRECTORY_SEPARATOR . $directory_slug;
	$files              = Helper::get_files( $directory, $exclude_underscore );

	$save_dir = $template_directory . '/assets/load-files-target';
	if ( ! is_dir( $save_dir ) ) {
		mkdir( $save_dir, 0755, true );
	}
	if ( ! is_writable( $save_dir ) ) {
		throw new Exception( 'generate-load-files-target: The directory isn\'t writable. ' . print_r( stat( $save_dir ), true ) );
	}

	$bundle_file = $save_dir . DIRECTORY_SEPARATOR . sha1( $directory_slug ) . '.php';
	if ( file_exists( $bundle_file ) ) {
		unlink( $bundle_file );
	}

	if ( ! $files ) {
		return false;
	}

	usort(
		$files,
		static function ( $first, $second ) {
			$depth_order = substr_count( $first, DIRECTORY_SEPARATOR ) <=> substr_count( $second, DIRECTORY_SEPARATOR );
			if ( 0 !== $depth_order ) {
				return $depth_order;
			}

			// Compare directory names before descending into their contents.
			return strcmp(
				str_replace( DIRECTORY_SEPARATOR, "\0", $first ),
				str_replace( DIRECTORY_SEPARATOR, "\0", $second )
			);
		}
	);

	$files = array_map(
		function( $file ) use ( $template_directory ) {
			return str_replace( array( $template_directory . DIRECTORY_SEPARATOR, '.php' ), '', $file );
		},
		$files
	);

	file_put_contents(
		$bundle_file,
		"<?php\nreturn [\n",
		FILE_APPEND | LOCK_EX
	);
	foreach ( $files as $file ) {
		file_put_contents(
			$bundle_file,
			"'" . $file . "',\n",
			FILE_APPEND | LOCK_EX
		);
	}
	file_put_contents(
		$bundle_file,
		"];\n",
		FILE_APPEND | LOCK_EX
	);

	if ( ! file_exists( $bundle_file ) || ! file_get_contents( $bundle_file ) ) {
		throw new Exception( 'generate-load-files-target: Failed to write. ' . print_r( stat( $bundle_file ), true ) );
	}
	error_log( 'Wrote ' . $bundle_file . PHP_EOL );
}

generate_load_files_target( 'app/setup', true );
generate_load_files_target( 'app/widget', true );
generate_load_files_target( 'app/customizer', true );
generate_load_files_target( 'assets/css/app/foundation' );
generate_load_files_target( 'assets/css/app/object/component' );
generate_load_files_target( 'assets/css/app/object/project' );
generate_load_files_target( 'assets/css/custom-widgets' );
