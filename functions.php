<?php
/**
 * AJ Carriage Current Layout theme setup and assets.
 *
 * @package AJ_Carriage_Current
 */

if ( ! function_exists( 'aj_carriage_current_setup' ) ) :
	function aj_carriage_current_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		load_theme_textdomain( 'aj-carriage-current', get_template_directory() . '/languages' );
	}
endif;
add_action( 'after_setup_theme', 'aj_carriage_current_setup' );

/**
 * Enqueue the captured design CSS, the theme stylesheet and the site JS.
 */
function aj_carriage_current_enqueue_assets() {
	wp_enqueue_style(
		'aj-carriage-current-design',
		get_template_directory_uri() . '/assets/css/design.css',
		array(),
		'1.0.0'
	);

	wp_enqueue_style(
		'aj-carriage-current-style',
		get_stylesheet_uri(),
		array( 'aj-carriage-current-design' ),
		'1.0.0'
	);

	wp_enqueue_script(
		'aj-carriage-current-script',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'aj_carriage_current_enqueue_assets' );

// Cutover 2026-11-27: the site is proxied through a Cloudflare Worker that
// forwards to this vhost while the public address is ajcarriage.com. WordPress
// would otherwise redirect every page request back to the public host and loop.
remove_action( 'template_redirect', 'redirect_canonical' );
