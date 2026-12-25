<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_stat_n( int $default = 30 ): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : $default;
	return in_array( $n, array( 10, 30, 60, 100, 200 ), true ) ? $n : $default;
}

function xtt_stat_target_picker( string $type, string $current ): string {
	$html = '<form class="xtt-chosen" data-xtt-goto><label><span class="screen-reader-text">Miền / đài</span><select>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $id ) {
		if ( 'mb' === $id || $id === $current ) {
			$html .= '<option value="' . esc_attr( xtt_url_stats( $type, $id ) ) . '"' . selected( $current, $id, false ) . '>' . esc_html( xtt_t_code( $id ) . ' – ' . xtt_t_region( $id, true ) ) . '</option>';
		}
	}
	foreach ( array( 'mn', 'mt' ) as $region ) {
		$html .= '<optgroup label="' . esc_attr( 'Đài ' . xtt_t_region( $region ) ) . '">';
		foreach ( xtt_region_provinces( $region ) as $slug => $p ) {
			$html .= '<option value="' . esc_attr( xtt_url_stats( $type, $slug ) ) . '"' . selected( $current, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$html .= '</optgroup>';
	}
	return $html . '</select></label></form>';
}

function xtt_stat_type_tabs( string $current, string $target ): string {
	$items = array();
	foreach ( xtt_stat_types() as $type => $t ) {
		$items[ $type ] = array( $t['tab'] ?? $t['name'], xtt_url_stats( $type, $target ) );
	}
	return xtt_tabs( $items, $current, 'Loại thống kê' );
}

function xtt_kpis( array $items ): string {
	$html = '<div class="xtt-readings">';
	foreach ( $items as [ $label, $value, $sub ] ) {
		$html .= '<div class="xtt-metric"><span>' . esc_html( $label ) . '</span><p><b>' . esc_html( (string) $value ) . '</b>' . ( '' !== $sub ? '<small>' . esc_html( $sub ) . '</small>' : '' ) . '</p></div>';
	}
	return $html . '</div>';
}

function xtt_rank_table( string $title, array $rows, int $max, string $unit, string $tone = '' ): string {
	$html = '<section class="xtt-tile xtt-leaders' . ( '' !== $tone ? ' xtt-leaders-' . esc_attr( $tone ) : '' ) . '"><h3 class="xtt-tile-hh">' . esc_html( $title ) . '</h3><ol>';
	foreach ( $rows as $pair => $c ) {
		$html .= '<li>' . xtt_pair( $pair ) . '<i style="--w:' . (int) round( 100 * $c / max( 1, $max ) ) . '%"></i><b>' . (int) $c . '</b><small>' . esc_html( $unit ) . '</small></li>';
	}
	return $html . '</ol></section>';
}

function xtt_pair_counts( array $counts ): array {
	$out = array();
	foreach ( $counts as $l => $c ) {
		$out[ sprintf( '%02d', $l ) ] = (int) $c;
	}
	ksort( $out, SORT_STRING );
	return $out;
}

function xtt_view_stats( string $type, string $target ): string {
	$copy = xtt_copy(
		'stats',
		array(
			'stat'   => $type,
			'target' => $target,
		)
	);
	$base = xtt_url_stats( $type, $target );
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'region'    => xtt_target_region( $target ),
		)
	);
	$n       = xtt_stat_n( 30 );
	$choices = xtt_stat_types()[ $type ]['n'] ?? array();
	$nsel    = $choices ? xtt_n_select( array_combine( $choices, array_map( static fn( $c ) => add_query_arg( 'ky', $c, $base ), $choices ) ), $n ) : '';
	$main    = xtt_breadcrumbs( array( array( 'Thống kê', xtt_url_stats() ), array( $copy['h1'], '' ) ) );
	$main   .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$main   .= xtt_statrow( xtt_stat_type_tabs( $type, $target ), xtt_stat_target_picker( $type, $target ) . $nsel );

	switch ( $type ) {
		case 'lo-gan':
			$main .= xtt_stat_view_gan( $target );
			break;
		case 'tan-suat-loto':
			$main .= xtt_stat_view_frequency( $target, $n );
			break;
		case 'giai-dac-biet':
			$main .= xtt_stat_view_specials( $target );
			break;
		case 'dau-duoi':
			$main .= xtt_stat_view_head_tail( $target, $n );
			break;
		case 'lo-roi':
			$main .= xtt_stat_view_repeat( $target, $n );
			break;
		case 'tong':
			$main .= xtt_stat_view_sum( $target, $n );
			break;
		case 'chan-le':
			$main .= xtt_stat_view_parity( $target, $n );
			break;
	}
	return xtt_layout( $main );
}

