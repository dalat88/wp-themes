<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_num( string $n, string $region, string $prize, string $key = '' ): string {
	$k = '' !== $key ? ' data-k="' . esc_attr( $key ) . '"' : '';
	if ( '' === $n ) {
		return '<span class="xtt-cipher xtt-cipher-patience"' . $k . ' style="--d:' . (int) xtt_prize_digits( $region, $prize ) . '"><i class="xtt-spin" aria-hidden="true"></i><span class="screen-reader-text">Đang chờ kết quả</span></span>';
	}
	return '<span class="xtt-cipher"' . $k . ' data-n="' . esc_attr( $n ) . '" data-l="' . esc_attr( substr( $n, -2 ) ) . '">' . esc_html( $n ) . '</span>';
}

function xtt_res_label( string $prize ): string {
	return 'db' === $prize ? 'Đặc biệt' : xtt_prize_label( $prize, false );
}

function xtt_chip( string $region, string $text = '' ): string {
	$text = '' !== $text ? $text : xtt_t_code( $region );
	return '<span class="xtt-marker xtt-marker-' . esc_attr( $region ) . '">' . esc_html( $text ) . '</span>';
}

function xtt_state_badge( array $draw ): string {
	if ( xtt_draw_complete( $draw ) ) {
		return '';
	}
	if ( xtt_today() === $draw['d'] && 'before' === xtt_region_phase( $draw['region'] ) ) {
		return '<span class="xtt-situation xtt-situation-patience">Chờ quay ' . esc_html( xtt_regions()[ $draw['region'] ]['start'] ) . '</span>';
	}
	return '<span class="xtt-situation xtt-situation-nowon"><i></i>Đang quay</span>';
}

function xtt_digit_switch( bool $loto = false ): string {
	return '<div class="xtt-segment' . ( $loto ? ' xtt-segment-tails' : '' ) . '" role="group" aria-label="Hiển thị số">'
		. '<button type="button" data-digits="0" aria-pressed="true">Đủ</button>'
		. '<button type="button" data-digits="2" aria-pressed="false">2 số</button>'
		. '<button type="button" data-digits="3" aria-pressed="false">3 số</button>'
		. '</div>';
}

