<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ckvd-fonts', CKVD_URI . '/assets/css/fonts.css', [], null );
	wp_enqueue_style( 'ckvd-app', CKVD_URI . '/assets/css/app.css', [], null );
	wp_enqueue_style( 'ckvd-skin', CKVD_URI . '/assets/css/skin.css', [ 'ckvd-app' ], null );
	wp_enqueue_script( 'ckvd-app', CKVD_URI . '/assets/js/app.js', [], null, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_localize_script( 'ckvd-app', 'CKVD', [
		'api'      => apply_filters( 'local_center_football_url', CKVD_API::base() ),
		'media'    => CKVD_MEDIA,
		'home'     => home_url( '/' ),
		'fallback' => get_theme_mod( 'ckvd_fallback_stream', '' ),
		'poll'     => 30,
		'rest'     => esc_url_raw( rest_url( 'ckvd/v1/streams' ) ),
		'restRoot' => esc_url_raw( rest_url() ),
		'hls'      => ckvd_hls_url(),
		'leagues'  => CKVD_VIET_LEAGUES,
		'teams'    => CKVD_VIET_TEAMS,
	] );
}, 20 );

function ckvd_hls_url() {
	return ckvd_theme_file_url( 'assets/vendor/hls.light.js' );
}

add_action( 'wp_head', function () {
	$view = (string) get_query_var( 'ckvd_view' );
	$m    = null;
	if ( 'match' === $view ) {
		$m = ckvd_ctx()['match'] ?? null;
	} elseif ( '' === $view && is_front_page() ) {
		$m = ckvd_live_feed()[0] ?? null;
	}
	if ( ! $m ) {
		return;
	}
	$hosts = [];
	foreach ( array_slice( ckvd_streams_for( $m ), 0, 3 ) as $s ) {
		$hosts[ wp_parse_url( $s['url'], PHP_URL_SCHEME ) . '://' . wp_parse_url( $s['url'], PHP_URL_HOST ) ] = 1;
	}
	foreach ( array_keys( $hosts ) as $h ) {
		echo '<link rel="preconnect" href="' . esc_url( $h ) . '" crossorigin>' . "\n";
	}
}, 2 );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( CKVD_URI . '/assets/fonts/be-vietnam-pro-400-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://img.383.im">' . "\n";
	if ( ! has_filter( 'local_center_football_url' ) ) echo '<link rel="preconnect" href="https://api.383.im" crossorigin>' . "\n";
}, 1 );

add_action( 'get_header', function () {
	remove_action( 'wp_head', '_admin_bar_bump_cb' );
} );
