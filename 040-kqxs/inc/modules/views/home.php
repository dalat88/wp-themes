<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_view_home(): string {
	$today = kqx_today();
	$copy  = kqx_copy( 'home', array( 'date' => $today ) );
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_url() ) );

	$main  = '<div class="kqx-navrow">' . kqx_page_head( $copy['h1'], $copy['lead'] ) . kqx_region_jump_tabs() . '</div>';
	$main .= '<div class="kqx-press" data-kqx-order>';
	foreach ( kqx_region_order() as $region ) {
		$main .= kqx_current_board( $region, array( 'id' => 'kqx-kq-' . $region ) )[0];
	}
	$main .= '</div>';
	$main .= '<section class="kqx-ribbon"><header><h2 class="kqx-titlebar">Vietlott hôm nay</h2><a href="' . esc_url( kqx_url_vietlott() ) . '">Cơ cấu giải 7 trò chơi</a></header>' . kqx_vl_cards( array_keys( kqx_vl_games() ), 'kqx-kq-vl' ) . '</section>';
	$main .= kqx_cached_fragment( 'band', 'kqx_home_band' );
	$main .= kqx_posts_block( 'Dự đoán trong ngày', 3 );
	$main .= '<div class="kqx-double">' . kqx_page_intro() . kqx_chat_section() . '</div>';
	return kqx_wide( $main );
}

function kqx_home_band(): string {
	return '<div class="kqx-belt">' . kqx_box_render( 'kqx_calendar' ) . kqx_box_render( 'kqx_gan' ) . kqx_box_render( 'kqx_hot' ) . kqx_box_render( 'kqx_days' ) . '</div>';
}
