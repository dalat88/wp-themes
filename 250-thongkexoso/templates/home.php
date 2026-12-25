<?php
defined( 'ABSPATH' ) || exit;

if ( tkx_route() || tkx_option( 'home' ) ) {
	$GLOBALS['tkx_route'] = tkx_route() ?? array( 'type' => 'home' );
	load_template( TKX_DIR . 'templates/page.php', false );
	return;
}

$tkx_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $tkx_template ?: get_index_template(), false );
