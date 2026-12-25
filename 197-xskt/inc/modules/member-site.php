<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'skt_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => skt_hex( (string) skt_option( 'color' ), SKT_COLOR_MAIN ),
			'header'    => SKT_SITE['face']['deep'],
			'accent'    => skt_hex( (string) skt_option( 'accent' ), SKT_COLOR_ACCENT ),
			'text'      => SKT_SITE['face']['ink'],
			'logo_text' => SKT_SITE['brand'],
			'logo'      => '<a href="' . esc_url( skt_url() ) . '">' . skt_logo( 52 ) . '</a>',
		)
	)
);

const SKT_CHAT_ROOM = 'live-' . SKT_STORE;

add_filter( 'sktc_chat_rooms', static fn() => array( SKT_CHAT_ROOM => SKT_SITE['brand'] ) );
add_filter( 'sktc_chat_page', static fn() => skt_url() . '#skt-chat' );
add_filter( 'sktc_avatar_teams', '__return_empty_array' );

function skt_has_chat(): bool {
	return in_array( skt_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'skt_member_page', static fn( $on ) => $on || skt_has_chat() );

function skt_chat_section(): string {
	return skt_has_chat() ? '<div id="skt-chat">' . sktc_chat_box( SKT_CHAT_ROOM, skt_url() ) . '</div>' : '';
}
