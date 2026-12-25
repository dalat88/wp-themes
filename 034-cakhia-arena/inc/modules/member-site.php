<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckar_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKAR_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckar-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckar_logo_svg() . '</a>',
], CKAR_SITE['member'] ?? [] ) );

const CKAR_CHAT_ROOM = 'live-football';

add_filter( 'ckarc_chat_rooms', fn() => [ CKAR_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckarc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckar_member_page', fn( $on ) => $on || in_array( ckar_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckarc_account_crumbs', fn() => ckar_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
