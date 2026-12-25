<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_num( string $n, string $region, string $prize, string $key = '' ): string {
	$k = '' !== $key ? ' data-k="' . esc_attr( $key ) . '"' : '';
	if ( '' === $n ) {
		return '<span class="dvs-numeral dvs-numeral-patience"' . $k . ' style="--d:' . (int) dvs_prize_digits( $region, $prize ) . '"><i class="dvs-spin" aria-hidden="true"></i><span class="screen-reader-text">Đang chờ kết quả</span></span>';
	}
	return '<span class="dvs-numeral"' . $k . ' data-n="' . esc_attr( $n ) . '" data-l="' . esc_attr( substr( $n, -2 ) ) . '">' . esc_html( $n ) . '</span>';
}

function dvs_res_label( string $prize ): string {
	return 'db' === $prize ? 'Đặc biệt' : dvs_prize_label( $prize, false );
}

function dvs_chip( string $region, string $text = '' ): string {
	$text = '' !== $text ? $text : dvs_t_code( $region );
	return '<span class="dvs-stamp dvs-stamp-' . esc_attr( $region ) . '">' . esc_html( $text ) . '</span>';
}

function dvs_state_badge( array $draw ): string {
	if ( dvs_draw_complete( $draw ) ) {
		return '';
	}
	if ( dvs_today() === $draw['d'] && 'before' === dvs_region_phase( $draw['region'] ) ) {
		return '<span class="dvs-standing dvs-standing-patience">Chờ quay ' . esc_html( dvs_regions()[ $draw['region'] ]['start'] ) . '</span>';
	}
	return '<span class="dvs-standing dvs-standing-nowon"><i></i>Đang quay</span>';
}

function dvs_digit_switch( bool $loto = false ): string {
	return '<div class="dvs-selector' . ( $loto ? ' dvs-selector-endings' : '' ) . '" role="group" aria-label="Hiển thị số">'
		. '<button type="button" data-digits="0" aria-pressed="true">Đủ</button>'
		. '<button type="button" data-digits="2" aria-pressed="false">2 số</button>'
		. '<button type="button" data-digits="3" aria-pressed="false">3 số</button>'
		. '</div>';
}

