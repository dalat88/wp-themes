<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_stat_n( int $default = 30 ): int {
	$n = isset( $_GET['ky'] ) ? absint( wp_unslash( $_GET['ky'] ) ) : $default;
	return in_array( $n, array( 10, 30, 60, 100, 200 ), true ) ? $n : $default;
}

function smn_stat_target_picker( string $type, string $current ): string {
	$html = '<form class="smn-choose" data-smn-goto><label><span class="screen-reader-text">Miền / đài</span><select>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $id ) {
		if ( 'mb' === $id || $id === $current ) {
			$html .= '<option value="' . esc_attr( smn_url_stats( $type, $id ) ) . '"' . selected( $current, $id, false ) . '>' . esc_html( smn_t_code( $id ) . ' – ' . smn_t_region( $id, true ) ) . '</option>';
		}
	}
	foreach ( array( 'mn', 'mt' ) as $region ) {
		$html .= '<optgroup label="' . esc_attr( 'Đài ' . smn_t_region( $region ) ) . '">';
		foreach ( smn_region_provinces( $region ) as $slug => $p ) {
			$html .= '<option value="' . esc_attr( smn_url_stats( $type, $slug ) ) . '"' . selected( $current, $slug, false ) . '>' . esc_html( $p['name'] ) . '</option>';
		}
		$html .= '</optgroup>';
	}
	return $html . '</select></label></form>';
}

function smn_stat_type_tabs( string $current, string $target ): string {
	$items = array();
	foreach ( smn_stat_types() as $type => $t ) {
		$items[ $type ] = array( $t['tab'] ?? $t['name'], smn_url_stats( $type, $target ) );
	}
	return smn_tabs( $items, $current, 'Loại thống kê' );
}

function smn_kpis( array $items ): string {
	$html = '<div class="smn-keyfigures">';
	foreach ( $items as [ $label, $value, $sub ] ) {
		$html .= '<div class="smn-keyfigure"><span>' . esc_html( $label ) . '</span><p><b>' . esc_html( (string) $value ) . '</b>' . ( '' !== $sub ? '<small>' . esc_html( $sub ) . '</small>' : '' ) . '</p></div>';
	}
	return $html . '</div>';
}

function smn_rank_table( string $title, array $rows, int $max, string $unit, string $tone = '' ): string {
	$html = '<section class="smn-tile smn-leaders' . ( '' !== $tone ? ' smn-leaders-' . esc_attr( $tone ) : '' ) . '"><h3 class="smn-tile-hh">' . esc_html( $title ) . '</h3><ol>';
	foreach ( $rows as $pair => $c ) {
		$html .= '<li>' . smn_pair( $pair ) . '<i style="--w:' . (int) round( 100 * $c / max( 1, $max ) ) . '%"></i><b>' . (int) $c . '</b><small>' . esc_html( $unit ) . '</small></li>';
	}
	return $html . '</ol></section>';
}

function smn_pair_counts( array $counts ): array {
	$out = array();
	foreach ( $counts as $l => $c ) {
		$out[ sprintf( '%02d', $l ) ] = (int) $c;
	}
	ksort( $out, SORT_STRING );
	return $out;
}

function smn_view_stats( string $type, string $target ): string {
	$copy = smn_copy(
		'stats',
		array(
			'stat'   => $type,
			'target' => $target,
		)
	);
	$base = smn_url_stats( $type, $target );
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => $base,
			'region'    => smn_target_region( $target ),
		)
	);
	$n       = smn_stat_n( 30 );
	$choices = smn_stat_types()[ $type ]['n'] ?? array();
	$nsel    = $choices ? smn_n_select( array_combine( $choices, array_map( static fn( $c ) => add_query_arg( 'ky', $c, $base ), $choices ) ), $n ) : '';
	$main    = smn_breadcrumbs( array( array( 'Thống kê', smn_url_stats() ), array( $copy['h1'], '' ) ) );
	$main   .= smn_page_head( $copy['h1'], $copy['lead'] );
	$main   .= smn_statrow( smn_stat_type_tabs( $type, $target ), smn_stat_target_picker( $type, $target ) . $nsel );

	switch ( $type ) {
		case 'lo-gan':
			$main .= smn_stat_view_gan( $target );
			break;
		case 'tan-suat-loto':
			$main .= smn_stat_view_frequency( $target, $n );
			break;
		case 'giai-dac-biet':
			$main .= smn_stat_view_specials( $target );
			break;
		case 'dau-duoi':
			$main .= smn_stat_view_head_tail( $target, $n );
			break;
		case 'lo-roi':
			$main .= smn_stat_view_repeat( $target, $n );
			break;
		case 'tong':
			$main .= smn_stat_view_sum( $target, $n );
			break;
		case 'chan-le':
			$main .= smn_stat_view_parity( $target, $n );
			break;
	}
	return smn_layout( $main );
}

