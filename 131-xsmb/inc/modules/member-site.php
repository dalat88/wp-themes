<?php
defined( 'ABSPATH' ) || exit;

add_filter(
	'smb_member_look',
	static fn( $look ) => array_merge(
		$look,
		array(
			'brand'     => smb_hex( (string) smb_option( 'color' ), SMB_COLOR_MAIN ),
			'header'    => SMB_SITE['face']['deep'],
			'accent'    => smb_hex( (string) smb_option( 'accent' ), SMB_COLOR_ACCENT ),
			'text'      => SMB_SITE['face']['ink'],
			'logo_text' => SMB_SITE['brand'],
			'logo'      => '<a href="' . esc_url( smb_url() ) . '">' . smb_logo( 52 ) . '</a>',
		)
	)
);

const SMB_CHAT_ROOM = 'live-' . SMB_STORE;

add_filter( 'smbc_chat_rooms', static fn() => array( SMB_CHAT_ROOM => SMB_SITE['brand'] ) );
add_filter( 'smbc_chat_page', static fn() => smb_url() . '#smb-chat' );
add_filter( 'smbc_avatar_teams', '__return_empty_array' );

function smb_has_chat(): bool {
	return in_array( smb_route()['type'] ?? '', array( 'home', 'region', 'vietlott' ), true );
}
add_filter( 'smb_member_page', static fn( $on ) => $on || smb_has_chat() );

function smb_chat_section(): string {
	return smb_has_chat() ? '<div id="smb-chat">' . smbc_chat_box( SMB_CHAT_ROOM, smb_url() ) . '</div>' : '';
}
