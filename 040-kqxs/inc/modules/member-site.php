<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'kqx_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => kqx_hex( (string) kqx_option( 'color' ), KQX_COLOR_MAIN ),
			'header'    => KQX_SITE['face']['deep'],
			'accent'    => kqx_hex( (string) kqx_option( 'accent' ), KQX_COLOR_ACCENT ),
			'text'      => KQX_SITE['face']['ink'],
			'logo_text' => KQX_SITE['brand'],
			'logo'      => '<a href="' . esc_url( kqx_url() ) . '">' . kqx_logo( 52 ) . '</a>',
		)
	)
);

const KQX_CHAT_ROOM = 'live-' . KQX_STORE;

add_filter( 'kqxc_chat_rooms', static fn() => array( KQX_CHAT_ROOM => KQX_SITE['brand'] ) );
add_filter( 'kqxc_chat_page', static fn() => kqx_url() . '#kqx-chat' );
add_filter( 'kqxc_avatar_teams', '__return_empty_array' );

function kqx_has_chat(): bool {
	return in_array( kqx_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'kqx_member_page', static fn( $on ) => $on || kqx_has_chat() );

function kqx_chat_section(): string {
	return kqx_has_chat() ? '<div id="kqx-chat">' . kqxc_chat_box( KQX_CHAT_ROOM, kqx_url() ) . '</div>' : '';
}
