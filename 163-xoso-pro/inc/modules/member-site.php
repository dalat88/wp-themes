<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'xp_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => '#c8161d',
			'header'    => '#9f0d13',
			'accent'    => '#f5b51b',
			'text'      => '#252525',
			'logo_text' => 'Xổ Số',
			'logo_hi'   => 'Pro',
			'logo'      => generate_xoso_brand_html( 'lazy' ),
		)
	)
);

const XP_CHAT_ROOM = 'live-xoso';

add_filter( 'xpc_chat_rooms', static fn() => array( XP_CHAT_ROOM => 'Xổ số' ) );
add_filter( 'xpc_chat_page', static fn() => home_url( '/#xp-chat' ) );
add_filter( 'xpc_avatar_teams', '__return_empty_array' );

function xp_has_chat() {
	return is_front_page() || ( '' !== generate_xoso_current_region_archive_key() && '' === (string) get_query_var( 'xoso_view' ) );
}
add_filter( 'xp_member_page', static fn( $on ) => $on || xp_has_chat() );

function xp_chat_section() {
	if ( xp_has_chat() ) {
		echo '<div id="xp-chat">' . xpc_chat_box( XP_CHAT_ROOM, home_url( '/' ) ) . '</div>';
	}
}
