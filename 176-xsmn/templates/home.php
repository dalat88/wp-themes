<?php
defined( 'ABSPATH' ) || exit;

if ( smn_route() || smn_option( 'home' ) ) {
	$GLOBALS['smn_route'] = smn_route() ?? array( 'type' => 'home' );
	load_template( SMN_DIR . 'templates/page.php', false );
	return;
}

$smn_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $smn_template ?: get_index_template(), false );
