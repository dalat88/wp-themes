<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'xtt_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => xtt_hex( (string) xtt_option( 'color' ), XTT_COLOR_MAIN ),
			'header'    => XTT_SITE['face']['deep'],
			'accent'    => xtt_hex( (string) xtt_option( 'accent' ), XTT_COLOR_ACCENT ),
			'text'      => XTT_SITE['face']['ink'],
			'logo_text' => XTT_SITE['brand'],
			'logo'      => '<a href="' . esc_url( xtt_url() ) . '">' . xtt_logo( 52 ) . '</a>',
		)
	)
);

const XTT_CHAT_ROOM = 'live-' . XTT_STORE;

add_filter( 'xttc_chat_rooms', static fn() => array( XTT_CHAT_ROOM => XTT_SITE['brand'] ) );
add_filter( 'xttc_chat_page', static fn() => xtt_url() . '#xtt-chat' );
add_filter( 'xttc_avatar_teams', '__return_empty_array' );

function xtt_has_chat(): bool {
	return in_array( xtt_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'xtt_member_page', static fn( $on ) => $on || xtt_has_chat() );

function xtt_chat_section(): string {
	return xtt_has_chat() ? '<div id="xtt-chat">' . xttc_chat_box( XTT_CHAT_ROOM, xtt_url() ) . '</div>' : '';
}
