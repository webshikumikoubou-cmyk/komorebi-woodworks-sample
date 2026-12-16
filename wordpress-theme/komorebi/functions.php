<?php
/**
 * Komorebi Woodworks theme functions.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'KOMOREBI_VER', '1.0.0' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array(
		'global' => 'グローバルメニュー',
		'footer' => 'フッターメニュー',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'komorebi-fonts', 'https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700&family=Jost:wght@400;500&display=swap', array(), null );
	wp_enqueue_style( 'komorebi', get_stylesheet_uri(), array( 'komorebi-fonts' ), KOMOREBI_VER );
	wp_enqueue_script( 'komorebi', get_template_directory_uri() . '/js/main.js', array(), KOMOREBI_VER, array( 'in_footer' => true ) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/seo.php';
