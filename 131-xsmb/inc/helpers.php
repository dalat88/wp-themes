<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'SMB_DIR', dirname( __DIR__ ) . '/' );
define( 'SMB_URI', trailingslashit( get_stylesheet_directory_uri() ) );

function smb_option( string $key ) {
	$defaults = array(
		'home'     => true,
		'og_image' => '',
		'color'    => SMB_COLOR_MAIN,
		'accent'   => SMB_COLOR_ACCENT,
	);
	$saved = get_option( 'smb_options', array() );
	$all   = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	return $all[ $key ] ?? null;
}

function smb_lcfirst( string $s ): string {
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
