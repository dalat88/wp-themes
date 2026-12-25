<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckgd_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKGD_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckgd-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckgd_logo_svg() . '</a>',
], CKGD_SITE['member'] ?? [] ) );

const CKGD_CHAT_ROOM = 'live-football';

add_filter( 'ckgdc_chat_rooms', fn() => [ CKGD_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckgdc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckgd_member_page', fn( $on ) => $on || in_array( ckgd_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckgdc_account_crumbs', fn() => ckgd_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
