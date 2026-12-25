<?php
defined( 'ABSPATH' ) || exit;

if ( xs_route() || xs_option( 'home' ) ) {
	$GLOBALS['xs_route'] = xs_route() ?? array( 'type' => 'home' );
	load_template( XS_DIR . 'templates/page.php', false );
	return;
}

$xs_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $xs_template ?: get_index_template(), false );
