<?php
defined( 'ABSPATH' ) || exit;

if ( xtt_route() || xtt_option( 'home' ) ) {
	$GLOBALS['xtt_route'] = xtt_route() ?? array( 'type' => 'home' );
	load_template( XTT_DIR . 'templates/page.php', false );
	return;
}

$xtt_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $xtt_template ?: get_index_template(), false );
