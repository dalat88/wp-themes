<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_view_home(): string {
	$copy = smb_copy( 'home', array( 'date' => smb_today() ) );
	smb_seo_from_copy( $copy, array( 'canonical' => smb_url() ) );

	$main  = smb_page_head( $copy['h1'], $copy['lead'] );
	$main .= '<div class="smb-bill" id="smb-kq-mb">' . smb_cached_fragment( 'stub', 'smb_home_stub' ) . smb_current_board( 'mb', array() )[0] . '</div>';
	$main .= smb_cached_fragment( 'week', 'smb_home_week' );
	$main .= '<div class="smb-halves">' . smb_current_board( 'mt', array( 'id' => 'smb-kq-mt' ) )[0] . smb_current_board( 'mn', array( 'id' => 'smb-kq-mn' ) )[0] . '</div>';
	$main .= smb_section( 'Bảy trò chơi Vietlott' ) . smb_vl_cards( array_keys( smb_vl_games() ), 'smb-kq-vl' );
	$main .= smb_posts_block( 'Dự đoán trước giờ quay', 3 );
	$main .= smb_chat_section() . smb_page_intro();
	return smb_wide( $main );
}

function smb_home_stub(): string {
	$draw = smb_region_last_complete( 'mb' );
	if ( ! $draw ) {
		return '';
	}
	$prizes = (array) reset( $draw['ps'] );
	$today  = smb_schedule( 'mb', smb_date_weekday( smb_today() ) );
	return '<aside class="smb-butt"><p class="smb-butt-k">Giải đặc biệt</p><p class="smb-butt-figure">' . esc_html( smb_column_special( $prizes ) ) . '</p>'
		. '<dl><dt>Đài</dt><dd>' . esc_html( smb_t_province( (string) array_key_first( $draw['ps'] ) ) ) . '</dd><dt>Ngày quay</dt><dd>' . esc_html( smb_t_date( $draw['d'] ) ) . '</dd><dt>Hôm nay quay</dt><dd>' . esc_html( implode( ', ', array_map( 'smb_t_province', $today ) ) ) . '</dd><dt>Giờ quay 18:15</dt><dd>' . smb_phase_label( 'mb' ) . '</dd></dl>'
		. '<p class="smb-butt-gobtn"><a class="smb-trigger" href="' . esc_url( smb_url( 'do-ve-so' ) ) . '">Dò vé</a><a href="' . esc_url( smb_url( 'in-ve-so' ) ) . '">In bảng dò</a></p></aside>';
}

function smb_home_week(): string {
	$html = '';
	foreach ( array_slice( smb_stat_specials( 'mb', 7 ), 0, 7, true ) as $date => $row ) {
		$html .= '<li><a href="' . esc_url( smb_url_region_date( 'mb', $date ) ) . '"><span>' . esc_html( smb_t_weekday( smb_date_weekday( $date ) ) ) . '</span><b>' . smb_sp_mark( (string) reset( $row ), 'em' ) . '</b><small>' . esc_html( smb_t_date( $date, false ) ) . '</small></a></li>';
	}
	return '' === $html ? '' : smb_section( 'Giải đặc biệt bảy kỳ gần nhất' ) . '<ul class="smb-stamps">' . $html . '</ul>';
}
