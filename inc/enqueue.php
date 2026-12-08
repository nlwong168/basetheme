<?php
/**
 * Front-end assets. Everything is compiled into assets/dist by `npm run build`.
 *
 * filemtime() is used as the version so the browser cache busts every time you recompile.
 *
 * @package basetheme
 */

defined( 'ABSPATH' ) || exit;

function basetheme_asset_version( string $relative_path ): string {
	$file = BASETHEME_DIR . '/' . $relative_path;
	return file_exists( $file ) ? (string) filemtime( $file ) : BASETHEME_VERSION;
}

add_action( 'wp_enqueue_scripts', function () {
	// Bootstrap + your custom Sass, compiled together into one file.
	wp_enqueue_style(
		'basetheme',
		BASETHEME_URI . '/assets/dist/main.css',
		[],
		basetheme_asset_version( 'assets/dist/main.css' )
	);

	// Bootstrap's JS (includes Popper for dropdowns/tooltips).
	wp_enqueue_script(
		'bootstrap',
		BASETHEME_URI . '/assets/dist/bootstrap.bundle.min.js',
		[],
		basetheme_asset_version( 'assets/dist/bootstrap.bundle.min.js' ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	// Your own JS.
	wp_enqueue_script(
		'basetheme',
		BASETHEME_URI . '/assets/dist/main.js',
		[ 'bootstrap' ],
		basetheme_asset_version( 'assets/dist/main.js' ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );
