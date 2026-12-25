<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_num( string $n, string $region, string $prize, string $key = '' ): string {
	$k = '' !== $key ? ' data-k="' . esc_attr( $key ) . '"' : '';
	if ( '' === $n ) {
		return '<span class="smn-numeral smn-numeral-queue"' . $k . ' style="--d:' . (int) smn_prize_digits( $region, $prize ) . '"><i class="smn-spin" aria-hidden="true"></i><span class="screen-reader-text">Đang chờ kết quả</span></span>';
	}
	return '<span class="smn-numeral"' . $k . ' data-n="' . esc_attr( $n ) . '" data-l="' . esc_attr( substr( $n, -2 ) ) . '">' . esc_html( $n ) . '</span>';
}

function smn_res_label( string $prize ): string {
	return 'db' === $prize ? 'Đặc biệt' : smn_prize_label( $prize, false );
}

function smn_chip( string $region, string $text = '' ): string {
	$text = '' !== $text ? $text : smn_t_code( $region );
	return '<span class="smn-sticker smn-sticker-' . esc_attr( $region ) . '">' . esc_html( $text ) . '</span>';
}

function smn_state_badge( array $draw ): string {
	if ( smn_draw_complete( $draw ) ) {
		return '';
	}
	if ( smn_today() === $draw['d'] && 'before' === smn_region_phase( $draw['region'] ) ) {
		return '<span class="smn-progress smn-progress-queue">Chờ quay ' . esc_html( smn_regions()[ $draw['region'] ]['start'] ) . '</span>';
	}
	return '<span class="smn-progress smn-progress-nowon"><i></i>Đang quay</span>';
}

function smn_digit_switch( bool $loto = false ): string {
	return '<div class="smn-toggler' . ( $loto ? ' smn-toggler-endings' : '' ) . '" role="group" aria-label="Hiển thị số">'
		. '<button type="button" data-digits="0" aria-pressed="true">Đủ</button>'
		. '<button type="button" data-digits="2" aria-pressed="false">2 số</button>'
		. '<button type="button" data-digits="3" aria-pressed="false">3 số</button>'
		. '</div>';
}

