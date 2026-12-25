<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckpr_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKPR_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckpr-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckpr_logo_svg() . '</a>',
], CKPR_SITE['member'] ?? [] ) );

const CKPR_CHAT_ROOM = 'live-football';

add_filter( 'ckprc_chat_rooms', fn() => [ CKPR_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckprc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckpr_member_page', fn( $on ) => $on || in_array( ckpr_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckprc_account_crumbs', fn() => ckpr_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
