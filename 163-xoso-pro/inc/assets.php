<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'xoso_pro_remove_unused_navigation', 100 );
function xoso_pro_remove_unused_navigation() {
	foreach ( array( 'generate-menu', 'generate-dropdown-click', 'generate-navigation-search' ) as $handle ) {
		wp_dequeue_script( $handle );
	}
	wp_dequeue_style( 'generate-child' );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		remove_action( 'wp_enqueue_scripts', 'generate_enqueue_dynamic_css', 50 );
	},
	1
);

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) {
		return;
	}
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'xp-theme-consistency', $uri . '/assets/css/theme-consistency.css', array( 'xp-layout' ), null );
	wp_enqueue_script( 'xp-result-print', $uri . '/assets/js/result-print.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 100 );

function generate_xoso_enqueue_header_assets() {
	if ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) {
		return;
	}

	wp_enqueue_style( 'xp-header', get_stylesheet_directory_uri() . '/assets/css/xoso-header.css', array( 'generate-style' ), null );

	wp_enqueue_script( 'xp-header', get_stylesheet_directory_uri() . '/assets/js/xoso-header.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_header_assets', 20 );

function generate_xoso_enqueue_archive_grid_assets() {
	if (
		! is_archive() && ! is_home() && ! is_search() && ! is_404() && ! is_singular( 'post' )
			&& ! get_query_var( 'xu_directory' ) && ! get_query_var( 'xu_editor' )
	) {
		return;
	}
	wp_enqueue_style( 'xp-archive', get_stylesheet_directory_uri() . '/assets/css/xoso-archive.css', array( 'xp-layout' ), null );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_archive_grid_assets', 36 );

function generate_xoso_enqueue_layout_assets() {
	if ( function_exists( 'generate_xoso_current_embed' ) && generate_xoso_current_embed() ) {
		return;
	}

	wp_enqueue_style( 'xp-layout', get_stylesheet_directory_uri() . '/assets/css/xoso-layout.css', array( 'xp-header' ), null );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_layout_assets', 25 );

function generate_xoso_enqueue_tag_archive_assets() {
	if ( ! is_tag() ) {
		return;
	}
	wp_enqueue_style( 'xp-taxonomy', get_stylesheet_directory_uri() . '/assets/css/xoso-taxonomy.css', array( 'xp-layout' ), null );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_tag_archive_assets', 42 );
