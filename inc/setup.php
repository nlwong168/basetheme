<?php
/**
 * Theme setup: features, menus, image sizes, sidebars.
 *
 * @package basetheme
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'basetheme', BASETHEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );          // WP outputs <title>.
	add_theme_support( 'post-thumbnails' );    // Featured images.
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ] );

	// Block editor: load the compiled CSS inside the editor too, so it previews like the front end.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/dist/main.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );

	register_nav_menus( [
		'primary' => __( 'Primary menu', 'basetheme' ),
		'footer'  => __( 'Footer menu', 'basetheme' ),
	] );
} );

add_action( 'widgets_init', function () {
	register_sidebar( [
		'name'          => __( 'Sidebar', 'basetheme' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget mb-4 %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title h5">',
		'after_title'   => '</h2>',
	] );
} );
