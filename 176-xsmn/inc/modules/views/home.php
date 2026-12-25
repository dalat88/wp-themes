<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_view_home(): string {
	$copy = smn_copy( 'home', array( 'date' => smn_today() ) );
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url() ) );

	$main  = '<div class="smn-pathrow">' . smn_page_head( $copy['h1'], $copy['lead'] ) . smn_region_jump_tabs() . '</div>';
	$main .= '<div class="smn-beach">' . smn_current_board( 'mn', array( 'id' => 'smn-kq-mn' ) )[0] . '<div class="smn-beach-wing">' . smn_ticket_form() . smn_cached_fragment( 'noon', 'smn_home_noon' ) . '</div></div>';
	$main .= smn_cached_fragment( 'week', 'smn_home_week' );
	$main .= '<div class="smn-gridbox-2">' . smn_current_board( 'mt', array( 'id' => 'smn-kq-mt' ) )[0] . smn_current_board( 'mb', array( 'id' => 'smn-kq-mb' ) )[0] . '</div>';
	$main .= smn_section( 'Vietlott' ) . smn_vl_cards( array_keys( smn_vl_games() ), 'smn-kq-vl' );
	$main .= smn_posts_block( 'Dự đoán hôm nay', 3 );
	$main .= smn_chat_section() . smn_page_intro();
	return smn_wide( $main );
}

function smn_home_noon(): string {
	return smn_box_render( 'smn_today', array( 'title' => 'Hôm nay quay' ) ) . smn_box_render( 'smn_hot', array( 'title' => 'Miền Nam về nhiều · 30 kỳ', 'region' => 'mn' ) );
}

function smn_home_week(): string {
	$today = smn_date_weekday( smn_today() );
	$html  = '';
	foreach ( array_keys( smn_weekdays() ) as $day ) {
		$html .= '<li' . ( $day === $today ? ' class="smn-can-today"' : '' ) . '><a class="smn-week-d" href="' . esc_url( smn_url_region_weekday( 'mn', $day ) ) . '">' . esc_html( smn_t_weekday( $day ) ) . '</a>';
		foreach ( smn_schedule( 'mn', $day ) as $slug ) {
			$html .= '<a href="' . esc_url( smn_url_province( $slug ) ) . '">' . esc_html( smn_t_province( $slug, true ) ) . '</a>';
		}
		$html .= '</li>';
	}
	return smn_section( 'Lịch đài miền Nam trong tuần' ) . '<ul class="smn-week">' . $html . '</ul>';
}
