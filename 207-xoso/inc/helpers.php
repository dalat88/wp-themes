<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'XS_DIR', dirname( __DIR__ ) . '/' );
define( 'XS_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function xs_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => XS_COLOR_MAIN,
		'accent'   => XS_COLOR_ACCENT,
	);
	$saved = get_option( 'xs_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function xs_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
