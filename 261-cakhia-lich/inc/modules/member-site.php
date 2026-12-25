<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'ckli_member_look', fn( $look ) => array_merge( $look, [
	'brand'     => '#d96a00',
	'header'    => '#120a06',
	'accent'    => '#ffc83d',
	'text'      => '#1a1310',
	'logo_text' => CKLI_SITE['brand'],
	'logo_hi'   => '',
	'logo'      => '<a class="ckli-brand" href="' . esc_url( home_url( '/' ) ) . '">' . ckli_logo_svg() . '</a>',
], CKLI_SITE['member'] ?? [] ) );

const CKLI_CHAT_ROOM = 'live-football';

add_filter( 'cklic_chat_rooms', fn() => [ CKLI_CHAT_ROOM => 'Bóng đá' ] );
add_filter( 'cklic_chat_page', fn() => home_url( 'truc-tiep/' ) );
add_filter( 'ckli_member_page', fn( $on ) => $on || in_array( ckli_view(), [ 'match', 'live' ], true ) );
add_filter( 'cklic_account_crumbs', fn() => ckli_breadcrumb( [ [ 'Tài khoản', '' ] ] ) );
