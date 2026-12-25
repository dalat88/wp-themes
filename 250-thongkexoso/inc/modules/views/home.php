<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_view_home(): string {
	$copy = tkx_copy( 'home', array( 'date' => tkx_today() ) );
	tkx_seo_from_copy( $copy, array( 'canonical' => tkx_url() ) );

	$tabs   = '';
	$panels = '';
	foreach ( array( 'mb', 'mt', 'mn' ) as $i => $region ) {
		$tabs   .= '<li><a href="#so-lieu-' . esc_attr( $region ) . '"' . ( 0 === $i ? ' aria-current="page"' : '' ) . '>' . esc_html( tkx_ucfirst( tkx_t_region( $region ) ) ) . '</a></li>';
		$panels .= '<div class="tkx-section" data-tkx-panel="so-lieu-' . esc_attr( $region ) . '"' . ( 0 === $i ? '' : ' hidden' ) . '>' . tkx_cached_fragment( 'board-' . $region, static fn(): string => tkx_home_numbers( $region ) ) . '</div>';
	}
	$main  = '<section class="tkx-panels tkx-studio" data-tkx-panels data-default="so-lieu-mb"><div class="tkx-siterow">' . tkx_page_head( $copy['h1'], $copy['lead'] ) . '<nav class="tkx-tabrow" aria-label="Chọn miền"><ul>' . $tabs . '</ul></nav></div>' . $panels . '</section>';
	$main .= tkx_section( 'Kết quả gốc kỳ mới nhất' ) . '<div class="tkx-source"><div class="tkx-source-l">' . tkx_current_board( 'mb', array( 'id' => 'tkx-kq-mb' ) )[0] . tkx_cached_fragment( 'specials', 'tkx_home_specials' ) . '</div>' . tkx_current_board( 'mt', array( 'id' => 'tkx-kq-mt' ) )[0] . tkx_current_board( 'mn', array( 'id' => 'tkx-kq-mn' ) )[0] . '</div>';
	$main .= tkx_section( 'Vietlott: bảy trò chơi' ) . tkx_vl_cards( array_keys( tkx_vl_games() ), 'tkx-kq-vl' );
	$main .= '<div class="tkx-twin">' . tkx_cached_fragment( 'mega', static fn(): string => '<div>' . tkx_vl_tally_block( 'mega645' ) . '</div><div>' . tkx_vl_tally_block( 'power655' ) . '</div>' ) . '</div>';
	$main .= tkx_posts_block( 'Phân tích trong ngày', 3 );
	$main .= '<div class="tkx-twin">' . tkx_page_intro() . tkx_chat_section() . '</div>';
	return tkx_wide( $main );
}

function tkx_home_numbers( string $region ): string {
	$freq = tkx_stat_frequency( $region, 30 );
	$gan  = tkx_stat_gan( $region );
	$last = tkx_region_last_complete( $region );
	if ( ! $last || $freq['draws'] < 1 ) {
		return tkx_empty( 'Chưa đủ dữ liệu.' );
	}
	$hot = $freq['counts'];
	arsort( $hot );
	$sides = tkx_stat_head_tail( $region, 30 );
	$head  = (int) array_search( max( $sides['head'] ), $sides['head'], true );
	$sp    = tkx_column_special( (array) reset( $last['ps'] ) );
	$far   = (string) array_key_first( $gan );
	$top   = (string) array_key_first( $hot );
	$kpis  = array(
		array( 'Vắng lâu nhất', sprintf( '%02d', $far ), $gan[ $far ]['gap'] . ' ngày, kỷ lục ' . $gan[ $far ]['max'], 'lo-gan' ),
		array( 'Về nhiều nhất', sprintf( '%02d', $top ), $hot[ $top ] . ' lần trong ' . $freq['draws'] . ' ngày', 'tan-suat-loto' ),
		array( 'Đầu về nhiều', (string) $head, $sides['head'][ $head ] . ' lượt lô tô', 'dau-duoi' ),
		array( 'Đặc biệt gần nhất', $sp, tkx_t_province( (string) array_key_first( $last['ps'] ) ) . ', ' . tkx_t_date( $last['d'], false ), 'giai-dac-biet' ),
	);
	$html = '<ul class="tkx-gauges">';
	foreach ( $kpis as [ $label, $value, $note, $type ] ) {
		$html .= '<li><a href="' . esc_url( tkx_url_stats( $type, $region ) ) . '"><span>' . esc_html( $label ) . '</span><b>' . esc_html( $value ) . '</b><small>' . esc_html( $note ) . '</small></a></li>';
	}
	return $html . '</ul><div class="tkx-bento">' . tkx_home_heat( $freq ) . tkx_home_gaps( $gan, $region ) . tkx_home_bars( 'Đầu số', $sides['head'] ) . tkx_home_bars( 'Đuôi số', $sides['tail'] ) . '</div>';
}

