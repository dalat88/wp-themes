<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'SMN_DIR', dirname( __DIR__ ) . '/' );
define( 'SMN_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function smn_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => SMN_COLOR_MAIN,
		'accent'   => SMN_COLOR_ACCENT,
	);
	$saved = get_option( 'smn_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function smn_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
