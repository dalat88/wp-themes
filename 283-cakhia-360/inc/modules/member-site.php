<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckts_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKTS_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckts-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckts_logo_svg() . '</a>',
], CKTS_SITE['member'] ?? [] ) );

const CKTS_CHAT_ROOM = 'live-football';

add_filter( 'cktsc_chat_rooms', fn() => [ CKTS_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'cktsc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckts_member_page', fn( $on ) => $on || in_array( ckts_view(), [ 'match', 'live' ], true ) );
add_filter( 'cktsc_account_crumbs', fn() => ckts_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