function tkx_home_heat( array $freq ): string {
	$max  = max( $freq['counts'] );
	$min  = min( $freq['counts'] );
	$html = '';
	foreach ( $freq['counts'] as $pair => $count ) {
		$pair  = sprintf( '%02d', $pair );
		$html .= '<span class="tkx-intensity-c" data-lv="' . (int) round( 5 * ( $count - $min ) / max( 1, $max - $min ) ) . '" title="' . esc_attr( $pair . ': ' . $count . ' lần' ) . '"><b>' . esc_html( $pair ) . '</b><i>' . (int) $count . '</i></span>';
	}
	return '<section class="tkx-tile tkx-tile-map"><header><h2>Bản đồ 00–99</h2><p>Số lần về từ ' . esc_html( tkx_t_date( $freq['from'], false ) . ' đến ' . tkx_t_date( $freq['to'], false ) ) . ', ô đậm là về nhiều</p></header><div class="tkx-intensity">' . $html . '</div></section>';
}

function tkx_home_gaps( array $gan, string $region ): string {
	$rows = '';
	$top  = max( 1, (int) reset( $gan )['gap'] );
	foreach ( array_slice( $gan, 0, 12, true ) as $pair => $row ) {
		$rows .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><i style="--w:' . (int) round( 100 * $row['gap'] / $top ) . '%"></i><span>' . (int) $row['gap'] . ' ngày</span></li>';
	}
	return '<section class="tkx-tile tkx-tile-gap"><header><h2>Vắng lâu</h2><a href="' . esc_url( tkx_url_stats( 'lo-gan', $region ) ) . '">Xem đủ 100 cặp</a></header><ol class="tkx-ladder">' . $rows . '</ol></section>';
}

function tkx_home_specials(): string {
	$rows = '';
	foreach ( array_slice( tkx_stat_specials( 'mb', 8 ), 0, 7, true ) as $date => $cols ) {
		$rows .= '<li><a href="' . esc_url( tkx_url_region_date( 'mb', (string) $date ) ) . '">' . esc_html( tkx_t_date( (string) $date ) ) . '</a><span>' . esc_html( tkx_t_province( (string) array_key_first( $cols ) ) ) . '</span><b>' . esc_html( (string) reset( $cols ) ) . '</b></li>';
	}
	return '<section class="tkx-tile tkx-tile-topprizes"><header><h2>Đặc biệt miền Bắc</h2><a href="' . esc_url( tkx_url_stats( 'giai-dac-biet', 'mb' ) ) . '">Xem cả năm</a></header><ul>' . $rows . '</ul></section>';
}

function tkx_home_bars( string $title, array $values ): string {
	$max  = max( 1, max( $values ) );
	$html = '';
	foreach ( $values as $digit => $value ) {
		$html .= '<li' . ( $value === $max ? ' class="tkx-can-top"' : '' ) . '><span>' . (int) $value . '</span><i style="--h:' . (int) round( 100 * $value / $max ) . '%"></i><b>' . (int) $digit . '</b></li>';
	}
	return '<section class="tkx-tile tkx-tile-bars"><header><h2>' . esc_html( $title ) . '</h2><p>Tổng lượt về trong 30 ngày</p></header><ol class="tkx-poles">' . $html . '</ol></section>';
}
