<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckvd_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKVD_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckvd-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckvd_logo_svg() . '</a>',
], CKVD_SITE['member'] ?? [] ) );

const CKVD_CHAT_ROOM = 'live-football';

add_filter( 'ckvdc_chat_rooms', fn() => [ CKVD_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckvdc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckvd_member_page', fn( $on ) => $on || in_array( ckvd_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckvdc_account_crumbs', fn() => ckvd_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
