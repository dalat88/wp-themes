<?php
defined( 'ABSPATH' ) || exit;

if ( smb_route() || smb_option( 'home' ) ) {
	$GLOBALS['smb_route'] = smb_route() ?? array( 'type' => 'home' );
	load_template( SMB_DIR . 'templates/page.php', false );
	return;
}

$smb_template = is_page() ? get_page_template() : ( get_home_template() ?: get_index_template() );
load_template( $smb_template ?: get_index_template(), false );
