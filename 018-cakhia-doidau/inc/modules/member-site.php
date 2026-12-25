<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckdd_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKDD_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckdd-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckdd_logo_svg() . '</a>',
], CKDD_SITE['member'] ?? [] ) );

const CKDD_CHAT_ROOM = 'live-football';

add_filter( 'ckddc_chat_rooms', fn() => [ CKDD_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckddc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckdd_member_page', fn( $on ) => $on || in_array( ckdd_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckddc_account_crumbs', fn() => ckdd_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
