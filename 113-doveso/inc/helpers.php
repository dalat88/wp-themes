<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'DVS_DIR', dirname( __DIR__ ) . '/' );
define( 'DVS_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function dvs_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => DVS_COLOR_MAIN,
		'accent'   => DVS_COLOR_ACCENT,
	);
	$saved = get_option( 'dvs_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function dvs_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