function xtt_view_stats_hub(): string {
	$copy = xtt_copy( 'stats_hub' );
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url_stats() ) );
	$main  = xtt_breadcrumbs( array( array( 'Thống kê', '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	$regions = array( 'mb', 'mt', 'mn' );

	$gan_rows = array();
	$hot_rows = array();
	foreach ( $regions as $r ) {
		$g              = xtt_stat_gan( $r, 100 );
		$gan_rows[ $r ] = array_slice( $g, 0, 8, true );
		$f              = xtt_pair_counts( xtt_stat_frequency( $r, 30 )['counts'] );
		arsort( $f );
		$hot_rows[ $r ] = array_slice( $f, 0, 8, true );
	}
	$grid = static function ( string $title, array $rows, string $unit, string $type ) use ( $regions ): string {
		$html = '<section class="xtt-tile"><h2 class="xtt-tile-hh">' . esc_html( $title ) . '</h2><table class="xtt-datagrid xtt-datagrid-mosaic"><thead><tr><th scope="col">#</th>';
		foreach ( $regions as $r ) {
			$html .= '<th scope="col"><a href="' . esc_url( xtt_url_stats( $type, $r ) ) . '">' . esc_html( xtt_t_code( $r ) ) . '</a></th>';
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i < 8; $i++ ) {
			$html .= '<tr><th scope="row">' . ( $i + 1 ) . '</th>';
			foreach ( $regions as $r ) {
				$keys  = array_keys( $rows[ $r ] );
				$k     = $keys[ $i ] ?? null;
				$val   = null === $k ? '' : ( is_array( $rows[ $r ][ $k ] ) ? (int) $rows[ $r ][ $k ]['gap'] : (int) $rows[ $r ][ $k ] );
				$html .= '<td>' . ( null === $k ? '' : xtt_pair( $k ) . ' <small>' . $val . ' ' . esc_html( $unit ) . '</small>' ) . '</td>';
			}
			$html .= '</tr>';
		}
		return $html . '</tbody></table></section>';
	};
	$main .= '<div class="xtt-mosaic-2">' . $grid( 'Lô gan lâu chưa về', $gan_rows, 'ngày', 'lo-gan' ) . $grid( 'Lô về nhiều 30 kỳ', $hot_rows, 'lần', 'tan-suat-loto' ) . '</div>';

	$main .= '<section class="xtt-tile"><h2 class="xtt-tile-hh">Giải đặc biệt 10 ngày gần nhất</h2><div class="xtt-swipe"><table class="xtt-datagrid xtt-datagrid-mosaic"><thead><tr><th scope="col">Ngày</th>';
	foreach ( $regions as $r ) {
		$main .= '<th scope="col"><a href="' . esc_url( xtt_url_stats( 'giai-dac-biet', $r ) ) . '">' . esc_html( xtt_t_code( $r ) ) . '</a></th>';
	}
	$main .= '</tr></thead><tbody>';
	$sps   = array();
	foreach ( $regions as $r ) {
		$sps[ $r ] = xtt_stat_specials( $r, XTT_HEAD );
	}
	for ( $i = 0; $i < 10; $i++ ) {
		$d     = xtt_date_shift( xtt_today(), -$i );
		$cells = '';
		$any   = false;
		foreach ( $regions as $r ) {
			$list   = (array) ( $sps[ $r ][ $d ] ?? array() );
			$any    = $any || $list;
			$cells .= '<td>' . xtt_row_specials( $list ) . '</td>';
		}
		if ( $any ) {
			$main .= '<tr><th scope="row">' . esc_html( xtt_t_date( $d ) ) . '<small>' . esc_html( xtt_t_weekday( xtt_date_weekday( $d ) ) ) . '</small></th>' . $cells . '</tr>';
		}
	}
	$main .= '</tbody></table></div></section>';

	$main .= '<section class="xtt-tile"><h2 class="xtt-tile-hh">Tất cả thống kê</h2><table class="xtt-datagrid xtt-datagrid-hub"><tbody>';
	foreach ( xtt_stat_types() as $type => $t ) {
		$main .= '<tr><th scope="row">' . esc_html( $t['name'] ) . '<small>' . esc_html( $t['desc'] ) . '</small></th><td>';
		foreach ( $regions as $r ) {
			$main .= '<a class="xtt-pilltag" href="' . esc_url( xtt_url_stats( $type, $r ) ) . '">' . esc_html( xtt_t_code( $r ) ) . '</a>';
		}
		$main .= '</td></tr>';
	}
	$main .= '</tbody></table></section>';

	foreach ( array( 'mn', 'mt' ) as $region ) {
		$main .= '<section class="xtt-tile"><h2 class="xtt-tile-hh">Thống kê từng đài ' . esc_html( xtt_t_region( $region ) ) . '</h2><ul class="xtt-items xtt-items-4">';
		foreach ( xtt_region_provinces( $region ) as $slug => $p ) {
			$main .= '<li><a href="' . esc_url( xtt_url_stats( 'lo-gan', $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small><a href="' . esc_url( xtt_url_stats( 'tan-suat-loto', $slug ) ) . '">Tần suất</a> · <a href="' . esc_url( xtt_url_stats( 'giai-dac-biet', $slug ) ) . '">ĐB</a> · <a href="' . esc_url( xtt_url_stats( 'lo-roi', $slug ) ) . '">Rơi</a></small></li>';
		}
		$main .= '</ul></section>';
	}
	return xtt_layout( $main );
}

function xtt_stat_view_gan( string $target ): string {
	$gan = xtt_stat_gan( $target );
	if ( empty( $gan ) || -1 === reset( $gan )['gap'] ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$unit   = isset( xtt_regions()[ $target ] ) ? 'ngày' : 'kỳ';
	$draws  = xtt_stat_complete_draws( $target );
	$top    = sprintf( '%02d', array_key_first( $gan ) );
	$record = array( '', 0 );
	$over   = 0;
	foreach ( $gan as $l => $row ) {
		if ( $row['max'] > $record[1] ) {
			$record = array( sprintf( '%02d', $l ), (int) $row['max'] );
		}
		$over += (int) ( $row['gap'] >= 10 );
	}
	$html = xtt_kpis(
		array(
			array( 'Gan lâu nhất', $top, reset( $gan )['gap'] . ' ' . $unit . ' chưa về' ),
			array( 'Kỷ lục gan', $record[0], $record[1] . ' ' . $unit ),
			array( 'Gan từ 10 ' . $unit, $over, 'trên 100 cặp số' ),
			array( 'Dữ liệu', count( $draws ), 'kỳ từ ' . xtt_t_date( (string) ( end( $draws )['d'] ?? '' ) ) ),
		)
	);

	$table = static function ( array $rows ) use ( $unit ): string {
		$out = '';
		foreach ( $rows as $l => $row ) {
			$out .= '<tr><th scope="row">' . xtt_pair( $l ) . '</th><td>' . xtt_bar( (int) $row['gap'], (int) $row['max'] ) . '</td><td>' . (int) $row['max'] . ' ' . $unit . '</td><td>' . esc_html( xtt_t_date( $row['last'], false ) ) . '</td></tr>';
		}
		return xtt_table( 'xtt-datagrid-stat', array( 'Số', 'Gan', 'Cực đại', 'Về gần nhất' ), $out );
	};
	$top30 = array_slice( $gan, 0, 30, true );
	$html .= xtt_section( 'Top 30 lô gan' ) . '<div class="xtt-mosaic-2">' . $table( array_slice( $top30, 0, 15, true ) ) . $table( array_slice( $top30, 15, 15, true ) ) . '</div>';

	$max   = max( 1, (int) reset( $gan )['gap'] );
	$html .= xtt_section( 'Bảng gan 00 – 99' ) . '<div class="xtt-heatmap xtt-heatmap-gan">';
	ksort( $gan );
	foreach ( $gan as $l => $row ) {
		$l     = sprintf( '%02d', $l );
		$lvl   = min( 5, (int) floor( 6 * $row['gap'] / ( $max + 1 ) ) );
		$html .= '<span class="xtt-heatmap-c" data-lv="' . $lvl . '" title="' . esc_attr( $l . ': ' . $row['gap'] . ' ' . $unit . ' chưa về, cực đại ' . $row['max'] ) . '"><b>' . esc_html( $l ) . '</b><i>' . (int) $row['gap'] . '</i></span>';
	}
	return $html . '</div>';
}

function xtt_stat_view_frequency( string $target, int $n ): string {
	$f = xtt_stat_frequency( $target, $n );
	if ( 0 === $f['draws'] ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$counts = xtt_pair_counts( $f['counts'] );
	$total  = array_sum( $counts );
	$max    = max( 1, max( $counts ) );
	$min    = min( $counts );
	$hot    = $counts;
	arsort( $hot );
	$cold = $counts;
	asort( $cold );
	$html = xtt_kpis(
		array(
			array( 'Số kỳ', $f['draws'], xtt_t_date( $f['from'], false ) . ' – ' . xtt_t_date( $f['to'], false ) ),
			array( 'Tổng lô tô', $total, 'trung bình ' . round( $total / 100, 1 ) . ' lần/cặp' ),
			array( 'Về nhiều nhất', array_key_first( $hot ), reset( $hot ) . ' lần' ),
			array( 'Về ít nhất', array_key_first( $cold ), reset( $cold ) . ' lần' ),
		)
	);
	$html .= '<div class="xtt-heatmap">';
	foreach ( $counts as $l => $c ) {
		$lvl   = $max === $min ? 0 : (int) round( 5 * ( $c - $min ) / ( $max - $min ) );
		$html .= '<span class="xtt-heatmap-c" data-lv="' . $lvl . '" title="' . esc_attr( $l . ': ' . $c . ' lần' ) . '"><b>' . esc_html( (string) $l ) . '</b><i>' . $c . '</i></span>';
	}
	$html .= '</div>';

	$doubles = array();
	for ( $i = 0; $i <= 9; $i++ ) {
		$doubles[ $i . $i ] = $counts[ $i . $i ];
	}
	arsort( $doubles );
	$html .= '<div class="xtt-mosaic-3">'
		. xtt_rank_table( 'Về nhiều nhất', array_slice( $hot, 0, 10, true ), $max, 'lần', 'hot' )
		. xtt_rank_table( 'Về ít nhất', array_slice( $cold, 0, 10, true ), $max, 'lần', 'cold' )
		. xtt_rank_table( 'Lô kép', $doubles, $max, 'lần' )
		. '</div>';
	return $html . xtt_section( 'Đầu – đuôi ' . $n . ' kỳ' ) . xtt_head_tail_table( $target, $n );
}

function xtt_head_tail_table( string $target, int $n ): string {
	$counts = xtt_pair_counts( xtt_stat_frequency( $target, $n )['counts'] );
	$head   = array_fill( 0, 10, 0 );
	$tail   = array_fill( 0, 10, 0 );
	$sum    = array_fill( 0, 10, 0 );
	foreach ( $counts as $l => $c ) {
		$l                                     = (string) $l;
		$head[ (int) $l[0] ]                  += $c;
		$tail[ (int) $l[1] ]                  += $c;
		$sum[ ( (int) $l[0] + (int) $l[1] ) % 10 ] += $c;
	}
	$sph = array_fill( 0, 10, 0 );
	$spt = array_fill( 0, 10, 0 );
	foreach ( array_slice( xtt_stat_specials( $target ), 0, $n, true ) as $cols ) {
		foreach ( $cols as $sp ) {
			$two = substr( (string) $sp, -2 );
			++$sph[ (int) $two[0] ];
			++$spt[ (int) $two[1] ];
		}
	}
	$html = '';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<tr><th scope="row"><span class="xtt-twosome">' . $i . '</span></th><td>' . xtt_bar( $head[ $i ], max( $head ) ) . '</td><td>' . xtt_bar( $tail[ $i ], max( $tail ), ' xtt-beam-alt' ) . '</td><td>' . xtt_bar( $sum[ $i ], max( $sum ), ' xtt-beam-alt' ) . '</td><td class="xtt-can-num">' . $sph[ $i ] . '</td><td class="xtt-can-num">' . $spt[ $i ] . '</td></tr>';
	}
	return xtt_table( 'xtt-datagrid-ht', array( 'Số', 'Đầu', 'Đuôi', 'Tổng', 'Đầu ĐB', 'Đuôi ĐB' ), $html );
}

function xtt_stat_view_head_tail( string $target, int $n ): string {
	$ht = xtt_stat_head_tail( $target, $n );
	if ( 0 === $ht['draws'] ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$pick = static function ( array $a, bool $most ): array {
		$v = $most ? max( $a ) : min( $a );
		return array( (string) array_search( $v, $a, true ), $v );
	};
	[ $hm, $hmv ] = $pick( $ht['head'], true );
	[ $hl, $hlv ] = $pick( $ht['head'], false );
	[ $tm, $tmv ] = $pick( $ht['tail'], true );
	[ $tl, $tlv ] = $pick( $ht['tail'], false );
	return xtt_kpis(
		array(
			array( 'Đầu về nhiều', $hm, $hmv . ' lần' ),
			array( 'Đầu về ít', $hl, $hlv . ' lần' ),
			array( 'Đuôi về nhiều', $tm, $tmv . ' lần' ),
			array( 'Đuôi về ít', $tl, $tlv . ' lần' ),
		)
	) . xtt_head_tail_table( $target, $n );
}

function xtt_specials_kpis( array $rows, string $label ): string {
	$heads = array_fill( 0, 10, 0 );
	$tails = array_fill( 0, 10, 0 );
	$even  = 0;
	foreach ( $rows as [ , , $sp ] ) {
		$two = substr( $sp, -2 );
		++$heads[ (int) $two[0] ];
		++$tails[ (int) $two[1] ];
		$even += (int) ( 0 === (int) $two[1] % 2 );
	}
	return xtt_kpis(
		array(
			array( 'Số giải', count( $rows ), $label ),
			array( 'Đuôi chẵn / lẻ', $even . ' / ' . ( count( $rows ) - $even ), 'theo chữ số cuối' ),
			array( 'Đầu về nhiều', (string) array_search( max( $heads ), $heads, true ), max( $heads ) . ' lần' ),
			array( 'Đuôi về nhiều', (string) array_search( max( $tails ), $tails, true ), max( $tails ) . ' lần' ),
		)
	);
}

function xtt_specials_table( array $rows, bool $multi ): string {
	$body = '';
	foreach ( $rows as [ $date, $slug, $sp ] ) {
		$two   = substr( $sp, -2 );
		$body .= '<tr>' . xtt_stat_date_cell( $date ) . ( $multi ? '<td>' . esc_html( xtt_t_province( $slug ) ) . '</td>' : '' ) . '<td class="xtt-can-db">' . esc_html( $sp ) . '</td><td class="xtt-can-num">' . esc_html( $two[0] ) . '</td><td class="xtt-can-num">' . esc_html( $two[1] ) . '</td><td class="xtt-can-num">' . ( ( (int) $two[0] + (int) $two[1] ) % 10 ) . '</td><td>' . ( 0 === (int) $two[1] % 2 ? 'Chẵn' : 'Lẻ' ) . '</td><td>' . ( (int) $two >= 50 ? 'Tài' : 'Xỉu' ) . '</td></tr>';
	}
	return xtt_table( 'xtt-datagrid-rows xtt-datagrid-hist', array_merge( array( 'Ngày' ), $multi ? array( 'Đài' ) : array(), array( 'Giải đặc biệt', 'Đầu', 'Đuôi', 'Tổng', 'Chẵn/lẻ', 'Tài/xỉu' ) ), $body );
}

function xtt_stat_view_specials( string $target ): string {
	$specials = xtt_stat_specials( $target );
	if ( empty( $specials ) ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$base = xtt_url_stats( 'giai-dac-biet', $target );
	if ( isset( $_GET['thang'] ) ) {
		$m = sanitize_text_field( wp_unslash( $_GET['thang'] ) );
		wp_safe_redirect( $base . ( preg_match( '/^\d{4}-\d{2}$/', $m ) ? '#thang-' . $m : '' ), 301, 'Xoso' );
		exit;
	}
	$is_region = isset( xtt_regions()[ $target ] );
	$link      = static fn( string $date ): string => $is_region ? xtt_url_region_date( $target, $date ) : xtt_url_province( $target, $date );
	$rows      = array();
	foreach ( $specials as $date => $cols ) {
		foreach ( $cols as $slug => $sp ) {
			$rows[] = array( (string) $date, (string) $slug, (string) $sp );
		}
	}

	if ( ! $is_region ) {
		$draws = count( $rows );
		$sizes = array_values( array_filter( array( 15, 30, 60 ), static fn( $n ) => $n <= max( 15, $draws ) ) );
		$tabs  = array();
		foreach ( $sizes as $n ) {
			$tabs[ 'ky-' . $n ] = array( $n . ' kỳ', '#ky-' . $n );
		}
		$html = '<div class="xtt-panels" data-xtt-panels data-default="ky-15">' . xtt_tabs( $tabs, 'ky-15', 'Số kỳ' );
		foreach ( $sizes as $n ) {
			$set   = array_slice( $rows, 0, $n );
			$grid  = '<ol class="xtt-monthgrid">';
			foreach ( $set as $i => [ $date, , $sp ] ) {
				$grid .= '<li' . ( 0 === $i ? ' class="xtt-can-new"' : '' ) . '><a href="' . esc_url( $link( $date ) ) . '"><small>' . esc_html( xtt_t_weekday( xtt_date_weekday( $date ), true ) . ' ' . xtt_t_date( $date, false ) ) . '</small><b>' . xtt_sp_mark( $sp, 'em' ) . '</b></a></li>';
			}
			$grid .= '</ol>';
			$from  = (string) end( $set )[0];
			$html .= '<div class="xtt-slab" data-xtt-panel="ky-' . $n . '"' . ( 15 === $n ? '' : ' hidden' ) . '>'
				. xtt_specials_kpis( $set, $n . ' kỳ từ ' . xtt_t_date( $from, false ) )
				. xtt_section( 'Bảng đặc biệt ' . $n . ' kỳ' ) . $grid
				. xtt_section( 'Chi tiết ' . $n . ' kỳ' ) . xtt_specials_table( $set, false ) . '</div>';
		}
		return $html . '</div>';
	}

	$months = xtt_specials_by_month( $target );
	$keys   = array_keys( $months );
	$picker = '<label class="xtt-monthpick"><span>Chọn tháng</span><select data-xtt-month aria-label="Chọn tháng">';
	$year   = '';
	foreach ( $keys as $month ) {
		$y = substr( $month, 0, 4 );
		if ( $y !== $year ) {
			$picker .= ( '' !== $year ? '</optgroup>' : '' ) . '<optgroup label="Năm ' . esc_attr( $y ) . '">';
			$year    = $y;
		}
		$picker .= '<option value="thang-' . esc_attr( $month ) . '">' . esc_html( xtt_specials_month_label( $month ) ) . ' (' . count( $months[ $month ] ) . ' giải)</option>';
	}
	$picker .= '</optgroup></select></label><p class="xtt-annotation">Dữ liệu ' . count( $keys ) . ' tháng, từ ' . esc_html( xtt_specials_month_label( (string) end( $keys ) ) ) . ' đến nay.</p>';
	$html    = '<div class="xtt-panels" data-xtt-panels data-default="thang-' . esc_attr( (string) $keys[0] ) . '">' . $picker;
	foreach ( $keys as $i => $month ) {
		if ( $i < XTT_SPECIALS_INLINE ) {
			$html .= '<div class="xtt-slab" data-xtt-panel="thang-' . esc_attr( $month ) . '"' . ( 0 === $i ? '' : ' hidden' ) . '>' . xtt_specials_month_panel( $target, $month, $months ) . '</div>';
		} else {
			$src   = add_query_arg( array( 'target' => $target, 'month' => $month ), rest_url( 'xosotructiep/v1/specials' ) );
			$html .= '<div class="xtt-slab" data-xtt-panel="thang-' . esc_attr( $month ) . '" data-xtt-src="' . esc_url( $src ) . '" hidden><div class="xtt-hollow"><p>Đang tải ' . esc_html( xtt_lcfirst( xtt_specials_month_label( $month ) ) ) . '…</p></div></div>';
		}
	}
	return $html . '</div>';
}

const XTT_SPECIALS_INLINE = 3;

function xtt_specials_month_label( string $ym ): string {
	return 'Tháng ' . substr( $ym, 5 ) . '/' . substr( $ym, 0, 4 );
}

function xtt_specials_by_month( string $target ): array {
	$out = array();
	foreach ( xtt_stat_specials( $target ) as $date => $cols ) {
		foreach ( $cols as $slug => $sp ) {
			$out[ substr( (string) $date, 0, 7 ) ][] = array( (string) $date, (string) $slug, (string) $sp );
		}
	}
	krsort( $out );
	return $out;
}

function xtt_specials_month_panel( string $target, string $month, array $months ): string {
	$keys  = array_keys( $months );
	$i     = (int) array_search( $month, $keys, true );
	$rows  = $months[ $month ] ?? array();
	$multi = 'mb' !== $target;
	$link  = static fn( string $date ): string => xtt_url_region_date( $target, $date );
	$prev  = $keys[ $i + 1 ] ?? '';
	$next  = $keys[ $i - 1 ] ?? '';
	$label = xtt_specials_month_label( $month );
	$nav   = '<nav class="xtt-dayshift xtt-dayshift-document" aria-label="Chọn tháng">'
		. ( '' !== $prev ? '<a rel="prev" href="#thang-' . esc_attr( $prev ) . '">‹ ' . esc_html( xtt_specials_month_label( $prev ) ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( $label ) . '</strong>'
		. ( '' !== $next ? '<a rel="next" href="#thang-' . esc_attr( $next ) . '">' . esc_html( xtt_specials_month_label( $next ) ) . ' ›</a>' : '<span></span>' ) . '</nav>';

	$specials = array();
	foreach ( $rows as [ $date, $slug, $sp ] ) {
		$specials[ $date ][ $slug ] = $sp;
	}
	$first = xtt_date_obj( $month . '-01' );
	$cal   = '<div class="xtt-calendar"><div class="xtt-calendar-w">';
	foreach ( array_keys( xtt_weekdays() ) as $wd ) {
		$cal .= '<span>' . esc_html( xtt_t_weekday( $wd, true ) ) . '</span>';
	}
	$cal .= '</div><div class="xtt-calendar-d">' . str_repeat( '<span class="xtt-calendar-cross"></span>', (int) $first->format( 'N' ) - 1 );
	for ( $d = 1, $days = (int) $first->format( 't' ); $d <= $days; $d++ ) {
		$date = $month . '-' . sprintf( '%02d', $d );
		$cell = '<span class="xtt-calendar-cipher">' . $d . '</span>';
		foreach ( (array) ( $specials[ $date ] ?? array() ) as $slug => $sp ) {
			$cell .= '<a class="xtt-calendar-headprizes" href="' . esc_url( $link( $date ) ) . '" title="' . esc_attr( ( $multi ? xtt_t_province( (string) $slug ) . ': ' : '' ) . $sp ) . '">' . xtt_sp_mark( (string) $sp ) . '</a>';
		}
		$cal .= '<div class="xtt-calendar-c' . ( empty( $specials[ $date ] ) ? ' xtt-can-empty' : '' ) . '">' . $cell . '</div>';
	}
	$cal .= '</div></div>';

	return $nav . xtt_specials_kpis( $rows, $label ) . $cal
		. xtt_specials_month_text( $target, $month, $rows, $months[ $prev ] ?? array() )
		. xtt_section( 'Chi tiết ' . xtt_lcfirst( $label ) ) . xtt_specials_table( $rows, $multi );
}

function xtt_specials_month_text( string $target, string $month, array $rows, array $prev_rows ): string {
	if ( empty( $rows ) ) {
		return '';
	}
	$region = xtt_regions()[ $target ] ?? array( 'name' => '', 'short' => '' );
	$label  = xtt_lcfirst( xtt_specials_month_label( $month ) );
	$n      = count( $rows );
	$heads  = array_fill( 0, 10, 0 );
	$tails  = array_fill( 0, 10, 0 );
	$pairs  = array();
	$sums   = array_fill( 0, 10, 0 );
	$even   = 0;
	$big    = 0;
	$max    = $rows[0];
	$min    = $rows[0];
	foreach ( $rows as $r ) {
		$two = substr( $r[2], -2 );
		++$heads[ (int) $two[0] ];
		++$tails[ (int) $two[1] ];
		++$sums[ ( (int) $two[0] + (int) $two[1] ) % 10 ];
		$pairs[ $two ] = ( $pairs[ $two ] ?? 0 ) + 1;
		$even         += (int) ( 0 === (int) $two[1] % 2 );
		$big          += (int) ( (int) $two >= 50 );
		$max           = (int) $r[2] > (int) $max[2] ? $r : $max;
		$min           = (int) $r[2] < (int) $min[2] ? $r : $min;
	}
	$top   = static function ( array $c ): array {
		$m = max( $c );
		return array( implode( ', ', array_keys( $c, $m, true ) ), $m );
	};
	[ $hk, $hv ] = $top( $heads );
	[ $tk, $tv ] = $top( $tails );
	[ $sk, $sv ] = $top( $sums );
	$no_head     = array_keys( $heads, 0, true );
	$no_tail     = array_keys( $tails, 0, true );
	arsort( $pairs );
	$repeat      = array_filter( $pairs, static fn( $v ) => $v > 1 );
	$where       = static fn( array $r ): string => xtt_t_date( $r[0], false ) . ( 'mb' !== $target ? ' (' . xtt_t_province( $r[1] ) . ')' : '' );

	$p1 = sprintf(
		'Trong %s, %s có %d giải đặc biệt%s. Giải lớn nhất là %s ngày %s, nhỏ nhất là %s ngày %s.',
		esc_html( $label ),
		esc_html( $region['short'] . ' – xổ số ' . xtt_lcfirst( $region['name'] ) ),
		$n,
		'mb' !== $target ? ' (tính tất cả các đài)' : '',
		'<strong>' . esc_html( $max[2] ) . '</strong>',
		esc_html( $where( $max ) ),
		'<strong>' . esc_html( $min[2] ) . '</strong>',
		esc_html( $where( $min ) )
	);
	$most = static fn( string $what, string $k, int $v ): string => $v > 1
		? $what . ' <strong>' . esc_html( $k ) . '</strong> về nhiều nhất (' . $v . ' lần)'
		: 'chưa ' . $what . ' nào về quá 1 lần';
	$p2   = sprintf(
		'Xét 2 số cuối: %s, %s, %s.%s%s',
		$most( 'đầu', $hk, $hv ),
		$most( 'đuôi', $tk, $tv ),
		$most( 'tổng', $sk, $sv ),
		$no_head ? ' Đầu chưa về trong tháng: ' . esc_html( implode( ', ', $no_head ) ) . '.' : ' Đủ 10 đầu từ 0 đến 9 đều đã về.',
		$no_tail ? ' Đuôi chưa về: ' . esc_html( implode( ', ', $no_tail ) ) . '.' : ''
	);
	$p3 = sprintf(
		'Tỷ lệ đuôi chẵn/lẻ là %d/%d, tài (50–99)/xỉu (00–49) là %d/%d.%s',
		$even,
		$n - $even,
		$big,
		$n - $big,
		$repeat
			? ' Cặp số cuối về lặp lại: ' . esc_html( implode( ', ', array_map( static fn( $k, $v ) => sprintf( '%02d', $k ) . ' (' . $v . ' lần)', array_keys( array_slice( $repeat, 0, 5, true ) ), array_slice( $repeat, 0, 5, true ) ) ) ) . '.'
			: ' Không có cặp 2 số cuối nào về lặp lại trong tháng.'
	);
	$p4 = '';
	if ( $prev_rows ) {
		$pn    = count( $prev_rows );
		$pbig  = 0;
		foreach ( $prev_rows as $r ) {
			$pbig += (int) ( (int) substr( $r[2], -2 ) >= 50 );
		}
		$p4 = sprintf(
			'So với tháng trước (%d giải), tỷ lệ tài tháng này %s (%d%% so với %d%%).',
			$pn,
			round( 100 * $big / $n ) >= round( 100 * $pbig / max( 1, $pn ) ) ? 'cao hơn hoặc bằng' : 'thấp hơn',
			(int) round( 100 * $big / $n ),
			(int) round( 100 * $pbig / max( 1, $pn ) )
		);
	}
	return '<section class="xtt-tile xtt-foreword xtt-stat-prose"><h2>Nhận xét giải đặc biệt ' . esc_html( $label ) . '</h2><p>' . $p1 . '</p><p>' . $p2 . '</p><p>' . $p3 . ( $p4 ? ' ' . $p4 : '' ) . '</p><p class="xtt-annotation">Thống kê chỉ mang tính tham khảo, tổng hợp từ kết quả đã quay.</p></section>';
}

function xtt_pair_chips( array $pairs, string $hot = '', int $rows = 0 ): string {
	if ( empty( $pairs ) ) {
		return '<span class="xtt-muted">–</span>';
	}
	$out = '';
	foreach ( $pairs as $l ) {
		$l    = sprintf( '%02d', $l );
		$out .= '<span class="xtt-numdot' . ( $l === $hot ? ' xtt-can-db' : '' ) . '">' . esc_html( $l ) . '</span>';
	}
	return $rows > 1
		? '<span class="xtt-numchips xtt-numchips-rows" style="--c:' . (int) ceil( count( $pairs ) / $rows ) . '">' . $out . '</span>'
		: '<span class="xtt-numchips">' . $out . '</span>';
}

function xtt_row_specials( array $sps ): string {
	$out = array();
	foreach ( $sps as $sp ) {
		$out[] = '<span class="xtt-headnum">' . xtt_sp_mark( $sp ) . '</span>';
	}
	return implode( ' ', $out );
}

function xtt_stat_date_cell( string $date ): string {
	return '<th scope="row">' . esc_html( xtt_t_date( $date, false ) ) . '<small>' . esc_html( xtt_t_weekday( xtt_date_weekday( $date ), true ) ) . '</small></th>';
}

function xtt_stat_view_repeat( string $target, int $n ): string {
	$rows = xtt_stat_rows( $target, $n );
	if ( count( $rows ) < 2 ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$counts = array();
	$table  = '';
	$total  = 0;
	$sp_hit = 0;
	$kys    = min( $n, count( $rows ) - 1 );
	$first  = 0;
	for ( $i = 0; $i < $kys; $i++ ) {
		$cur  = array_unique( $rows[ $i ]['loto'] );
		$prev = array_flip( $rows[ $i + 1 ]['loto'] );
		$roi  = array_values( array_filter( $cur, static fn( $l ) => isset( $prev[ $l ] ) ) );
		sort( $roi, SORT_STRING );
		foreach ( $roi as $l ) {
			$counts[ $l ] = ( $counts[ $l ] ?? 0 ) + 1;
		}
		$total += count( $roi );
		$first  = 0 === $i ? count( $roi ) : $first;
		$sp2    = array_map( static fn( $x ) => substr( $x, -2 ), array_values( $rows[ $i ]['sp'] ) );
		$hit    = array_values( array_filter( $sp2, static fn( $l ) => isset( $prev[ $l ] ) ) );
		$sp_hit += (int) ! empty( $hit );
		$table .= '<tr>' . xtt_stat_date_cell( $rows[ $i ]['d'] ) . '<td class="xtt-can-num">' . count( $roi ) . '</td><td>' . xtt_pair_chips( $roi, (string) ( $hit[0] ?? '' ) ) . '</td><td>' . xtt_row_specials( array_values( $rows[ $i ]['sp'] ) ) . '</td></tr>';
	}
	arsort( $counts );
	$latest = array_values( array_unique( $rows[0]['loto'] ) );
	sort( $latest, SORT_STRING );

	$html  = xtt_kpis(
		array(
			array( 'Kỳ mới nhất', $first . ' cặp', 'rơi từ kỳ ' . xtt_t_date( $rows[1]['d'], false ) ),
			array( 'Trung bình', round( $total / max( 1, $kys ), 1 ), 'cặp rơi mỗi kỳ' ),
			array( 'Rơi nhiều nhất', $counts ? sprintf( '%02d', array_key_first( $counts ) ) : '–', $counts ? reset( $counts ) . ' lần / ' . $kys . ' kỳ' : '' ),
			array( 'ĐB trùng lô kỳ trước', $sp_hit . ' kỳ', 'đuôi ĐB rơi từ lô' ),
		)
	);
	$top   = array_slice( $counts, 0, 10, true );
	$html .= '<div class="xtt-mosaic-2">' . xtt_rank_table( 'Rơi nhiều nhất ' . $kys . ' kỳ', $top, max( 1, (int) reset( $top ) ), 'lần', 'hot' )
		. '<section class="xtt-tile"><h3 class="xtt-tile-hh">Lô tô kỳ ' . esc_html( xtt_t_date( $rows[0]['d'], false ) ) . ' – có thể rơi kỳ tới</h3><div class="xtt-tile-b">' . xtt_pair_chips( $latest ) . '</div></section></div>';
	return $html . xtt_section( 'Lô rơi từng kỳ' ) . xtt_table( 'xtt-datagrid-rows', array( 'Ngày', 'Số cặp', 'Lô rơi từ kỳ trước', 'Đặc biệt' ), $table );
}

function xtt_stat_view_sum( string $target, int $n ): string {
	$rows = array_slice( xtt_stat_rows( $target, $n ), 0, $n );
	if ( empty( $rows ) ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$sum   = static fn( string $l ): int => ( (int) $l[0] + (int) $l[1] ) % 10;
	$lo    = array_fill( 0, 10, 0 );
	$sp    = array_fill( 0, 10, 0 );
	$gap   = array_fill( 0, 10, -1 );
	$table = '';
	foreach ( $rows as $i => $row ) {
		$day = array_fill( 0, 10, 0 );
		foreach ( $row['loto'] as $l ) {
			++$lo[ $sum( $l ) ];
			++$day[ $sum( $l ) ];
		}
		$ts = array();
		foreach ( $row['sp'] as $x ) {
			$t = $sum( substr( $x, -2 ) );
			++$sp[ $t ];
			$ts[] = $t;
			if ( -1 === $gap[ $t ] ) {
				$gap[ $t ] = $i;
			}
		}
		$dmax   = max( $day );
		$table .= '<tr>' . xtt_stat_date_cell( $row['d'] ) . '<td>' . xtt_row_specials( array_values( $row['sp'] ) ) . '</td><td class="xtt-can-num xtt-can-db">' . esc_html( implode( ', ', array_unique( $ts ) ) ) . '</td>';
		foreach ( $day as $c ) {
			$table .= '<td class="xtt-can-num' . ( $c === $dmax ? ' xtt-can-max' : '' ) . '">' . $c . '</td>';
		}
		$table .= '</tr>';
	}
	$lmax = max( $lo );
	$lmin = min( $lo );
	$html = xtt_kpis(
		array(
			array( 'Tổng lô về nhiều', (string) array_search( $lmax, $lo, true ), $lmax . ' lần / ' . count( $rows ) . ' kỳ' ),
			array( 'Tổng lô về ít', (string) array_search( $lmin, $lo, true ), $lmin . ' lần' ),
			array( 'Tổng ĐB về nhiều', (string) array_search( max( $sp ), $sp, true ), max( $sp ) . ' lần' ),
			array( 'Tổng ĐB mới nhất', (string) $sum( substr( (string) ( array_values( $rows[0]['sp'] )[0] ?? '00' ), -2 ) ), xtt_t_date( $rows[0]['d'], false ) ),
		)
	);
	$body  = '';
	$head  = array( 'Ngày', 'Đặc biệt', 'Tổng ĐB' );
	for ( $t = 0; $t <= 9; $t++ ) {
		$pairs = array();
		for ( $a = 0; $a <= 9; $a++ ) {
			$pairs[] = sprintf( '%d%d', $a, ( $t - $a + 10 ) % 10 );
		}
		$body  .= '<tr><th scope="row"><span class="xtt-twosome">' . $t . '</span></th><td>' . xtt_pair_chips( $pairs ) . '</td><td>' . xtt_bar( $lo[ $t ], $lmax ) . '</td><td class="xtt-can-num">' . $sp[ $t ] . '</td><td class="xtt-can-num">' . ( -1 === $gap[ $t ] ? '&gt;' . count( $rows ) : $gap[ $t ] ) . '</td></tr>';
		$head[] = 'T' . $t;
	}
	return $html . xtt_table( 'xtt-datagrid-sum', array( 'Tổng', 'Các cặp số', 'Lô tô', 'ĐB về', 'ĐB gan' ), $body )
		. xtt_section( 'Tổng lô tô từng kỳ' ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-dense', $head, $table );
}

function xtt_stat_view_parity( string $target, int $n ): string {
	$rows = array_slice( xtt_stat_rows( $target, $n ), 0, $n );
	if ( empty( $rows ) ) {
		return xtt_empty( 'Chưa đủ dữ liệu.' );
	}
	$groups = array(
		'cc' => array( 'Chẵn – chẵn', 'Đầu chẵn, đuôi chẵn' ),
		'cl' => array( 'Chẵn – lẻ', 'Đầu chẵn, đuôi lẻ' ),
		'lc' => array( 'Lẻ – chẵn', 'Đầu lẻ, đuôi chẵn' ),
		'll' => array( 'Lẻ – lẻ', 'Đầu lẻ, đuôi lẻ' ),
		'to' => array( 'Tài', 'Cặp số 50 – 99' ),
		'nh' => array( 'Xỉu', 'Cặp số 00 – 49' ),
	);
	$kind = static function ( string $l ): array {
		return array( ( (int) $l[0] % 2 ? 'l' : 'c' ) . ( (int) $l[1] % 2 ? 'l' : 'c' ), (int) $l >= 50 ? 'to' : 'nh' );
	};
	$lo    = array_fill_keys( array_keys( $groups ), 0 );
	$sp    = array_fill_keys( array_keys( $groups ), 0 );
	$all   = 0;
	$nsp   = 0;
	$table = '';
	foreach ( $rows as $row ) {
		$day = array_fill_keys( array_keys( $groups ), 0 );
		foreach ( $row['loto'] as $l ) {
			foreach ( $kind( $l ) as $k ) {
				++$lo[ $k ];
				++$day[ $k ];
			}
			++$all;
		}
		$tags = array();
		foreach ( $row['sp'] as $x ) {
			[ $p, $b ] = $kind( substr( $x, -2 ) );
			++$sp[ $p ];
			++$sp[ $b ];
			++$nsp;
			$tags[] = '<span class="xtt-parity xtt-parity-' . $p . '">' . esc_html( $groups[ $p ][0] ) . '</span><span class="xtt-parity xtt-parity-' . $b . '">' . esc_html( $groups[ $b ][0] ) . '</span>';
		}
		$table .= '<tr>' . xtt_stat_date_cell( $row['d'] ) . '<td>' . xtt_row_specials( array_values( $row['sp'] ) ) . '</td><td class="xtt-kindmarks">' . implode( '<br>', $tags ) . '</td>';
		foreach ( $day as $c ) {
			$table .= '<td class="xtt-can-num">' . $c . '</td>';
		}
		$table .= '</tr>';
	}
	$pct  = static fn( int $v, int $t ): string => $t ? round( 100 * $v / $t ) . '%' : '–';
	$even = $lo['cc'] + $lo['lc'];
	$html = xtt_kpis(
		array(
			array( 'Lô đuôi chẵn', $pct( $even, $all ), $even . ' / ' . $all . ' lô tô' ),
			array( 'Lô tài 50–99', $pct( $lo['to'], $all ), $lo['to'] . ' / ' . $all . ' lô tô' ),
			array( 'ĐB đuôi chẵn', ( $sp['cc'] + $sp['lc'] ) . ' / ' . $nsp, 'giải đặc biệt' ),
			array( 'ĐB tài / xỉu', $sp['to'] . ' / ' . $sp['nh'], count( $rows ) . ' kỳ gần nhất' ),
		)
	);
	$max  = max( $lo );
	$body = '';
	foreach ( $groups as $k => [ $label, $desc ] ) {
		$body .= '<tr><th scope="row" class="xtt-tl"><span class="xtt-parity xtt-parity-' . $k . '">' . esc_html( $label ) . '</span><small>' . esc_html( $desc ) . '</small></th><td>' . xtt_bar( $lo[ $k ], $max, in_array( $k, array( 'to', 'nh' ), true ) ? ' xtt-beam-alt' : '' ) . '</td><td class="xtt-can-num">' . esc_html( $pct( $lo[ $k ], $all ) ) . '</td><td class="xtt-can-num">' . $sp[ $k ] . '</td></tr>';
	}
	return $html . xtt_table( 'xtt-datagrid-sum', array( 'Nhóm', 'Lô tô', 'Tỷ lệ', 'ĐB về' ), $body )
		. xtt_section( 'Chẵn lẻ, tài xỉu từng kỳ' ) . xtt_table( 'xtt-datagrid-rows xtt-datagrid-dense', array( 'Ngày', 'Đặc biệt', 'Loại ĐB', 'CC', 'CL', 'LC', 'LL', 'Tài', 'Xỉu' ), $table );
}
