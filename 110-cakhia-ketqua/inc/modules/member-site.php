<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckkq_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKKQ_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckkq-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckkq_logo_svg() . '</a>',
], CKKQ_SITE['member'] ?? [] ) );

const CKKQ_CHAT_ROOM = 'live-football';

add_filter( 'ckkqc_chat_rooms', fn() => [ CKKQ_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'ckkqc_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckkq_member_page', fn( $on ) => $on || in_array( ckkq_view(), [ 'match', 'live' ], true ) );
add_filter( 'ckkqc_account_crumbs', fn() => ckkq_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
