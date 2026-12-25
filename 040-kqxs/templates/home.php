<?php
defined( 'ABSPATH' ) || exit;

if ( kqx_route() || kqx_option( 'home' ) ) {
	$GLOBALS['kqx_route'] = kqx_route() ?? array( 'type' => 'home' );
	load_template( KQX_DIR . 'templates/page.php', false );
	return;
}

$kqx_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $kqx_template ?: get_index_template(), false );