function dvs_board( array $draw, array $options = array() ): string {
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
	$complete = dvs_draw_complete( $draw );
	if ( ! $complete && 'mb' !== $region ) {
		$full = array();
		foreach ( dvs_schedule( $region, dvs_date_weekday( (string) $draw['d'] ) ) as $slug ) {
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
		$any = $any || (bool) dvs_column_numbers( (array) $c );
	}
	$has_loto = $o['loto'] && $any;
	$h        = in_array( $o['heading'], array( 'h2', 'h3' ), true ) ? $o['heading'] : 'h2';
	$code     = '' !== $single ? ( dvs_province( $single )['code'] ?? dvs_t_code( $region ) ) : dvs_t_code( $region );
	$title    = '' !== $o['title'] ? $o['title'] : $code . ' ' . dvs_t_weekday( $draw['w'] ) . ' ngày ' . dvs_t_date( $draw['d'] );
	$tabbed   = $has_loto && '' === $single && 'mb' !== $region;
	$href     = '' !== $single ? dvs_url_province( $single, $draw['d'] ) : dvs_url_region_date( $region, $draw['d'] );
	$classes  = 'dvs-tablet dvs-tablet-' . $region . ( $has_loto ? ' dvs-tablet-loto' : '' ) . ( '' !== $single ? ' dvs-tablet-single' : '' ) . ( $tabbed ? ' dvs-tablet-tabs' : '' );

	$html  = '<section' . ( '' !== $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . ' class="' . esc_attr( $classes ) . '"' . ( $o['latest'] ? ' data-latest="1"' : '' ) . ' data-region="' . esc_attr( $region ) . '" data-date="' . esc_attr( $draw['d'] ) . '" data-complete="' . ( $complete ? '1' : '0' ) . '" data-loto="' . ( $o['loto'] ? '1' : '0' ) . '"' . ( '' !== $o['single'] ? ' data-single="' . esc_attr( $o['single'] ) . '"' : '' ) . '>';
	$html .= '<header class="dvs-tablet-head"><' . $h . ' class="dvs-tablet-title">' . dvs_chip( $region ) . ( $o['link'] ? '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . ( $o['badge'] ? dvs_state_badge( $draw ) : '' ) . '</' . $h . '>' . dvs_digit_switch() . '</header>';

	$table = 'mb' === $region ? dvs_result_mb( (array) reset( $cols ) ) : dvs_result_multi( $region, $cols, $draw['d'] );
	if ( '' !== $single && $has_loto ) {
		$html .= '<div class="dvs-tablet-split">' . $table . dvs_loto_grids( (array) reset( $cols ), dvs_t_province( $single ), false ) . '</div>';
	} elseif ( $has_loto ) {
		$html .= $table . ( 'mb' === $region ? dvs_loto_grids( (array) reset( $cols ), dvs_t_province( (string) array_key_first( $cols ) ), true ) : dvs_loto_block( $region, $cols ) );
	} else {
		$html .= $table;
	}
	if ( $o['nav'] ) {
		$html .= dvs_board_nav( $region, $draw['d'], $single );
	}
	$zoom = '<button type="button" class="dvs-bigger" data-dvs-zoom aria-label="Xem toàn màn hình" title="Xem toàn màn hình"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	return $html . $zoom . '</section>';
}

function dvs_prize_th( string $prize ): string {
	return '<tr class="dvs-degree-' . esc_attr( $prize ) . '"><th scope="row">' . esc_html( dvs_res_label( $prize ) ) . '</th>';
}

function dvs_prize_nums( array $prizes, string $region, string $prize, int $count, string $col ): string {
	$html = '';
	foreach ( array_pad( array_values( (array) ( $prizes[ $prize ] ?? array() ) ), $count, '' ) as $i => $n ) {
		$html .= dvs_num( (string) $n, $region, $prize, $col . '|' . $prize . '|' . $i );
	}
	return $html;
}

function dvs_result_mb( array $prizes ): string {
	$grid = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$html = '<table class="dvs-prizes dvs-prizes-mb"><caption class="screen-reader-text">Bảng kết quả</caption><colgroup><col class="dvs-pillar-p"><col></colgroup><tbody>';
	foreach ( dvs_prize_layout( 'mb' ) as $prize => $count ) {
		$html .= dvs_prize_th( $prize ) . '<td><div class="dvs-lattice" style="--c:' . (int) $grid[ $prize ] . '">' . dvs_prize_nums( $prizes, 'mb', $prize, $count, 'mb' ) . '</div></td></tr>';
	}
	return $html . '</tbody></table>';
}

function dvs_result_multi( string $region, array $cols, string $date ): string {
	$html  = '<div class="dvs-scroller"><table class="dvs-prizes dvs-prizes-multi dvs-columns-' . count( $cols ) . '"><caption class="screen-reader-text">Bảng kết quả</caption>';
	$html .= '<colgroup><col class="dvs-pillar-p">' . str_repeat( '<col>', count( $cols ) ) . '</colgroup><thead><tr><th scope="col"><span class="screen-reader-text">Giải</span></th>';
	foreach ( array_keys( $cols ) as $slug ) {
		$slug  = (string) $slug;
		$p     = dvs_province( $slug );
		$html .= '<th scope="col"><a href="' . esc_url( dvs_url_province( $slug, $date ) ) . '" title="' . esc_attr( 'Xổ số ' . dvs_t_province( $slug ) ) . '">' . esc_html( dvs_t_province( $slug, true ) ) . '</a>' . ( $p ? '<small>' . esc_html( $p['code'] ) . '</small>' : '' ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( dvs_prize_layout( $region ) as $prize => $count ) {
		$html .= dvs_prize_th( $prize );
		foreach ( $cols as $slug => $prizes ) {
			$html .= '<td><div class="dvs-stack">' . dvs_prize_nums( (array) $prizes, $region, $prize, $count, (string) $slug ) . '</div></td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function dvs_loto_list( array $prizes ): array {
	$lotos = dvs_column_loto( $prizes );
	sort( $lotos, SORT_STRING );
	return array( $lotos, substr( dvs_column_special( $prizes ), -2 ) );
}

function dvs_loto_cell( array $items, string $special, bool &$marked ): string {
	if ( empty( $items ) ) {
		return '<span class="dvs-lotto dvs-lotto-nil">–</span>';
	}
	$out = array();
	foreach ( $items as $l ) {
		$is     = ! $marked && $l === $special;
		$marked = $marked || $is;
		$out[]  = '<span class="dvs-lotto' . ( $is ? ' dvs-lotto-db' : '' ) . '" data-l="' . esc_attr( $l ) . '">' . esc_html( $l ) . '</span>';
	}
	return implode( '<span class="dvs-lotto-sep">, </span>', $out );
}

function dvs_loto_groups( array $lotos, int $pos ): array {
	$groups = array_fill( 0, 10, array() );
	foreach ( $lotos as $l ) {
		$groups[ (int) $l[ $pos ] ][] = $l;
	}
	return $groups;
}

function dvs_loto_block( string $region, array $cols ): string {
	$data = array();
	foreach ( $cols as $slug => $prizes ) {
		$data[ (string) $slug ] = dvs_loto_list( (array) $prizes );
	}
	$multi = count( $data ) > 1;
	$where = dvs_t_region( $region );
	$html  = '<div class="dvs-endings"><div class="dvs-endings-plank"><div class="dvs-tailnav" role="tablist" aria-label="Bảng lô tô">';
	foreach ( array( 'dau' => 'Đầu', 'duoi' => 'Đuôi' ) as $k => $label ) {
		$html .= '<button type="button" role="tab" data-dvs-lt="' . $k . '" aria-selected="' . ( 'dau' === $k ? 'true' : 'false' ) . '">' . $label . ' lô tô ' . esc_html( $where ) . '</button>';
	}
	$html .= '</div>' . dvs_digit_switch( true ) . '</div>';

	foreach ( array( 'dau' => 0, 'duoi' => 1 ) as $k => $pos ) {
		$html .= '<div class="dvs-scroller" data-lt="' . $k . '" role="tabpanel"' . ( 1 === $pos ? ' hidden' : '' ) . '><table class="dvs-endtab' . ( $multi ? ' dvs-endtab-multi' : '' ) . '"><colgroup><col class="dvs-pillar-p">' . str_repeat( '<col>', count( $data ) ) . '</colgroup><thead><tr><th scope="col">' . ( $pos ? 'Đuôi' : 'Đầu' ) . '</th>';
		$groups = array();
		$marks  = array();
		foreach ( $data as $slug => [ $lotos ] ) {
			$html           .= '<th scope="col">' . esc_html( $multi ? dvs_t_province( $slug, true ) : 'Lô tô' ) . '</th>';
			$groups[ $slug ] = dvs_loto_groups( $lotos, $pos );
			$marks[ $slug ]  = false;
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i <= 9; $i++ ) {
			$html .= '<tr><th scope="row">' . $i . '</th>';
			foreach ( $data as $slug => [ , $sp ] ) {
				$html .= '<td>' . dvs_loto_cell( $groups[ $slug ][ $i ], $sp, $marks[ $slug ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	return $html . '</div>';
}

function dvs_loto_rows( array $groups, string $sp, string $label ): string {
	$marked = false;
	$html   = '<div class="dvs-lastgrid-hx">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<div class="dvs-lastgrid-degree"><b>' . $i . '</b><span>' . dvs_loto_cell( $groups[ $i ], $sp, $marked ) . '</span></div>';
	}
	return $html;
}

function dvs_loto_grids( array $prizes, string $name, bool $open ): string {
	[ $lotos, $sp ] = dvs_loto_list( $prizes );
	$html = '';
	foreach ( array( 'Đầu', 'Đuôi' ) as $pos => $label ) {
		$rows  = dvs_loto_rows( dvs_loto_groups( $lotos, $pos ), $sp, $label . ' lô tô ' . $name );
		$html .= $open ? '<div class="dvs-lastgrid-c">' . $rows . '</div>' : $rows;
	}
	return $open
		? '<div class="dvs-endings dvs-endings-expanded"><div class="dvs-lastgrid dvs-lastgrid-2">' . $html . '</div></div>'
		: '<div class="dvs-endings dvs-endings-flank"><div class="dvs-lastgrid dvs-lastgrid-stack">' . $html . '</div></div>';
}

function dvs_board_nav( string $region, string $date, string $single = '' ): string {
	if ( '' === $single ) {
		return dvs_daynav( $date, dvs_date_neighbours( $date ), static fn( string $d ): string => dvs_url_region_date( $region, $d ) );
	}
	$prev = '';
	$next = '';
	foreach ( array_column( array_filter( dvs_province_draws( $single ), 'dvs_draw_complete' ), 'd' ) as $d ) {
		if ( $d > $date ) {
			$next = $d;
		} elseif ( $d < $date ) {
			$prev = $d;
			break;
		}
	}
	return dvs_daynav( $date, array( $prev, $next ), static fn( string $d ): string => dvs_url_province( $single, $d ) );
}

function dvs_date_neighbours( string $date ): array {
	$prev = dvs_date_shift( $date, -1 );
	$next = dvs_date_shift( $date, 1 );
	return array( $prev >= dvs_min_date() ? $prev : '', $next <= dvs_today() ? $next : '' );
}

function dvs_daynav( string $date, array $around, callable $url, string $class = '' ): string {
	[ $prev, $next ] = $around;
	return '<nav class="dvs-datestep' . $class . '" aria-label="Chọn ngày">'
		. ( '' !== $prev ? '<a rel="prev" href="' . esc_url( $url( $prev ) ) . '">‹ ' . esc_html( dvs_t_date( $prev ) ) . '</a>' : '<span></span>' )
		. dvs_date_picker( $date, $url( '2000-01-01' ) )
		. ( '' !== $next ? '<a rel="next" href="' . esc_url( $url( $next ) ) . '">' . esc_html( dvs_t_date( $next ) ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
}

function dvs_date_picker( string $date, string $pattern ): string {
	return '<label class="dvs-dateinput"><span class="screen-reader-text">Chọn ngày</span><input type="date" value="' . esc_attr( $date ) . '" min="' . esc_attr( dvs_min_date() ) . '" max="' . esc_attr( dvs_date_shift( dvs_today(), 30 ) ) . '" data-dvs-date-nav="' . esc_attr( $pattern ) . '"></label>';
}

function dvs_calendar( string $ym = '' ): string {
	$today = dvs_today();
	$ym    = preg_match( '/^\d{4}-\d{2}$/', $ym ) ? $ym : substr( $today, 0, 7 );
	$slugs = array();
	$tabs  = '<button type="button" data-r="" aria-pressed="true">3 miền</button>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$slugs[ $r ] = dvs_regions()[ $r ]['slug'];
		$tabs       .= '<button type="button" data-r="' . esc_attr( $r ) . '" aria-pressed="false">' . esc_html( dvs_t_code( $r ) ) . '</button>';
	}
	$html  = '<div class="dvs-monthview" data-dvs-cal data-ym="' . esc_attr( $ym ) . '" data-min="' . esc_attr( dvs_min_date() ) . '" data-home="' . esc_url( home_url( '/' ) ) . '" data-slugs="' . esc_attr( (string) wp_json_encode( $slugs ) ) . '">';
	$html .= '<div class="dvs-monthview-tabset" role="group" aria-label="Chọn miền">' . $tabs . '</div>';
	$html .= '<div class="dvs-monthview-plank"><button type="button" class="dvs-monthview-route" data-step="-1" aria-label="Tháng trước">‹</button><b data-dvs-cal-title>' . esc_html( 'Tháng ' . substr( $ym, 5, 2 ) . '/' . substr( $ym, 0, 4 ) ) . '</b><button type="button" class="dvs-monthview-route" data-step="1" aria-label="Tháng sau"' . ( substr( $today, 0, 7 ) <= $ym ? ' disabled' : '' ) . '>›</button></div>';
	$html .= '<table class="dvs-monthview-g"><thead><tr>';
	foreach ( dvs_weekdays() as $w ) {
		$html .= '<th scope="col">' . esc_html( $w['short'] ) . '</th>';
	}
	$html .= '</tr></thead><tbody data-dvs-cal-body>';

	$first = strtotime( $ym . '-01 12:00:00 UTC' );
	$days  = (int) gmdate( 't', $first );
	$lead  = (int) gmdate( 'N', $first ) - 1;
	$cells = array_fill( 0, $lead, '<td></td>' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$d = $ym . '-' . sprintf( '%02d', $i );
		if ( $d > $today || $d < dvs_min_date() ) {
			$cells[] = '<td class="dvs-can-off"><span>' . $i . '</span></td>';
			continue;
		}
		$cells[] = '<td' . ( $d === $today ? ' class="dvs-can-today"' : '' ) . '><a class="dvs-monthview-numeral" href="' . esc_url( dvs_url_date( $d ) ) . '">' . $i . '</a></td>';
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = '<td></td>';
	}
	foreach ( array_chunk( $cells, 7 ) as $row ) {
		$html .= '<tr>' . implode( '', $row ) . '</tr>';
	}
	return $html . '</tbody></table><a class="dvs-monthview-bookcell" data-dvs-cal-book href="' . esc_url( dvs_book_url( 'mb' ) ) . '">Sổ kết quả XSMB ›</a></div>';
}
