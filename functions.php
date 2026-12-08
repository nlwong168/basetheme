<?php
/**
 * Theme bootstrap file. Keep this short: it only loads the files in /inc.
 *
 * @package basetheme
 */

defined( 'ABSPATH' ) || exit;

define( 'BASETHEME_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'BASETHEME_DIR', get_template_directory() );
define( 'BASETHEME_URI', get_template_directory_uri() );

require BASETHEME_DIR . '/inc/setup.php';           // Theme supports, menus, widget areas.
require BASETHEME_DIR . '/inc/enqueue.php';         // CSS + JS.
require BASETHEME_DIR . '/inc/template-tags.php';   // Small helpers used in templates.
require BASETHEME_DIR . '/inc/class-basetheme-nav-walker.php'; // Bootstrap navbar markup.
