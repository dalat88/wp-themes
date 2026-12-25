<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckbx_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKBX_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckbx-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckbx_logo_svg() . '</a>',
], CKBX_SITE['member'] ?? [] ) );

const CKBX_CHAT_ROOM = 'live-football';

add_filter( 'ckbxc_chat_rooms', fn() => [ CKBX_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckbxc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckbx_member_page', fn( $on ) => $on || in_array( ckbx_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckbxc_account_crumbs', fn() => ckbx_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
