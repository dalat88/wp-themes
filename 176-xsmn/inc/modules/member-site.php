<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'smn_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => smn_hex( (string) smn_option( 'color' ), SMN_COLOR_MAIN ),
			'header'    => SMN_SITE['face']['deep'],
			'accent'    => smn_hex( (string) smn_option( 'accent' ), SMN_COLOR_ACCENT ),
			'text'      => SMN_SITE['face']['ink'],
			'logo_text' => SMN_SITE['brand'],
			'logo'      => '<a href="' . esc_url( smn_url() ) . '">' . smn_logo( 52 ) . '</a>',
		)
	)
);

const SMN_CHAT_ROOM = 'live-' . SMN_STORE;

add_filter( 'smnc_chat_rooms', static fn() => array( SMN_CHAT_ROOM => SMN_SITE['brand'] ) );
add_filter( 'smnc_chat_page', static fn() => smn_url() . '#smn-chat' );
add_filter( 'smnc_avatar_teams', '__return_empty_array' );

function smn_has_chat(): bool {
	return in_array( smn_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'smn_member_page', static fn( $on ) => $on || smn_has_chat() );

function smn_chat_section(): string {
	return smn_has_chat() ? '<div id="smn-chat">' . smnc_chat_box( SMN_CHAT_ROOM, smn_url() ) . '</div>' : '';
}
