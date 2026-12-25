<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'SKT_DIR', dirname( __DIR__ ) . '/' );
define( 'SKT_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function skt_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => SKT_COLOR_MAIN,
		'accent'   => SKT_COLOR_ACCENT,
	);
	$saved = get_option( 'skt_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function skt_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
