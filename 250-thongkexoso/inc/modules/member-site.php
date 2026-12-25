<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'tkx_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => tkx_hex( (string) tkx_option( 'color' ), TKX_COLOR_MAIN ),
			'header'    => TKX_SITE['face']['deep'],
			'accent'    => tkx_hex( (string) tkx_option( 'accent' ), TKX_COLOR_ACCENT ),
			'text'      => TKX_SITE['face']['ink'],
			'logo_text' => TKX_SITE['brand'],
			'logo'      => '<a href="' . esc_url( tkx_url() ) . '">' . tkx_logo( 52 ) . '</a>',
		)
	)
);

const TKX_CHAT_ROOM = 'live-' . TKX_STORE;

add_filter( 'tkxc_chat_rooms', static fn() => array( TKX_CHAT_ROOM => TKX_SITE['brand'] ) );
add_filter( 'tkxc_chat_page', static fn() => tkx_url() . '#tkx-chat' );
add_filter( 'tkxc_avatar_teams', '__return_empty_array' );

function tkx_has_chat(): bool {
	return in_array( tkx_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'tkx_member_page', static fn( $on ) => $on || tkx_has_chat() );

function tkx_chat_section(): string {
	return tkx_has_chat() ? '<div id="tkx-chat">' . tkxc_chat_box( TKX_CHAT_ROOM, tkx_url() ) . '</div>' : '';
}
