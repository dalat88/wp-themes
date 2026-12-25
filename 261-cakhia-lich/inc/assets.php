<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ckli-fonts', CKLI_URI . '/assets/css/fonts.css', [], null );
	wp_enqueue_style( 'ckli-app', CKLI_URI . '/assets/css/app.css', [], null );
	wp_enqueue_style( 'ckli-skin', CKLI_URI . '/assets/css/skin.css', [ 'ckli-app' ], null );
	wp_enqueue_script( 'ckli-app', CKLI_URI . '/assets/js/app.js', [], null, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_localize_script( 'ckli-app', 'CKLI', [
		'api'      => apply_filters( 'local_center_football_url', CKLI_API::base() ),
		'media'    => CKLI_MEDIA,
		'home'     => home_url( '/' ),
		'fallback' => get_theme_mod( 'ckli_fallback_stream', '' ),
		'poll'     => 30,
		'rest'     => esc_url_raw( rest_url( 'ckli/v1/streams' ) ),
		'restRoot' => esc_url_raw( rest_url() ),
		'hls'      => ckli_hls_url(),
		'leagues'  => CKLI_VIET_LEAGUES,
		'teams'    => CKLI_VIET_TEAMS,
	] );
}, 20 );

function ckli_hls_url() {
	return ckli_theme_file_url( 'assets/vendor/hls.light.js' );
}

add_action( 'wp_head', function () {
	$view = (string) get_query_var( 'ckli_view' );
	$m    = null;
	if ( 'match' === $view ) {
		$m = ckli_ctx()['match'] ?? null;
	} elseif ( '' === $view && is_front_page() ) {
		$m = ckli_live_feed()[0] ?? null;
	}
	if ( ! $m ) {
		return;
	}
	$hosts = [];
	foreach ( array_slice( ckli_streams_for( $m ), 0, 3 ) as $s ) {
		$hosts[ wp_parse_url( $s['url'], PHP_URL_SCHEME ) . '://' . wp_parse_url( $s['url'], PHP_URL_HOST ) ] = 1;
	}
	foreach ( array_keys( $hosts ) as $h ) {
		echo '<link rel="preconnect" href="' . esc_url( $h ) . '" crossorigin>' . "\n";
	}
}, 2 );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( CKLI_URI . '/assets/fonts/be-vietnam-pro-400-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://img.383.im">' . "\n";
	if ( ! has_filter( 'local_center_football_url' ) ) echo '<link rel="preconnect" href="https://api.383.im" crossorigin>' . "\n";
}, 1 );

add_action( 'get_header', function () {
	remove_action( 'wp_head', '_admin_bar_bump_cb' );
} );