function xtt_board( array $draw, array $options = array() ): string {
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
	$complete = xtt_draw_complete( $draw );
	if ( ! $complete && 'mb' !== $region ) {
		$full = array();
		foreach ( xtt_schedule( $region, xtt_date_weekday( (string) $draw['d'] ) ) as $slug ) {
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
		$any = $any || (bool) xtt_column_numbers( (array) $c );
	}
	$has_loto = $o['loto'] && $any;
	$h        = in_array( $o['heading'], array( 'h2', 'h3' ), true ) ? $o['heading'] : 'h2';
	$code     = '' !== $single ? ( xtt_province( $single )['code'] ?? xtt_t_code( $region ) ) : xtt_t_code( $region );
	$title    = '' !== $o['title'] ? $o['title'] : $code . ' ' . xtt_t_weekday( $draw['w'] ) . ' ngày ' . xtt_t_date( $draw['d'] );
	$tabbed   = $has_loto && '' === $single && 'mb' !== $region;
	$href     = '' !== $single ? xtt_url_province( $single, $draw['d'] ) : xtt_url_region_date( $region, $draw['d'] );
	$classes  = 'xtt-draw xtt-draw-' . $region . ( $has_loto ? ' xtt-draw-loto' : '' ) . ( '' !== $single ? ' xtt-draw-single' : '' ) . ( $tabbed ? ' xtt-draw-tabs' : '' );

	$html  = '<section' . ( '' !== $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . ' class="' . esc_attr( $classes ) . '"' . ( $o['latest'] ? ' data-latest="1"' : '' ) . ' data-region="' . esc_attr( $region ) . '" data-date="' . esc_attr( $draw['d'] ) . '" data-complete="' . ( $complete ? '1' : '0' ) . '" data-loto="' . ( $o['loto'] ? '1' : '0' ) . '"' . ( '' !== $o['single'] ? ' data-single="' . esc_attr( $o['single'] ) . '"' : '' ) . '>';
	$html .= '<header class="xtt-draw-head"><' . $h . ' class="xtt-draw-title">' . xtt_chip( $region ) . ( $o['link'] ? '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . ( $o['badge'] ? xtt_state_badge( $draw ) : '' ) . '</' . $h . '>' . xtt_digit_switch() . '</header>';

	$table = 'mb' === $region ? xtt_result_mb( (array) reset( $cols ) ) : xtt_result_multi( $region, $cols, $draw['d'] );
	if ( '' !== $single && $has_loto ) {
		$html .= '<div class="xtt-draw-split">' . $table . xtt_loto_grids( (array) reset( $cols ), xtt_t_province( $single ), false ) . '</div>';
	} elseif ( $has_loto ) {
		$html .= $table . ( 'mb' === $region ? xtt_loto_grids( (array) reset( $cols ), xtt_t_province( (string) array_key_first( $cols ) ), true ) : xtt_loto_block( $region, $cols ) );
	} else {
		$html .= $table;
	}
	if ( $o['nav'] ) {
		$html .= xtt_board_nav( $region, $draw['d'], $single );
	}
	$zoom = '<button type="button" class="xtt-enlarge" data-xtt-zoom aria-label="Xem toàn màn hình" title="Xem toàn màn hình"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	return $html . $zoom . '</section>';
}

function xtt_prize_th( string $prize ): string {
	return '<tr class="xtt-degree-' . esc_attr( $prize ) . '"><th scope="row">' . esc_html( xtt_res_label( $prize ) ) . '</th>';
}

function xtt_prize_nums( array $prizes, string $region, string $prize, int $count, string $col ): string {
	$html = '';
	foreach ( array_pad( array_values( (array) ( $prizes[ $prize ] ?? array() ) ), $count, '' ) as $i => $n ) {
		$html .= xtt_num( (string) $n, $region, $prize, $col . '|' . $prize . '|' . $i );
	}
	return $html;
}

function xtt_result_mb( array $prizes ): string {
	$grid = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$html = '<table class="xtt-ranks xtt-ranks-mb"><caption class="screen-reader-text">Bảng kết quả</caption><colgroup><col class="xtt-lane-p"><col></colgroup><tbody>';
	foreach ( xtt_prize_layout( 'mb' ) as $prize => $count ) {
		$html .= xtt_prize_th( $prize ) . '<td><div class="xtt-mosaic" style="--c:' . (int) $grid[ $prize ] . '">' . xtt_prize_nums( $prizes, 'mb', $prize, $count, 'mb' ) . '</div></td></tr>';
	}
	return $html . '</tbody></table>';
}

function xtt_result_multi( string $region, array $cols, string $date ): string {
	$html  = '<div class="xtt-swipe"><table class="xtt-ranks xtt-ranks-multi xtt-lanes-' . count( $cols ) . '"><caption class="screen-reader-text">Bảng kết quả</caption>';
	$html .= '<colgroup><col class="xtt-lane-p">' . str_repeat( '<col>', count( $cols ) ) . '</colgroup><thead><tr><th scope="col"><span class="screen-reader-text">Giải</span></th>';
	foreach ( array_keys( $cols ) as $slug ) {
		$slug  = (string) $slug;
		$p     = xtt_province( $slug );
		$html .= '<th scope="col"><a href="' . esc_url( xtt_url_province( $slug, $date ) ) . '" title="' . esc_attr( 'Xổ số ' . xtt_t_province( $slug ) ) . '">' . esc_html( xtt_t_province( $slug, true ) ) . '</a>' . ( $p ? '<small>' . esc_html( $p['code'] ) . '</small>' : '' ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( xtt_prize_layout( $region ) as $prize => $count ) {
		$html .= xtt_prize_th( $prize );
		foreach ( $cols as $slug => $prizes ) {
			$html .= '<td><div class="xtt-stack">' . xtt_prize_nums( (array) $prizes, $region, $prize, $count, (string) $slug ) . '</div></td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function xtt_loto_list( array $prizes ): array {
	$lotos = xtt_column_loto( $prizes );
	sort( $lotos, SORT_STRING );
	return array( $lotos, substr( xtt_column_special( $prizes ), -2 ) );
}

function xtt_loto_cell( array $items, string $special, bool &$marked ): string {
	if ( empty( $items ) ) {
		return '<span class="xtt-couple xtt-couple-nil">–</span>';
	}
	$out = array();
	foreach ( $items as $l ) {
		$is     = ! $marked && $l === $special;
		$marked = $marked || $is;
		$out[]  = '<span class="xtt-couple' . ( $is ? ' xtt-couple-db' : '' ) . '" data-l="' . esc_attr( $l ) . '">' . esc_html( $l ) . '</span>';
	}
	return implode( '<span class="xtt-couple-sep">, </span>', $out );
}

function xtt_loto_groups( array $lotos, int $pos ): array {
	$groups = array_fill( 0, 10, array() );
	foreach ( $lotos as $l ) {
		$groups[ (int) $l[ $pos ] ][] = $l;
	}
	return $groups;
}

function xtt_loto_block( string $region, array $cols ): string {
	$data = array();
	foreach ( $cols as $slug => $prizes ) {
		$data[ (string) $slug ] = xtt_loto_list( (array) $prizes );
	}
	$multi = count( $data ) > 1;
	$where = xtt_t_region( $region );
	$html  = '<div class="xtt-tails"><div class="xtt-tails-beam"><div class="xtt-coupnav" role="tablist" aria-label="Bảng lô tô">';
	foreach ( array( 'dau' => 'Đầu', 'duoi' => 'Đuôi' ) as $k => $label ) {
		$html .= '<button type="button" role="tab" data-xtt-lt="' . $k . '" aria-selected="' . ( 'dau' === $k ? 'true' : 'false' ) . '">' . $label . ' lô tô ' . esc_html( $where ) . '</button>';
	}
	$html .= '</div>' . xtt_digit_switch( true ) . '</div>';

	foreach ( array( 'dau' => 0, 'duoi' => 1 ) as $k => $pos ) {
		$html .= '<div class="xtt-swipe" data-lt="' . $k . '" role="tabpanel"' . ( 1 === $pos ? ' hidden' : '' ) . '><table class="xtt-endtab' . ( $multi ? ' xtt-endtab-multi' : '' ) . '"><colgroup><col class="xtt-lane-p">' . str_repeat( '<col>', count( $data ) ) . '</colgroup><thead><tr><th scope="col">' . ( $pos ? 'Đuôi' : 'Đầu' ) . '</th>';
		$groups = array();
		$marks  = array();
		foreach ( $data as $slug => [ $lotos ] ) {
			$html           .= '<th scope="col">' . esc_html( $multi ? xtt_t_province( $slug, true ) : 'Lô tô' ) . '</th>';
			$groups[ $slug ] = xtt_loto_groups( $lotos, $pos );
			$marks[ $slug ]  = false;
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i <= 9; $i++ ) {
			$html .= '<tr><th scope="row">' . $i . '</th>';
			foreach ( $data as $slug => [ , $sp ] ) {
				$html .= '<td>' . xtt_loto_cell( $groups[ $slug ][ $i ], $sp, $marks[ $slug ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	return $html . '</div>';
}

function xtt_loto_rows( array $groups, string $sp, string $label ): string {
	$marked = false;
	$html   = '<div class="xtt-endgrid-hh">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<div class="xtt-endgrid-degree"><b>' . $i . '</b><span>' . xtt_loto_cell( $groups[ $i ], $sp, $marked ) . '</span></div>';
	}
	return $html;
}

function xtt_loto_grids( array $prizes, string $name, bool $open ): string {
	[ $lotos, $sp ] = xtt_loto_list( $prizes );
	$html = '';
	foreach ( array( 'Đầu', 'Đuôi' ) as $pos => $label ) {
		$rows  = xtt_loto_rows( xtt_loto_groups( $lotos, $pos ), $sp, $label . ' lô tô ' . $name );
		$html .= $open ? '<div class="xtt-endgrid-c">' . $rows . '</div>' : $rows;
	}
	return $open
		? '<div class="xtt-tails xtt-tails-spread"><div class="xtt-endgrid xtt-endgrid-2">' . $html . '</div></div>'
		: '<div class="xtt-tails xtt-tails-beside"><div class="xtt-endgrid xtt-endgrid-stack">' . $html . '</div></div>';
}

function xtt_board_nav( string $region, string $date, string $single = '' ): string {
	if ( '' === $single ) {
		return xtt_daynav( $date, xtt_date_neighbours( $date ), static fn( string $d ): string => xtt_url_region_date( $region, $d ) );
	}
	$prev = '';
	$next = '';
	foreach ( array_column( array_filter( xtt_province_draws( $single ), 'xtt_draw_complete' ), 'd' ) as $d ) {
		if ( $d > $date ) {
			$next = $d;
		} elseif ( $d < $date ) {
			$prev = $d;
			break;
		}
	}
	return xtt_daynav( $date, array( $prev, $next ), static fn( string $d ): string => xtt_url_province( $single, $d ) );
}

function xtt_date_neighbours( string $date ): array {
	$prev = xtt_date_shift( $date, -1 );
	$next = xtt_date_shift( $date, 1 );
	return array( $prev >= xtt_min_date() ? $prev : '', $next <= xtt_today() ? $next : '' );
}

function xtt_daynav( string $date, array $around, callable $url, string $class = '' ): string {
	[ $prev, $next ] = $around;
	return '<nav class="xtt-dayshift' . $class . '" aria-label="Chọn ngày">'
		. ( '' !== $prev ? '<a rel="prev" href="' . esc_url( $url( $prev ) ) . '">‹ ' . esc_html( xtt_t_date( $prev ) ) . '</a>' : '<span></span>' )
		. xtt_date_picker( $date, $url( '2000-01-01' ) )
		. ( '' !== $next ? '<a rel="next" href="' . esc_url( $url( $next ) ) . '">' . esc_html( xtt_t_date( $next ) ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
}

function xtt_date_picker( string $date, string $pattern ): string {
	return '<label class="xtt-daypick"><span class="screen-reader-text">Chọn ngày</span><input type="date" value="' . esc_attr( $date ) . '" min="' . esc_attr( xtt_min_date() ) . '" max="' . esc_attr( xtt_date_shift( xtt_today(), 30 ) ) . '" data-xtt-date-nav="' . esc_attr( $pattern ) . '"></label>';
}

function xtt_calendar( string $ym = '' ): string {
	$today = xtt_today();
	$ym    = preg_match( '/^\d{4}-\d{2}$/', $ym ) ? $ym : substr( $today, 0, 7 );
	$slugs = array();
	$tabs  = '<button type="button" data-r="" aria-pressed="true">3 miền</button>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$slugs[ $r ] = xtt_regions()[ $r ]['slug'];
		$tabs       .= '<button type="button" data-r="' . esc_attr( $r ) . '" aria-pressed="false">' . esc_html( xtt_t_code( $r ) ) . '</button>';
	}
	$html  = '<div class="xtt-calendar" data-xtt-cal data-ym="' . esc_attr( $ym ) . '" data-min="' . esc_attr( xtt_min_date() ) . '" data-home="' . esc_url( home_url( '/' ) ) . '" data-slugs="' . esc_attr( (string) wp_json_encode( $slugs ) ) . '">';
	$html .= '<div class="xtt-calendar-tabline" role="group" aria-label="Chọn miền">' . $tabs . '</div>';
	$html .= '<div class="xtt-calendar-beam"><button type="button" class="xtt-calendar-pilot" data-step="-1" aria-label="Tháng trước">‹</button><b data-xtt-cal-title>' . esc_html( 'Tháng ' . substr( $ym, 5, 2 ) . '/' . substr( $ym, 0, 4 ) ) . '</b><button type="button" class="xtt-calendar-pilot" data-step="1" aria-label="Tháng sau"' . ( substr( $today, 0, 7 ) <= $ym ? ' disabled' : '' ) . '>›</button></div>';
	$html .= '<table class="xtt-calendar-g"><thead><tr>';
	foreach ( xtt_weekdays() as $w ) {
		$html .= '<th scope="col">' . esc_html( $w['short'] ) . '</th>';
	}
	$html .= '</tr></thead><tbody data-xtt-cal-body>';

	$first = strtotime( $ym . '-01 12:00:00 UTC' );
	$days  = (int) gmdate( 't', $first );
	$lead  = (int) gmdate( 'N', $first ) - 1;
	$cells = array_fill( 0, $lead, '<td></td>' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$d = $ym . '-' . sprintf( '%02d', $i );
		if ( $d > $today || $d < xtt_min_date() ) {
			$cells[] = '<td class="xtt-can-off"><span>' . $i . '</span></td>';
			continue;
		}
		$cells[] = '<td' . ( $d === $today ? ' class="xtt-can-today"' : '' ) . '><a class="xtt-calendar-cipher" href="' . esc_url( xtt_url_date( $d ) ) . '">' . $i . '</a></td>';
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = '<td></td>';
	}
	foreach ( array_chunk( $cells, 7 ) as $row ) {
		$html .= '<tr>' . implode( '', $row ) . '</tr>';
	}
	return $html . '</tbody></table><a class="xtt-calendar-source" data-xtt-cal-book href="' . esc_url( xtt_book_url( 'mb' ) ) . '">Sổ kết quả XSMB ›</a></div>';
}