function smn_view_stats_hub(): string {
	$copy = smn_copy( 'stats_hub' );
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url_stats() ) );
	$main  = smn_breadcrumbs( array( array( 'Thống kê', '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	$regions = array( 'mb', 'mt', 'mn' );

	$gan_rows = array();
	$hot_rows = array();
	foreach ( $regions as $r ) {
		$g              = smn_stat_gan( $r, 100 );
		$gan_rows[ $r ] = array_slice( $g, 0, 8, true );
		$f              = smn_pair_counts( smn_stat_frequency( $r, 30 )['counts'] );
		arsort( $f );
		$hot_rows[ $r ] = array_slice( $f, 0, 8, true );
	}
	$grid = static function ( string $title, array $rows, string $unit, string $type ) use ( $regions ): string {
		$html = '<section class="smn-tile"><h2 class="smn-tile-hh">' . esc_html( $title ) . '</h2><table class="smn-ledger smn-ledger-gridbox"><thead><tr><th scope="col">#</th>';
		foreach ( $regions as $r ) {
			$html .= '<th scope="col"><a href="' . esc_url( smn_url_stats( $type, $r ) ) . '">' . esc_html( smn_t_code( $r ) ) . '</a></th>';
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i < 8; $i++ ) {
			$html .= '<tr><th scope="row">' . ( $i + 1 ) . '</th>';
			foreach ( $regions as $r ) {
				$keys  = array_keys( $rows[ $r ] );
				$k     = $keys[ $i ] ?? null;
				$val   = null === $k ? '' : ( is_array( $rows[ $r ][ $k ] ) ? (int) $rows[ $r ][ $k ]['gap'] : (int) $rows[ $r ][ $k ] );
				$html .= '<td>' . ( null === $k ? '' : smn_pair( $k ) . ' <small>' . $val . ' ' . esc_html( $unit ) . '</small>' ) . '</td>';
			}
			$html .= '</tr>';
		}
		return $html . '</tbody></table></section>';
	};
	$main .= '<div class="smn-gridbox-2">' . $grid( 'Lô gan lâu chưa về', $gan_rows, 'ngày', 'lo-gan' ) . $grid( 'Lô về nhiều 30 kỳ', $hot_rows, 'lần', 'tan-suat-loto' ) . '</div>';

	$main .= '<section class="smn-tile"><h2 class="smn-tile-hh">Giải đặc biệt 10 ngày gần nhất</h2><div class="smn-roll"><table class="smn-ledger smn-ledger-gridbox"><thead><tr><th scope="col">Ngày</th>';
	foreach ( $regions as $r ) {
		$main .= '<th scope="col"><a href="' . esc_url( smn_url_stats( 'giai-dac-biet', $r ) ) . '">' . esc_html( smn_t_code( $r ) ) . '</a></th>';
	}
	$main .= '</tr></thead><tbody>';
	$sps   = array();
	foreach ( $regions as $r ) {
		$sps[ $r ] = smn_stat_specials( $r, SMN_HEAD );
	}
	for ( $i = 0; $i < 10; $i++ ) {
		$d     = smn_date_shift( smn_today(), -$i );
		$cells = '';
		$any   = false;
		foreach ( $regions as $r ) {
			$list   = (array) ( $sps[ $r ][ $d ] ?? array() );
			$any    = $any || $list;
			$cells .= '<td>' . smn_row_specials( $list ) . '</td>';
		}
		if ( $any ) {
			$main .= '<tr><th scope="row">' . esc_html( smn_t_date( $d ) ) . '<small>' . esc_html( smn_t_weekday( smn_date_weekday( $d ) ) ) . '</small></th>' . $cells . '</tr>';
		}
	}
	$main .= '</tbody></table></div></section>';

	$main .= '<section class="smn-tile"><h2 class="smn-tile-hh">Tất cả thống kê</h2><table class="smn-ledger smn-ledger-hub"><tbody>';
	foreach ( smn_stat_types() as $type => $t ) {
		$main .= '<tr><th scope="row">' . esc_html( $t['name'] ) . '<small>' . esc_html( $t['desc'] ) . '</small></th><td>';
		foreach ( $regions as $r ) {
			$main .= '<a class="smn-keyword" href="' . esc_url( smn_url_stats( $type, $r ) ) . '">' . esc_html( smn_t_code( $r ) ) . '</a>';
		}
		$main .= '</td></tr>';
	}
	$main .= '</tbody></table></section>';

	foreach ( array( 'mn', 'mt' ) as $region ) {
		$main .= '<section class="smn-tile"><h2 class="smn-tile-hh">Thống kê từng đài ' . esc_html( smn_t_region( $region ) ) . '</h2><ul class="smn-roster smn-roster-4">';
		foreach ( smn_region_provinces( $region ) as $slug => $p ) {
			$main .= '<li><a href="' . esc_url( smn_url_stats( 'lo-gan', $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small><a href="' . esc_url( smn_url_stats( 'tan-suat-loto', $slug ) ) . '">Tần suất</a> · <a href="' . esc_url( smn_url_stats( 'giai-dac-biet', $slug ) ) . '">ĐB</a> · <a href="' . esc_url( smn_url_stats( 'lo-roi', $slug ) ) . '">Rơi</a></small></li>';
		}
		$main .= '</ul></section>';
	}
	return smn_layout( $main );
}

function smn_stat_view_gan( string $target ): string {
	$gan = smn_stat_gan( $target );
	if ( empty( $gan ) || -1 === reset( $gan )['gap'] ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
	}
	$unit   = isset( smn_regions()[ $target ] ) ? 'ngày' : 'kỳ';
	$draws  = smn_stat_complete_draws( $target );
	$top    = sprintf( '%02d', array_key_first( $gan ) );
	$record = array( '', 0 );
	$over   = 0;
	foreach ( $gan as $l => $row ) {
		if ( $row['max'] > $record[1] ) {
			$record = array( sprintf( '%02d', $l ), (int) $row['max'] );
		}
		$over += (int) ( $row['gap'] >= 10 );
	}
	$html = smn_kpis(
		array(
			array( 'Gan lâu nhất', $top, reset( $gan )['gap'] . ' ' . $unit . ' chưa về' ),
			array( 'Kỷ lục gan', $record[0], $record[1] . ' ' . $unit ),
			array( 'Gan từ 10 ' . $unit, $over, 'trên 100 cặp số' ),
			array( 'Dữ liệu', count( $draws ), 'kỳ từ ' . smn_t_date( (string) ( end( $draws )['d'] ?? '' ) ) ),
		)
	);

	$table = static function ( array $rows ) use ( $unit ): string {
		$out = '';
		foreach ( $rows as $l => $row ) {
			$out .= '<tr><th scope="row">' . smn_pair( $l ) . '</th><td>' . smn_bar( (int) $row['gap'], (int) $row['max'] ) . '</td><td>' . (int) $row['max'] . ' ' . $unit . '</td><td>' . esc_html( smn_t_date( $row['last'], false ) ) . '</td></tr>';
		}
		return smn_table( 'smn-ledger-stat', array( 'Số', 'Gan', 'Cực đại', 'Về gần nhất' ), $out );
	};
	$top30 = array_slice( $gan, 0, 30, true );
	$html .= smn_section( 'Top 30 lô gan' ) . '<div class="smn-gridbox-2">' . $table( array_slice( $top30, 0, 15, true ) ) . $table( array_slice( $top30, 15, 15, true ) ) . '</div>';

	$max   = max( 1, (int) reset( $gan )['gap'] );
	$html .= smn_section( 'Bảng gan 00 – 99' ) . '<div class="smn-warmth smn-warmth-gan">';
	ksort( $gan );
	foreach ( $gan as $l => $row ) {
		$l     = sprintf( '%02d', $l );
		$lvl   = min( 5, (int) floor( 6 * $row['gap'] / ( $max + 1 ) ) );
		$html .= '<span class="smn-warmth-c" data-lv="' . $lvl . '" title="' . esc_attr( $l . ': ' . $row['gap'] . ' ' . $unit . ' chưa về, cực đại ' . $row['max'] ) . '"><b>' . esc_html( $l ) . '</b><i>' . (int) $row['gap'] . '</i></span>';
	}
	return $html . '</div>';
}

function smn_stat_view_frequency( string $target, int $n ): string {
	$f = smn_stat_frequency( $target, $n );
	if ( 0 === $f['draws'] ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
	}
	$counts = smn_pair_counts( $f['counts'] );
	$total  = array_sum( $counts );
	$max    = max( 1, max( $counts ) );
	$min    = min( $counts );
	$hot    = $counts;
	arsort( $hot );
	$cold = $counts;
	asort( $cold );
	$html = smn_kpis(
		array(
			array( 'Số kỳ', $f['draws'], smn_t_date( $f['from'], false ) . ' – ' . smn_t_date( $f['to'], false ) ),
			array( 'Tổng lô tô', $total, 'trung bình ' . round( $total / 100, 1 ) . ' lần/cặp' ),
			array( 'Về nhiều nhất', array_key_first( $hot ), reset( $hot ) . ' lần' ),
			array( 'Về ít nhất', array_key_first( $cold ), reset( $cold ) . ' lần' ),
		)
	);
	$html .= '<div class="smn-warmth">';
	foreach ( $counts as $l => $c ) {
		$lvl   = $max === $min ? 0 : (int) round( 5 * ( $c - $min ) / ( $max - $min ) );
		$html .= '<span class="smn-warmth-c" data-lv="' . $lvl . '" title="' . esc_attr( $l . ': ' . $c . ' lần' ) . '"><b>' . esc_html( (string) $l ) . '</b><i>' . $c . '</i></span>';
	}
	$html .= '</div>';

	$doubles = array();
	for ( $i = 0; $i <= 9; $i++ ) {
		$doubles[ $i . $i ] = $counts[ $i . $i ];
	}
	arsort( $doubles );
	$html .= '<div class="smn-gridbox-3">'
		. smn_rank_table( 'Về nhiều nhất', array_slice( $hot, 0, 10, true ), $max, 'lần', 'hot' )
		. smn_rank_table( 'Về ít nhất', array_slice( $cold, 0, 10, true ), $max, 'lần', 'cold' )
		. smn_rank_table( 'Lô kép', $doubles, $max, 'lần' )
		. '</div>';
	return $html . smn_section( 'Đầu – đuôi ' . $n . ' kỳ' ) . smn_head_tail_table( $target, $n );
}

function smn_head_tail_table( string $target, int $n ): string {
	$counts = smn_pair_counts( smn_stat_frequency( $target, $n )['counts'] );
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
	foreach ( array_slice( smn_stat_specials( $target ), 0, $n, true ) as $cols ) {
		foreach ( $cols as $sp ) {
			$two = substr( (string) $sp, -2 );
			++$sph[ (int) $two[0] ];
			++$spt[ (int) $two[1] ];
		}
	}
	$html = '';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<tr><th scope="row"><span class="smn-partner">' . $i . '</span></th><td>' . smn_bar( $head[ $i ], max( $head ) ) . '</td><td>' . smn_bar( $tail[ $i ], max( $tail ), ' smn-plank-alt' ) . '</td><td>' . smn_bar( $sum[ $i ], max( $sum ), ' smn-plank-alt' ) . '</td><td class="smn-can-num">' . $sph[ $i ] . '</td><td class="smn-can-num">' . $spt[ $i ] . '</td></tr>';
	}
	return smn_table( 'smn-ledger-ht', array( 'Số', 'Đầu', 'Đuôi', 'Tổng', 'Đầu ĐB', 'Đuôi ĐB' ), $html );
}

function smn_stat_view_head_tail( string $target, int $n ): string {
	$ht = smn_stat_head_tail( $target, $n );
	if ( 0 === $ht['draws'] ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
	}
	$pick = static function ( array $a, bool $most ): array {
		$v = $most ? max( $a ) : min( $a );
		return array( (string) array_search( $v, $a, true ), $v );
	};
	[ $hm, $hmv ] = $pick( $ht['head'], true );
	[ $hl, $hlv ] = $pick( $ht['head'], false );
	[ $tm, $tmv ] = $pick( $ht['tail'], true );
	[ $tl, $tlv ] = $pick( $ht['tail'], false );
	return smn_kpis(
		array(
			array( 'Đầu về nhiều', $hm, $hmv . ' lần' ),
			array( 'Đầu về ít', $hl, $hlv . ' lần' ),
			array( 'Đuôi về nhiều', $tm, $tmv . ' lần' ),
			array( 'Đuôi về ít', $tl, $tlv . ' lần' ),
		)
	) . smn_head_tail_table( $target, $n );
}

function smn_specials_kpis( array $rows, string $label ): string {
	$heads = array_fill( 0, 10, 0 );
	$tails = array_fill( 0, 10, 0 );
	$even  = 0;
	foreach ( $rows as [ , , $sp ] ) {
		$two = substr( $sp, -2 );
		++$heads[ (int) $two[0] ];
		++$tails[ (int) $two[1] ];
		$even += (int) ( 0 === (int) $two[1] % 2 );
	}
	return smn_kpis(
		array(
			array( 'Số giải', count( $rows ), $label ),
			array( 'Đuôi chẵn / lẻ', $even . ' / ' . ( count( $rows ) - $even ), 'theo chữ số cuối' ),
			array( 'Đầu về nhiều', (string) array_search( max( $heads ), $heads, true ), max( $heads ) . ' lần' ),
			array( 'Đuôi về nhiều', (string) array_search( max( $tails ), $tails, true ), max( $tails ) . ' lần' ),
		)
	);
}

function smn_specials_table( array $rows, bool $multi ): string {
	$body = '';
	foreach ( $rows as [ $date, $slug, $sp ] ) {
		$two   = substr( $sp, -2 );
		$body .= '<tr>' . smn_stat_date_cell( $date ) . ( $multi ? '<td>' . esc_html( smn_t_province( $slug ) ) . '</td>' : '' ) . '<td class="smn-can-db">' . esc_html( $sp ) . '</td><td class="smn-can-num">' . esc_html( $two[0] ) . '</td><td class="smn-can-num">' . esc_html( $two[1] ) . '</td><td class="smn-can-num">' . ( ( (int) $two[0] + (int) $two[1] ) % 10 ) . '</td><td>' . ( 0 === (int) $two[1] % 2 ? 'Chẵn' : 'Lẻ' ) . '</td><td>' . ( (int) $two >= 50 ? 'Tài' : 'Xỉu' ) . '</td></tr>';
	}
	return smn_table( 'smn-ledger-rows smn-ledger-hist', array_merge( array( 'Ngày' ), $multi ? array( 'Đài' ) : array(), array( 'Giải đặc biệt', 'Đầu', 'Đuôi', 'Tổng', 'Chẵn/lẻ', 'Tài/xỉu' ) ), $body );
}

function smn_stat_view_specials( string $target ): string {
	$specials = smn_stat_specials( $target );
	if ( empty( $specials ) ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
	}
	$base = smn_url_stats( 'giai-dac-biet', $target );
	if ( isset( $_GET['thang'] ) ) {
		$m = sanitize_text_field( wp_unslash( $_GET['thang'] ) );
		wp_safe_redirect( $base . ( preg_match( '/^\d{4}-\d{2}$/', $m ) ? '#thang-' . $m : '' ), 301, 'Xoso' );
		exit;
	}
	$is_region = isset( smn_regions()[ $target ] );
	$link      = static fn( string $date ): string => $is_region ? smn_url_region_date( $target, $date ) : smn_url_province( $target, $date );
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
		$html = '<div class="smn-panels" data-smn-panels data-default="ky-15">' . smn_tabs( $tabs, 'ky-15', 'Số kỳ' );
		foreach ( $sizes as $n ) {
			$set   = array_slice( $rows, 0, $n );
			$grid  = '<ol class="smn-firstgrid">';
			foreach ( $set as $i => [ $date, , $sp ] ) {
				$grid .= '<li' . ( 0 === $i ? ' class="smn-can-new"' : '' ) . '><a href="' . esc_url( $link( $date ) ) . '"><small>' . esc_html( smn_t_weekday( smn_date_weekday( $date ), true ) . ' ' . smn_t_date( $date, false ) ) . '</small><b>' . smn_sp_mark( $sp, 'em' ) . '</b></a></li>';
			}
			$grid .= '</ol>';
			$from  = (string) end( $set )[0];
			$html .= '<div class="smn-section" data-smn-panel="ky-' . $n . '"' . ( 15 === $n ? '' : ' hidden' ) . '>'
				. smn_specials_kpis( $set, $n . ' kỳ từ ' . smn_t_date( $from, false ) )
				. smn_section( 'Bảng đặc biệt ' . $n . ' kỳ' ) . $grid
				. smn_section( 'Chi tiết ' . $n . ' kỳ' ) . smn_specials_table( $set, false ) . '</div>';
		}
		return $html . '</div>';
	}

	$months = smn_specials_by_month( $target );
	$keys   = array_keys( $months );
	$picker = '<label class="smn-monthpick"><span>Chọn tháng</span><select data-smn-month aria-label="Chọn tháng">';
	$year   = '';
	foreach ( $keys as $month ) {
		$y = substr( $month, 0, 4 );
		if ( $y !== $year ) {
			$picker .= ( '' !== $year ? '</optgroup>' : '' ) . '<optgroup label="Năm ' . esc_attr( $y ) . '">';
			$year    = $y;
		}
		$picker .= '<option value="thang-' . esc_attr( $month ) . '">' . esc_html( smn_specials_month_label( $month ) ) . ' (' . count( $months[ $month ] ) . ' giải)</option>';
	}
	$picker .= '</optgroup></select></label><p class="smn-memo">Dữ liệu ' . count( $keys ) . ' tháng, từ ' . esc_html( smn_specials_month_label( (string) end( $keys ) ) ) . ' đến nay.</p>';
	$html    = '<div class="smn-panels" data-smn-panels data-default="thang-' . esc_attr( (string) $keys[0] ) . '">' . $picker;
	foreach ( $keys as $i => $month ) {
		if ( $i < SMN_SPECIALS_INLINE ) {
			$html .= '<div class="smn-section" data-smn-panel="thang-' . esc_attr( $month ) . '"' . ( 0 === $i ? '' : ' hidden' ) . '>' . smn_specials_month_panel( $target, $month, $months ) . '</div>';
		} else {
			$src   = add_query_arg( array( 'target' => $target, 'month' => $month ), rest_url( 'xsmn/v1/specials' ) );
			$html .= '<div class="smn-section" data-smn-panel="thang-' . esc_attr( $month ) . '" data-smn-src="' . esc_url( $src ) . '" hidden><div class="smn-unfilled"><p>Đang tải ' . esc_html( smn_lcfirst( smn_specials_month_label( $month ) ) ) . '…</p></div></div>';
		}
	}
	return $html . '</div>';
}

const SMN_SPECIALS_INLINE = 3;

function smn_specials_month_label( string $ym ): string {
	return 'Tháng ' . substr( $ym, 5 ) . '/' . substr( $ym, 0, 4 );
}

function smn_specials_by_month( string $target ): array {
	$out = array();
	foreach ( smn_stat_specials( $target ) as $date => $cols ) {
		foreach ( $cols as $slug => $sp ) {
			$out[ substr( (string) $date, 0, 7 ) ][] = array( (string) $date, (string) $slug, (string) $sp );
		}
	}
	krsort( $out );
	return $out;
}

function smn_specials_month_panel( string $target, string $month, array $months ): string {
	$keys  = array_keys( $months );
	$i     = (int) array_search( $month, $keys, true );
	$rows  = $months[ $month ] ?? array();
	$multi = 'mb' !== $target;
	$link  = static fn( string $date ): string => smn_url_region_date( $target, $date );
	$prev  = $keys[ $i + 1 ] ?? '';
	$next  = $keys[ $i - 1 ] ?? '';
	$label = smn_specials_month_label( $month );
	$nav   = '<nav class="smn-dayshift smn-dayshift-leaf" aria-label="Chọn tháng">'
		. ( '' !== $prev ? '<a rel="prev" href="#thang-' . esc_attr( $prev ) . '">‹ ' . esc_html( smn_specials_month_label( $prev ) ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( $label ) . '</strong>'
		. ( '' !== $next ? '<a rel="next" href="#thang-' . esc_attr( $next ) . '">' . esc_html( smn_specials_month_label( $next ) ) . ' ›</a>' : '<span></span>' ) . '</nav>';

	$specials = array();
	foreach ( $rows as [ $date, $slug, $sp ] ) {
		$specials[ $date ][ $slug ] = $sp;
	}
	$first = smn_date_obj( $month . '-01' );
	$cal   = '<div class="smn-monthly"><div class="smn-monthly-w">';
	foreach ( array_keys( smn_weekdays() ) as $wd ) {
		$cal .= '<span>' . esc_html( smn_t_weekday( $wd, true ) ) . '</span>';
	}
	$cal .= '</div><div class="smn-monthly-d">' . str_repeat( '<span class="smn-monthly-dismiss"></span>', (int) $first->format( 'N' ) - 1 );
	for ( $d = 1, $days = (int) $first->format( 't' ); $d <= $days; $d++ ) {
		$date = $month . '-' . sprintf( '%02d', $d );
		$cell = '<span class="smn-monthly-numeral">' . $d . '</span>';
		foreach ( (array) ( $specials[ $date ] ?? array() ) as $slug => $sp ) {
			$cell .= '<a class="smn-monthly-specialset" href="' . esc_url( $link( $date ) ) . '" title="' . esc_attr( ( $multi ? smn_t_province( (string) $slug ) . ': ' : '' ) . $sp ) . '">' . smn_sp_mark( (string) $sp ) . '</a>';
		}
		$cal .= '<div class="smn-monthly-c' . ( empty( $specials[ $date ] ) ? ' smn-can-empty' : '' ) . '">' . $cell . '</div>';
	}
	$cal .= '</div></div>';

	return $nav . smn_specials_kpis( $rows, $label ) . $cal
		. smn_specials_month_text( $target, $month, $rows, $months[ $prev ] ?? array() )
		. smn_section( 'Chi tiết ' . smn_lcfirst( $label ) ) . smn_specials_table( $rows, $multi );
}

function smn_specials_month_text( string $target, string $month, array $rows, array $prev_rows ): string {
	if ( empty( $rows ) ) {
		return '';
	}
	$region = smn_regions()[ $target ] ?? array( 'name' => '', 'short' => '' );
	$label  = smn_lcfirst( smn_specials_month_label( $month ) );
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
	$where       = static fn( array $r ): string => smn_t_date( $r[0], false ) . ( 'mb' !== $target ? ' (' . smn_t_province( $r[1] ) . ')' : '' );

	$p1 = sprintf(
		'Trong %s, %s có %d giải đặc biệt%s. Giải lớn nhất là %s ngày %s, nhỏ nhất là %s ngày %s.',
		esc_html( $label ),
		esc_html( $region['short'] . ' – xổ số ' . smn_lcfirst( $region['name'] ) ),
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
	return '<section class="smn-tile smn-textblock smn-stat-writing"><h2>Nhận xét giải đặc biệt ' . esc_html( $label ) . '</h2><p>' . $p1 . '</p><p>' . $p2 . '</p><p>' . $p3 . ( $p4 ? ' ' . $p4 : '' ) . '</p><p class="smn-memo">Thống kê chỉ mang tính tham khảo, tổng hợp từ kết quả đã quay.</p></section>';
}

function smn_pair_chips( array $pairs, string $hot = '', int $rows = 0 ): string {
	if ( empty( $pairs ) ) {
		return '<span class="smn-muted">–</span>';
	}
	$out = '';
	foreach ( $pairs as $l ) {
		$l    = sprintf( '%02d', $l );
		$out .= '<span class="smn-numpill' . ( $l === $hot ? ' smn-can-db' : '' ) . '">' . esc_html( $l ) . '</span>';
	}
	return $rows > 1
		? '<span class="smn-numchips smn-numchips-rows" style="--c:' . (int) ceil( count( $pairs ) / $rows ) . '">' . $out . '</span>'
		: '<span class="smn-numchips">' . $out . '</span>';
}

function smn_row_specials( array $sps ): string {
	$out = array();
	foreach ( $sps as $sp ) {
		$out[] = '<span class="smn-maxnum">' . smn_sp_mark( $sp ) . '</span>';
	}
	return implode( ' ', $out );
}

function smn_stat_date_cell( string $date ): string {
	return '<th scope="row">' . esc_html( smn_t_date( $date, false ) ) . '<small>' . esc_html( smn_t_weekday( smn_date_weekday( $date ), true ) ) . '</small></th>';
}

function smn_stat_view_repeat( string $target, int $n ): string {
	$rows = smn_stat_rows( $target, $n );
	if ( count( $rows ) < 2 ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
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
		$table .= '<tr>' . smn_stat_date_cell( $rows[ $i ]['d'] ) . '<td class="smn-can-num">' . count( $roi ) . '</td><td>' . smn_pair_chips( $roi, (string) ( $hit[0] ?? '' ) ) . '</td><td>' . smn_row_specials( array_values( $rows[ $i ]['sp'] ) ) . '</td></tr>';
	}
	arsort( $counts );
	$latest = array_values( array_unique( $rows[0]['loto'] ) );
	sort( $latest, SORT_STRING );

	$html  = smn_kpis(
		array(
			array( 'Kỳ mới nhất', $first . ' cặp', 'rơi từ kỳ ' . smn_t_date( $rows[1]['d'], false ) ),
			array( 'Trung bình', round( $total / max( 1, $kys ), 1 ), 'cặp rơi mỗi kỳ' ),
			array( 'Rơi nhiều nhất', $counts ? sprintf( '%02d', array_key_first( $counts ) ) : '–', $counts ? reset( $counts ) . ' lần / ' . $kys . ' kỳ' : '' ),
			array( 'ĐB trùng lô kỳ trước', $sp_hit . ' kỳ', 'đuôi ĐB rơi từ lô' ),
		)
	);
	$top   = array_slice( $counts, 0, 10, true );
	$html .= '<div class="smn-gridbox-2">' . smn_rank_table( 'Rơi nhiều nhất ' . $kys . ' kỳ', $top, max( 1, (int) reset( $top ) ), 'lần', 'hot' )
		. '<section class="smn-tile"><h3 class="smn-tile-hh">Lô tô kỳ ' . esc_html( smn_t_date( $rows[0]['d'], false ) ) . ' – có thể rơi kỳ tới</h3><div class="smn-tile-b">' . smn_pair_chips( $latest ) . '</div></section></div>';
	return $html . smn_section( 'Lô rơi từng kỳ' ) . smn_table( 'smn-ledger-rows', array( 'Ngày', 'Số cặp', 'Lô rơi từ kỳ trước', 'Đặc biệt' ), $table );
}

function smn_stat_view_sum( string $target, int $n ): string {
	$rows = array_slice( smn_stat_rows( $target, $n ), 0, $n );
	if ( empty( $rows ) ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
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
		$table .= '<tr>' . smn_stat_date_cell( $row['d'] ) . '<td>' . smn_row_specials( array_values( $row['sp'] ) ) . '</td><td class="smn-can-num smn-can-db">' . esc_html( implode( ', ', array_unique( $ts ) ) ) . '</td>';
		foreach ( $day as $c ) {
			$table .= '<td class="smn-can-num' . ( $c === $dmax ? ' smn-can-max' : '' ) . '">' . $c . '</td>';
		}
		$table .= '</tr>';
	}
	$lmax = max( $lo );
	$lmin = min( $lo );
	$html = smn_kpis(
		array(
			array( 'Tổng lô về nhiều', (string) array_search( $lmax, $lo, true ), $lmax . ' lần / ' . count( $rows ) . ' kỳ' ),
			array( 'Tổng lô về ít', (string) array_search( $lmin, $lo, true ), $lmin . ' lần' ),
			array( 'Tổng ĐB về nhiều', (string) array_search( max( $sp ), $sp, true ), max( $sp ) . ' lần' ),
			array( 'Tổng ĐB mới nhất', (string) $sum( substr( (string) ( array_values( $rows[0]['sp'] )[0] ?? '00' ), -2 ) ), smn_t_date( $rows[0]['d'], false ) ),
		)
	);
	$body  = '';
	$head  = array( 'Ngày', 'Đặc biệt', 'Tổng ĐB' );
	for ( $t = 0; $t <= 9; $t++ ) {
		$pairs = array();
		for ( $a = 0; $a <= 9; $a++ ) {
			$pairs[] = sprintf( '%d%d', $a, ( $t - $a + 10 ) % 10 );
		}
		$body  .= '<tr><th scope="row"><span class="smn-partner">' . $t . '</span></th><td>' . smn_pair_chips( $pairs ) . '</td><td>' . smn_bar( $lo[ $t ], $lmax ) . '</td><td class="smn-can-num">' . $sp[ $t ] . '</td><td class="smn-can-num">' . ( -1 === $gap[ $t ] ? '&gt;' . count( $rows ) : $gap[ $t ] ) . '</td></tr>';
		$head[] = 'T' . $t;
	}
	return $html . smn_table( 'smn-ledger-sum', array( 'Tổng', 'Các cặp số', 'Lô tô', 'ĐB về', 'ĐB gan' ), $body )
		. smn_section( 'Tổng lô tô từng kỳ' ) . smn_table( 'smn-ledger-rows smn-ledger-dense', $head, $table );
}

function smn_stat_view_parity( string $target, int $n ): string {
	$rows = array_slice( smn_stat_rows( $target, $n ), 0, $n );
	if ( empty( $rows ) ) {
		return smn_empty( 'Chưa đủ dữ liệu.' );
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
			$tags[] = '<span class="smn-parity smn-parity-' . $p . '">' . esc_html( $groups[ $p ][0] ) . '</span><span class="smn-parity smn-parity-' . $b . '">' . esc_html( $groups[ $b ][0] ) . '</span>';
		}
		$table .= '<tr>' . smn_stat_date_cell( $row['d'] ) . '<td>' . smn_row_specials( array_values( $row['sp'] ) ) . '</td><td class="smn-oddmarks">' . implode( '<br>', $tags ) . '</td>';
		foreach ( $day as $c ) {
			$table .= '<td class="smn-can-num">' . $c . '</td>';
		}
		$table .= '</tr>';
	}
	$pct  = static fn( int $v, int $t ): string => $t ? round( 100 * $v / $t ) . '%' : '–';
	$even = $lo['cc'] + $lo['lc'];
	$html = smn_kpis(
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
		$body .= '<tr><th scope="row" class="smn-tl"><span class="smn-parity smn-parity-' . $k . '">' . esc_html( $label ) . '</span><small>' . esc_html( $desc ) . '</small></th><td>' . smn_bar( $lo[ $k ], $max, in_array( $k, array( 'to', 'nh' ), true ) ? ' smn-plank-alt' : '' ) . '</td><td class="smn-can-num">' . esc_html( $pct( $lo[ $k ], $all ) ) . '</td><td class="smn-can-num">' . $sp[ $k ] . '</td></tr>';
	}
	return $html . smn_table( 'smn-ledger-sum', array( 'Nhóm', 'Lô tô', 'Tỷ lệ', 'ĐB về' ), $body )
		. smn_section( 'Chẵn lẻ, tài xỉu từng kỳ' ) . smn_table( 'smn-ledger-rows smn-ledger-dense', array( 'Ngày', 'Đặc biệt', 'Loại ĐB', 'CC', 'CL', 'LC', 'LL', 'Tài', 'Xỉu' ), $table );
}
