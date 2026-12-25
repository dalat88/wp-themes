<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'xs_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => xs_hex( (string) xs_option( 'color' ), XS_COLOR_MAIN ),
			'header'    => '#1c0a0d',
			'accent'    => xs_hex( (string) xs_option( 'accent' ), XS_COLOR_ACCENT ),
			'text'      => '#111111',
			'logo_text' => 'Xổ số',
			'logo'      => '<a href="' . esc_url( xs_url() ) . '">' . xs_logo( 52 ) . '</a>',
		)
	)
);

const XS_CHAT_ROOM = 'live-xoso';

add_filter( 'xsc_chat_rooms', static fn() => array( XS_CHAT_ROOM => 'Xổ số' ) );
add_filter( 'xsc_chat_page', static fn() => xs_url() . '#xs-chat' );
add_filter( 'xsc_avatar_teams', '__return_empty_array' );

function xs_has_chat(): bool {
	return in_array( xs_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'xs_member_page', static fn( $on ) => $on || xs_has_chat() );

function xs_chat_section(): string {
	return xs_has_chat() ? '<div id="xs-chat">' . xsc_chat_box( XS_CHAT_ROOM, xs_url() ) . '</div>' : '';
}
