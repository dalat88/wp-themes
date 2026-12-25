<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_view_home(): string {
	$copy = xtt_copy( 'home', array( 'date' => xtt_today() ) );
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url() ) );

	$order = xtt_region_order();
	$main  = '<section class="xtt-curtain"><div class="xtt-curtain-inlay">' . xtt_page_head( $copy['h1'], $copy['lead'] ) . xtt_cached_fragment( 'clock', 'xtt_home_clock' ) . '</div></section>';
	$main .= xtt_cached_fragment( 'channels', 'xtt_home_channels' );
	$main .= '<div class="xtt-stage"><div data-xtt-order>' . xtt_current_board( $order[0], array( 'id' => 'xtt-kq-' . $order[0] ) )[0] . '</div><div class="xtt-stage-beside">' . xtt_chat_section() . '</div></div>';
	$main .= xtt_cached_fragment( 'vault', 'xtt_home_vault' );
	$main .= '<div class="xtt-mosaic-2">' . xtt_current_board( $order[1], array( 'id' => 'xtt-kq-' . $order[1] ) )[0] . xtt_current_board( $order[2], array( 'id' => 'xtt-kq-' . $order[2] ) )[0] . '</div>';
	$main .= xtt_section( 'Vietlott đang chạy' ) . xtt_vl_cards( array_keys( xtt_vl_games() ), 'xtt-kq-vl' );
	$main .= xtt_posts_block( 'Trước giờ lên sóng', 3 ) . xtt_page_intro();
	return xtt_wide( $main );
}

function xtt_home_clock(): string {
	[ $region, $date, $live ] = xtt_next_show();
	$names = implode( ', ', array_map( 'xtt_t_province', xtt_schedule( $region, xtt_date_weekday( $date ) ) ) );
	return '<a class="xtt-clock' . ( $live ? ' xtt-can-live' : '' ) . '" href="' . esc_url( xtt_url_region( $region ) ) . '"><span>' . ( $live ? 'Đang quay' : 'Kỳ quay kế tiếp' ) . '</span><b data-xtt-countdown="' . xtt_show_time( $region, $date ) . '">–</b><strong>' . esc_html( 'Xổ số ' . xtt_t_region( $region ) . ', ' . xtt_regions()[ $region ]['start'] . ' ' . xtt_t_weekday( xtt_date_weekday( $date ) ) ) . '</strong><small>' . esc_html( $names ) . '</small></a>';
}

function xtt_home_channels(): string {
	$html = '<ul class="xtt-channels">';
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$last  = xtt_region_last_complete( $region );
		$html .= '<li><a href="' . esc_url( xtt_url_region( $region ) ) . '"><b>' . esc_html( xtt_ucfirst( xtt_t_region( $region ) ) ) . '</b><span>' . esc_html( xtt_regions()[ $region ]['start'] ) . '</span></a>' . xtt_phase_label( $region );
		foreach ( $last['ps'] ?? array() as $slug => $prizes ) {
			$html .= '<p>' . esc_html( xtt_t_province( (string) $slug, true ) ) . ' <em>' . esc_html( xtt_column_special( (array) $prizes ) ) . '</em></p>';
		}
		$html .= '</li>';
	}
	return $html . '</ul>';
}

function xtt_home_vault(): string {
	$html = '';
	foreach ( xtt_vl_games() as $game => $g ) {
		$v = xtt_vl_is( $game, 'jackpot' ) ? ( xtt_vl_draws( $game, 1 )[0] ?? null ) : null;
		if ( $v && '' !== $v['jackpot'] ) {
			$html .= '<li><a href="' . esc_url( xtt_url_vietlott( $game ) ) . '"><span>Jackpot ' . esc_html( $g['name'] ) . '</span><b>' . esc_html( xtt_t_money( $v['jackpot'] ) ) . '</b></a>' . xtt_vl_clock( $game ) . '</li>';
		}
	}
	return '' === $html ? '' : '<ul class="xtt-vault">' . $html . '</ul>';
}
