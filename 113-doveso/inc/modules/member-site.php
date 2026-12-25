<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'dvs_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => dvs_hex( (string) dvs_option( 'color' ), DVS_COLOR_MAIN ),
			'header'    => DVS_SITE['face']['deep'],
			'accent'    => dvs_hex( (string) dvs_option( 'accent' ), DVS_COLOR_ACCENT ),
			'text'      => DVS_SITE['face']['ink'],
			'logo_text' => DVS_SITE['brand'],
			'logo'      => '<a href="' . esc_url( dvs_url() ) . '">' . dvs_logo( 52 ) . '</a>',
		)
	)
);

const DVS_CHAT_ROOM = 'live-' . DVS_STORE;

add_filter( 'dvsc_chat_rooms', static fn() => array( DVS_CHAT_ROOM => DVS_SITE['brand'] ) );
add_filter( 'dvsc_chat_page', static fn() => dvs_url() . '#dvs-chat' );
add_filter( 'dvsc_avatar_teams', '__return_empty_array' );

function dvs_has_chat(): bool {
	return in_array( dvs_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'dvs_member_page', static fn( $on ) => $on || dvs_has_chat() );

function dvs_chat_section(): string {
	return dvs_has_chat() ? '<div id="dvs-chat">' . dvsc_chat_box( DVS_CHAT_ROOM, dvs_url() ) . '</div>' : '';
}
