<?php
defined( 'ABSPATH' ) || exit;

function generate_xoso_scalar_input( $value, $default = '' ) {
	if ( ! is_scalar( $value ) ) {
		return (string) $default;
	}

	return wp_unslash( (string) $value );
}

function generate_xoso_is_rest_request() {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return true;
	}
	$route = isset( $_GET['rest_route'] ) && is_scalar( $_GET['rest_route'] ) ? (string) wp_unslash( $_GET['rest_route'] ) : '';
	if ( '' !== $route ) {
		return true;
	}
	$uri    = isset( $_SERVER['REQUEST_URI'] ) && is_scalar( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path   = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$prefix = '/' . trim( rest_get_url_prefix(), '/' ) . '/';
	return $path && ( 0 === strpos( $path, $prefix ) || false !== strpos( $path, $prefix ) );
}

function generate_xoso_url( $path ) {
	return home_url( '/' . ltrim( $path, '/' ) );
}

function generate_xoso_rest_validate_key( $value ) {
	return is_scalar( $value ) && ( '' === (string) $value || ( strlen( (string) $value ) <= 80 && preg_match( '/^[a-z0-9-]+$/', (string) $value ) ) );
}

function generate_xoso_rest_validate_date( $value ) {
	if ( ! is_scalar( $value ) || '' === (string) $value ) {
		return is_scalar( $value );
	}
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $value, new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	return $date && $date->format( 'Y-m-d' ) === (string) $value;
}

function generate_xoso_rest_sanitize_digits( $value ) {
	return preg_replace( '/\D+/', '', is_scalar( $value ) ? (string) $value : '' );
}

function generate_xoso_pillar_page( $path ) {
	$path  = trim( (string) $path, '/' );
	$bound = (array) get_option( 'generate_xoso_page_bindings', array() );
	$id    = (int) ( $bound[ $path ] ?? 0 );
	$page  = $id ? get_post( $id ) : null;
	if ( $page instanceof WP_Post && 'page' === $page->post_type && 'publish' === $page->post_status ) {
		return $page;
	}
	return get_page_by_path( $path, OBJECT, 'page' );
}

function generate_xoso_add_after_parent( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	add_action(
		'after_setup_theme',
		static function () use ( $hook, $callback, $priority, $accepted_args ) {
			add_filter( $hook, $callback, $priority, $accepted_args );
		},
		0
	);
}
