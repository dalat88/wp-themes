<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ck_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CK_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ck-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ck_logo_svg() . '</a>',
], CK_SITE['member'] ?? [] ) );

const CK_CHAT_ROOM = 'live-football';

add_filter( 'ckc_chat_rooms', fn() => [ CK_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ck_member_page', fn( $on ) => $on || in_array( ck_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckc_account_crumbs', fn() => ck_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
