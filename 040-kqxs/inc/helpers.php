<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'KQX_DIR', dirname( __DIR__ ) . '/' );
define( 'KQX_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function kqx_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => KQX_COLOR_MAIN,
		'accent'   => KQX_COLOR_ACCENT,
	);
	$saved = get_option( 'kqx_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function kqx_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
