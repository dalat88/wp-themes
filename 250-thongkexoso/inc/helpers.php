<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'TKX_DIR', dirname( __DIR__ ) . '/' );
define( 'TKX_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function tkx_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => TKX_COLOR_MAIN,
		'accent'   => TKX_COLOR_ACCENT,
	);
	$saved = get_option( 'tkx_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function tkx_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
