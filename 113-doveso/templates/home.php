<?php
defined( 'ABSPATH' ) || exit;

if ( dvs_route() || dvs_option( 'home' ) ) {
	$GLOBALS['dvs_route'] = dvs_route() ?? array( 'type' => 'home' );
	load_template( DVS_DIR . 'templates/page.php', false );
	return;
}

$dvs_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $dvs_template ?: get_index_template(), false );
