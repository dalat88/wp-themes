<?php
defined( 'ABSPATH' ) || exit;

if ( skt_route() || skt_option( 'home' ) ) {
	$GLOBALS['skt_route'] = skt_route() ?? array( 'type' => 'home' );
	load_template( SKT_DIR . 'templates/page.php', false );
	return;
}

$skt_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $skt_template ?: get_index_template(), false );