function smn_board( array $draw, array $options = array() ): string {
	$o = $options + array(
		'heading' => 'h2',
		'link'    => true,
		'loto'    => true,
		'nav'     => false,
		'single'  => '',
		'id'      => '',
		'latest'  => false,
		'title'   => '',
		'badge'   => true,
	);
	$region   = $draw['region'];
	$cols     = $draw['ps'];
	$complete = smn_draw_complete( $draw );
	if ( ! $complete && 'mb' !== $region ) {
		$full = array();
		foreach ( smn_schedule( $region, smn_date_weekday( (string) $draw['d'] ) ) as $slug ) {
			$full[ $slug ] = (array) ( $cols[ $slug ] ?? array() );
		}
		$cols = $full + $cols;
	}
	if ( '' !== $o['single'] && 'mb' !== $region ) {
		$cols = array( $o['single'] => (array) ( $cols[ $o['single'] ] ?? array() ) );
	} elseif ( '' !== $o['single'] && isset( $cols[ $o['single'] ] ) ) {
		$cols = array( $o['single'] => $cols[ $o['single'] ] );
	}
	$single   = 1 === count( $cols ) && 'mb' !== $region ? (string) array_key_first( $cols ) : '';
	$any      = false;
	foreach ( $cols as $c ) {
		$any = $any || (bool) smn_column_numbers( (array) $c );
	}
	$has_loto = $o['loto'] && $any;
	$h        = in_array( $o['heading'], array( 'h2', 'h3' ), true ) ? $o['heading'] : 'h2';
	$code     = '' !== $single ? ( smn_province( $single )['code'] ?? smn_t_code( $region ) ) : smn_t_code( $region );
	$title    = '' !== $o['title'] ? $o['title'] : $code . ' ' . smn_t_weekday( $draw['w'] ) . ' ngày ' . smn_t_date( $draw['d'] );
	$tabbed   = $has_loto && '' === $single && 'mb' !== $region;
	$href     = '' !== $single ? smn_url_province( $single, $draw['d'] ) : smn_url_region_date( $region, $draw['d'] );
	$classes  = 'smn-board smn-board-' . $region . ( $has_loto ? ' smn-board-loto' : '' ) . ( '' !== $single ? ' smn-board-single' : '' ) . ( $tabbed ? ' smn-board-tabs' : '' );

	$html  = '<section' . ( '' !== $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . ' class="' . esc_attr( $classes ) . '"' . ( $o['latest'] ? ' data-latest="1"' : '' ) . ' data-region="' . esc_attr( $region ) . '" data-date="' . esc_attr( $draw['d'] ) . '" data-complete="' . ( $complete ? '1' : '0' ) . '" data-loto="' . ( $o['loto'] ? '1' : '0' ) . '"' . ( '' !== $o['single'] ? ' data-single="' . esc_attr( $o['single'] ) . '"' : '' ) . '>';
	$html .= '<header class="smn-board-head"><' . $h . ' class="smn-board-title">' . smn_chip( $region ) . ( $o['link'] ? '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . ( $o['badge'] ? smn_state_badge( $draw ) : '' ) . '</' . $h . '>' . smn_digit_switch() . '</header>';

	$table = 'mb' === $region ? smn_result_mb( (array) reset( $cols ) ) : smn_result_multi( $region, $cols, $draw['d'] );
	if ( '' !== $single && $has_loto ) {
		$html .= '<div class="smn-board-split">' . $table . smn_loto_grids( (array) reset( $cols ), smn_t_province( $single ), false ) . '</div>';
	} elseif ( $has_loto ) {
		$html .= $table . ( 'mb' === $region ? smn_loto_grids( (array) reset( $cols ), smn_t_province( (string) array_key_first( $cols ) ), true ) : smn_loto_block( $region, $cols ) );
	} else {
		$html .= $table;
	}
	if ( $o['nav'] ) {
		$html .= smn_board_nav( $region, $draw['d'], $single );
	}
	$zoom = '<button type="button" class="smn-bigger" data-smn-zoom aria-label="Xem toàn màn hình" title="Xem toàn màn hình"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	return $html . $zoom . '</section>';
}

function smn_prize_th( string $prize ): string {
	return '<tr class="smn-class-' . esc_attr( $prize ) . '"><th scope="row">' . esc_html( smn_res_label( $prize ) ) . '</th>';
}

function smn_prize_nums( array $prizes, string $region, string $prize, int $count, string $col ): string {
	$html = '';
	foreach ( array_pad( array_values( (array) ( $prizes[ $prize ] ?? array() ) ), $count, '' ) as $i => $n ) {
		$html .= smn_num( (string) $n, $region, $prize, $col . '|' . $prize . '|' . $i );
	}
	return $html;
}

function smn_result_mb( array $prizes ): string {
	$grid = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$html = '<table class="smn-matrix smn-matrix-mb"><caption class="screen-reader-text">Bảng kết quả</caption><colgroup><col class="smn-pillar-p"><col></colgroup><tbody>';
	foreach ( smn_prize_layout( 'mb' ) as $prize => $count ) {
		$html .= smn_prize_th( $prize ) . '<td><div class="smn-gridbox" style="--c:' . (int) $grid[ $prize ] . '">' . smn_prize_nums( $prizes, 'mb', $prize, $count, 'mb' ) . '</div></td></tr>';
	}
	return $html . '</tbody></table>';
}

function smn_result_multi( string $region, array $cols, string $date ): string {
	$html  = '<div class="smn-roll"><table class="smn-matrix smn-matrix-multi smn-columns-' . count( $cols ) . '"><caption class="screen-reader-text">Bảng kết quả</caption>';
	$html .= '<colgroup><col class="smn-pillar-p">' . str_repeat( '<col>', count( $cols ) ) . '</colgroup><thead><tr><th scope="col"><span class="screen-reader-text">Giải</span></th>';
	foreach ( array_keys( $cols ) as $slug ) {
		$slug  = (string) $slug;
		$p     = smn_province( $slug );
		$html .= '<th scope="col"><a href="' . esc_url( smn_url_province( $slug, $date ) ) . '" title="' . esc_attr( 'Xổ số ' . smn_t_province( $slug ) ) . '">' . esc_html( smn_t_province( $slug, true ) ) . '</a>' . ( $p ? '<small>' . esc_html( $p['code'] ) . '</small>' : '' ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( smn_prize_layout( $region ) as $prize => $count ) {
		$html .= smn_prize_th( $prize );
		foreach ( $cols as $slug => $prizes ) {
			$html .= '<td><div class="smn-stack">' . smn_prize_nums( (array) $prizes, $region, $prize, $count, (string) $slug ) . '</div></td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function smn_loto_list( array $prizes ): array {
	$lotos = smn_column_loto( $prizes );
	sort( $lotos, SORT_STRING );
	return array( $lotos, substr( smn_column_special( $prizes ), -2 ) );
}

function smn_loto_cell( array $items, string $special, bool &$marked ): string {
	if ( empty( $items ) ) {
		return '<span class="smn-pairlet smn-pairlet-vacant">–</span>';
	}
	$out = array();
	foreach ( $items as $l ) {
		$is     = ! $marked && $l === $special;
		$marked = $marked || $is;
		$out[]  = '<span class="smn-pairlet' . ( $is ? ' smn-pairlet-db' : '' ) . '" data-l="' . esc_attr( $l ) . '">' . esc_html( $l ) . '</span>';
	}
	return implode( '<span class="smn-pairlet-sep">, </span>', $out );
}

function smn_loto_groups( array $lotos, int $pos ): array {
	$groups = array_fill( 0, 10, array() );
	foreach ( $lotos as $l ) {
		$groups[ (int) $l[ $pos ] ][] = $l;
	}
	return $groups;
}

function smn_loto_block( string $region, array $cols ): string {
	$data = array();
	foreach ( $cols as $slug => $prizes ) {
		$data[ (string) $slug ] = smn_loto_list( (array) $prizes );
	}
	$multi = count( $data ) > 1;
	$where = smn_t_region( $region );
	$html  = '<div class="smn-endings"><div class="smn-endings-plank"><div class="smn-coupnav" role="tablist" aria-label="Bảng lô tô">';
	foreach ( array( 'dau' => 'Đầu', 'duoi' => 'Đuôi' ) as $k => $label ) {
		$html .= '<button type="button" role="tab" data-smn-lt="' . $k . '" aria-selected="' . ( 'dau' === $k ? 'true' : 'false' ) . '">' . $label . ' lô tô ' . esc_html( $where ) . '</button>';
	}
	$html .= '</div>' . smn_digit_switch( true ) . '</div>';

	foreach ( array( 'dau' => 0, 'duoi' => 1 ) as $k => $pos ) {
		$html .= '<div class="smn-roll" data-lt="' . $k . '" role="tabpanel"' . ( 1 === $pos ? ' hidden' : '' ) . '><table class="smn-tailtab' . ( $multi ? ' smn-tailtab-multi' : '' ) . '"><colgroup><col class="smn-pillar-p">' . str_repeat( '<col>', count( $data ) ) . '</colgroup><thead><tr><th scope="col">' . ( $pos ? 'Đuôi' : 'Đầu' ) . '</th>';
		$groups = array();
		$marks  = array();
		foreach ( $data as $slug => [ $lotos ] ) {
			$html           .= '<th scope="col">' . esc_html( $multi ? smn_t_province( $slug, true ) : 'Lô tô' ) . '</th>';
			$groups[ $slug ] = smn_loto_groups( $lotos, $pos );
			$marks[ $slug ]  = false;
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i <= 9; $i++ ) {
			$html .= '<tr><th scope="row">' . $i . '</th>';
			foreach ( $data as $slug => [ , $sp ] ) {
				$html .= '<td>' . smn_loto_cell( $groups[ $slug ][ $i ], $sp, $marks[ $slug ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	return $html . '</div>';
}

function smn_loto_rows( array $groups, string $sp, string $label ): string {
	$marked = false;
	$html   = '<div class="smn-headtail-hh">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<div class="smn-headtail-class"><b>' . $i . '</b><span>' . smn_loto_cell( $groups[ $i ], $sp, $marked ) . '</span></div>';
	}
	return $html;
}

function smn_loto_grids( array $prizes, string $name, bool $open ): string {
	[ $lotos, $sp ] = smn_loto_list( $prizes );
	$html = '';
	foreach ( array( 'Đầu', 'Đuôi' ) as $pos => $label ) {
		$rows  = smn_loto_rows( smn_loto_groups( $lotos, $pos ), $sp, $label . ' lô tô ' . $name );
		$html .= $open ? '<div class="smn-headtail-c">' . $rows . '</div>' : $rows;
	}
	return $open
		? '<div class="smn-endings smn-endings-expanded"><div class="smn-headtail smn-headtail-2">' . $html . '</div></div>'
		: '<div class="smn-endings smn-endings-wing"><div class="smn-headtail smn-headtail-stack">' . $html . '</div></div>';
}

function smn_board_nav( string $region, string $date, string $single = '' ): string {
	if ( '' === $single ) {
		return smn_daynav( $date, smn_date_neighbours( $date ), static fn( string $d ): string => smn_url_region_date( $region, $d ) );
	}
	$prev = '';
	$next = '';
	foreach ( array_column( array_filter( smn_province_draws( $single ), 'smn_draw_complete' ), 'd' ) as $d ) {
		if ( $d > $date ) {
			$next = $d;
		} elseif ( $d < $date ) {
			$prev = $d;
			break;
		}
	}
	return smn_daynav( $date, array( $prev, $next ), static fn( string $d ): string => smn_url_province( $single, $d ) );
}

function smn_date_neighbours( string $date ): array {
	$prev = smn_date_shift( $date, -1 );
	$next = smn_date_shift( $date, 1 );
	return array( $prev >= smn_min_date() ? $prev : '', $next <= smn_today() ? $next : '' );
}

function smn_daynav( string $date, array $around, callable $url, string $class = '' ): string {
	[ $prev, $next ] = $around;
	return '<nav class="smn-dayshift' . $class . '" aria-label="Chọn ngày">'
		. ( '' !== $prev ? '<a rel="prev" href="' . esc_url( $url( $prev ) ) . '">‹ ' . esc_html( smn_t_date( $prev ) ) . '</a>' : '<span></span>' )
		. smn_date_picker( $date, $url( '2000-01-01' ) )
		. ( '' !== $next ? '<a rel="next" href="' . esc_url( $url( $next ) ) . '">' . esc_html( smn_t_date( $next ) ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
}

function smn_date_picker( string $date, string $pattern ): string {
	return '<label class="smn-daypick"><span class="screen-reader-text">Chọn ngày</span><input type="date" value="' . esc_attr( $date ) . '" min="' . esc_attr( smn_min_date() ) . '" max="' . esc_attr( smn_date_shift( smn_today(), 30 ) ) . '" data-smn-date-nav="' . esc_attr( $pattern ) . '"></label>';
}

function smn_calendar( string $ym = '' ): string {
	$today = smn_today();
	$ym    = preg_match( '/^\d{4}-\d{2}$/', $ym ) ? $ym : substr( $today, 0, 7 );
	$slugs = array();
	$tabs  = '<button type="button" data-r="" aria-pressed="true">3 miền</button>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$slugs[ $r ] = smn_regions()[ $r ]['slug'];
		$tabs       .= '<button type="button" data-r="' . esc_attr( $r ) . '" aria-pressed="false">' . esc_html( smn_t_code( $r ) ) . '</button>';
	}
	$html  = '<div class="smn-monthly" data-smn-cal data-ym="' . esc_attr( $ym ) . '" data-min="' . esc_attr( smn_min_date() ) . '" data-home="' . esc_url( home_url( '/' ) ) . '" data-slugs="' . esc_attr( (string) wp_json_encode( $slugs ) ) . '">';
	$html .= '<div class="smn-monthly-segments" role="group" aria-label="Chọn miền">' . $tabs . '</div>';
	$html .= '<div class="smn-monthly-plank"><button type="button" class="smn-monthly-compass" data-step="-1" aria-label="Tháng trước">‹</button><b data-smn-cal-title>' . esc_html( 'Tháng ' . substr( $ym, 5, 2 ) . '/' . substr( $ym, 0, 4 ) ) . '</b><button type="button" class="smn-monthly-compass" data-step="1" aria-label="Tháng sau"' . ( substr( $today, 0, 7 ) <= $ym ? ' disabled' : '' ) . '>›</button></div>';
	$html .= '<table class="smn-monthly-g"><thead><tr>';
	foreach ( smn_weekdays() as $w ) {
		$html .= '<th scope="col">' . esc_html( $w['short'] ) . '</th>';
	}
	$html .= '</tr></thead><tbody data-smn-cal-body>';

	$first = strtotime( $ym . '-01 12:00:00 UTC' );
	$days  = (int) gmdate( 't', $first );
	$lead  = (int) gmdate( 'N', $first ) - 1;
	$cells = array_fill( 0, $lead, '<td></td>' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$d = $ym . '-' . sprintf( '%02d', $i );
		if ( $d > $today || $d < smn_min_date() ) {
			$cells[] = '<td class="smn-can-off"><span>' . $i . '</span></td>';
			continue;
		}
		$cells[] = '<td' . ( $d === $today ? ' class="smn-can-today"' : '' ) . '><a class="smn-monthly-numeral" href="' . esc_url( smn_url_date( $d ) ) . '">' . $i . '</a></td>';
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = '<td></td>';
	}
	foreach ( array_chunk( $cells, 7 ) as $row ) {
		$html .= '<tr>' . implode( '', $row ) . '</tr>';
	}
	return $html . '</tbody></table><a class="smn-monthly-bookrow" data-smn-cal-book href="' . esc_url( smn_book_url( 'mb' ) ) . '">Sổ kết quả XSMB ›</a></div>';
}
