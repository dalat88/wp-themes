<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckst_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKST_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckst-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckst_logo_svg() . '</a>',
], CKST_SITE['member'] ?? [] ) );

const CKST_CHAT_ROOM = 'live-football';

add_filter( 'ckstc_chat_rooms', fn() => [ CKST_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckstc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckst_member_page', fn( $on ) => $on || in_array( ckst_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckstc_account_crumbs', fn() => ckst_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
