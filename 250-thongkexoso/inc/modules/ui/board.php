<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_num( string $n, string $region, string $prize, string $key = '' ): string {
	$k = '' !== $key ? ' data-k="' . esc_attr( $key ) . '"' : '';
	if ( '' === $n ) {
		return '<span class="tkx-digit tkx-digit-pending"' . $k . ' style="--d:' . (int) tkx_prize_digits( $region, $prize ) . '"><i class="tkx-spin" aria-hidden="true"></i><span class="screen-reader-text">Đang chờ kết quả</span></span>';
	}
	return '<span class="tkx-digit"' . $k . ' data-n="' . esc_attr( $n ) . '" data-l="' . esc_attr( substr( $n, -2 ) ) . '">' . esc_html( $n ) . '</span>';
}

function tkx_res_label( string $prize ): string {
	return 'db' === $prize ? 'Đặc biệt' : tkx_prize_label( $prize, false );
}

function tkx_chip( string $region, string $text = '' ): string {
	$text = '' !== $text ? $text : tkx_t_code( $region );
	return '<span class="tkx-token tkx-token-' . esc_attr( $region ) . '">' . esc_html( $text ) . '</span>';
}

function tkx_state_badge( array $draw ): string {
	if ( tkx_draw_complete( $draw ) ) {
		return '';
	}
	if ( tkx_today() === $draw['d'] && 'before' === tkx_region_phase( $draw['region'] ) ) {
		return '<span class="tkx-condition tkx-condition-pending">Chờ quay ' . esc_html( tkx_regions()[ $draw['region'] ]['start'] ) . '</span>';
	}
	return '<span class="tkx-condition tkx-condition-airing"><i></i>Đang quay</span>';
}

function tkx_digit_switch( bool $loto = false ): string {
	return '<div class="tkx-toggler' . ( $loto ? ' tkx-toggler-tails' : '' ) . '" role="group" aria-label="Hiển thị số">'
		. '<button type="button" data-digits="0" aria-pressed="true">Đủ</button>'
		. '<button type="button" data-digits="2" aria-pressed="false">2 số</button>'
		. '<button type="button" data-digits="3" aria-pressed="false">3 số</button>'
		. '</div>';
}

function tkx_board( array $draw, array $options = array() ): string {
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
	$complete = tkx_draw_complete( $draw );
	if ( ! $complete && 'mb' !== $region ) {
		$full = array();
		foreach ( tkx_schedule( $region, tkx_date_weekday( (string) $draw['d'] ) ) as $slug ) {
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
		$any = $any || (bool) tkx_column_numbers( (array) $c );
	}
	$has_loto = $o['loto'] && $any;
	$h        = in_array( $o['heading'], array( 'h2', 'h3' ), true ) ? $o['heading'] : 'h2';
	$code     = '' !== $single ? ( tkx_province( $single )['code'] ?? tkx_t_code( $region ) ) : tkx_t_code( $region );
	$title    = '' !== $o['title'] ? $o['title'] : $code . ' ' . tkx_t_weekday( $draw['w'] ) . ' ngày ' . tkx_t_date( $draw['d'] );
	$tabbed   = $has_loto && '' === $single && 'mb' !== $region;
	$href     = '' !== $single ? tkx_url_province( $single, $draw['d'] ) : tkx_url_region_date( $region, $draw['d'] );
	$classes  = 'tkx-result tkx-result-' . $region . ( $has_loto ? ' tkx-result-loto' : '' ) . ( '' !== $single ? ' tkx-result-single' : '' ) . ( $tabbed ? ' tkx-result-tabs' : '' );

	$html  = '<section' . ( '' !== $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . ' class="' . esc_attr( $classes ) . '"' . ( $o['latest'] ? ' data-latest="1"' : '' ) . ' data-region="' . esc_attr( $region ) . '" data-date="' . esc_attr( $draw['d'] ) . '" data-complete="' . ( $complete ? '1' : '0' ) . '" data-loto="' . ( $o['loto'] ? '1' : '0' ) . '"' . ( '' !== $o['single'] ? ' data-single="' . esc_attr( $o['single'] ) . '"' : '' ) . '>';
	$html .= '<header class="tkx-result-head"><' . $h . ' class="tkx-result-title">' . tkx_chip( $region ) . ( $o['link'] ? '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . ( $o['badge'] ? tkx_state_badge( $draw ) : '' ) . '</' . $h . '>' . tkx_digit_switch() . '</header>';

	$table = 'mb' === $region ? tkx_result_mb( (array) reset( $cols ) ) : tkx_result_multi( $region, $cols, $draw['d'] );
	if ( '' !== $single && $has_loto ) {
		$html .= '<div class="tkx-result-split">' . $table . tkx_loto_grids( (array) reset( $cols ), tkx_t_province( $single ), false ) . '</div>';
	} elseif ( $has_loto ) {
		$html .= $table . ( 'mb' === $region ? tkx_loto_grids( (array) reset( $cols ), tkx_t_province( (string) array_key_first( $cols ) ), true ) : tkx_loto_block( $region, $cols ) );
	} else {
		$html .= $table;
	}
	if ( $o['nav'] ) {
		$html .= tkx_board_nav( $region, $draw['d'], $single );
	}
	$zoom = '<button type="button" class="tkx-scaleup" data-tkx-zoom aria-label="Xem toàn màn hình" title="Xem toàn màn hình"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	return $html . $zoom . '</section>';
}

function tkx_prize_th( string $prize ): string {
	return '<tr class="tkx-degree-' . esc_attr( $prize ) . '"><th scope="row">' . esc_html( tkx_res_label( $prize ) ) . '</th>';
}

function tkx_prize_nums( array $prizes, string $region, string $prize, int $count, string $col ): string {
	$html = '';
	foreach ( array_pad( array_values( (array) ( $prizes[ $prize ] ?? array() ) ), $count, '' ) as $i => $n ) {
		$html .= tkx_num( (string) $n, $region, $prize, $col . '|' . $prize . '|' . $i );
	}
	return $html;
}

function tkx_result_mb( array $prizes ): string {
	$grid = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$html = '<table class="tkx-prizes tkx-prizes-mb"><caption class="screen-reader-text">Bảng kết quả</caption><colgroup><col class="tkx-pillar-p"><col></colgroup><tbody>';
	foreach ( tkx_prize_layout( 'mb' ) as $prize => $count ) {
		$html .= tkx_prize_th( $prize ) . '<td><div class="tkx-mosaic" style="--c:' . (int) $grid[ $prize ] . '">' . tkx_prize_nums( $prizes, 'mb', $prize, $count, 'mb' ) . '</div></td></tr>';
	}
	return $html . '</tbody></table>';
}

function tkx_result_multi( string $region, array $cols, string $date ): string {
	$html  = '<div class="tkx-overflow"><table class="tkx-prizes tkx-prizes-multi tkx-stacks-' . count( $cols ) . '"><caption class="screen-reader-text">Bảng kết quả</caption>';
	$html .= '<colgroup><col class="tkx-pillar-p">' . str_repeat( '<col>', count( $cols ) ) . '</colgroup><thead><tr><th scope="col"><span class="screen-reader-text">Giải</span></th>';
	foreach ( array_keys( $cols ) as $slug ) {
		$slug  = (string) $slug;
		$p     = tkx_province( $slug );
		$html .= '<th scope="col"><a href="' . esc_url( tkx_url_province( $slug, $date ) ) . '" title="' . esc_attr( 'Xổ số ' . tkx_t_province( $slug ) ) . '">' . esc_html( tkx_t_province( $slug, true ) ) . '</a>' . ( $p ? '<small>' . esc_html( $p['code'] ) . '</small>' : '' ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( tkx_prize_layout( $region ) as $prize => $count ) {
		$html .= tkx_prize_th( $prize );
		foreach ( $cols as $slug => $prizes ) {
			$html .= '<td><div class="tkx-stack">' . tkx_prize_nums( (array) $prizes, $region, $prize, $count, (string) $slug ) . '</div></td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function tkx_loto_list( array $prizes ): array {
	$lotos = tkx_column_loto( $prizes );
	sort( $lotos, SORT_STRING );
	return array( $lotos, substr( tkx_column_special( $prizes ), -2 ) );
}

function tkx_loto_cell( array $items, string $special, bool &$marked ): string {
	if ( empty( $items ) ) {
		return '<span class="tkx-tail tkx-tail-zero">–</span>';
	}
	$out = array();
	foreach ( $items as $l ) {
		$is     = ! $marked && $l === $special;
		$marked = $marked || $is;
		$out[]  = '<span class="tkx-tail' . ( $is ? ' tkx-tail-db' : '' ) . '" data-l="' . esc_attr( $l ) . '">' . esc_html( $l ) . '</span>';
	}
	return implode( '<span class="tkx-tail-sep">, </span>', $out );
}

function tkx_loto_groups( array $lotos, int $pos ): array {
	$groups = array_fill( 0, 10, array() );
	foreach ( $lotos as $l ) {
		$groups[ (int) $l[ $pos ] ][] = $l;
	}
	return $groups;
}

function tkx_loto_block( string $region, array $cols ): string {
	$data = array();
	foreach ( $cols as $slug => $prizes ) {
		$data[ (string) $slug ] = tkx_loto_list( (array) $prizes );
	}
	$multi = count( $data ) > 1;
	$where = tkx_t_region( $region );
	$html  = '<div class="tkx-tails"><div class="tkx-tails-track"><div class="tkx-endnav" role="tablist" aria-label="Bảng lô tô">';
	foreach ( array( 'dau' => 'Đầu', 'duoi' => 'Đuôi' ) as $k => $label ) {
		$html .= '<button type="button" role="tab" data-tkx-lt="' . $k . '" aria-selected="' . ( 'dau' === $k ? 'true' : 'false' ) . '">' . $label . ' lô tô ' . esc_html( $where ) . '</button>';
	}
	$html .= '</div>' . tkx_digit_switch( true ) . '</div>';

	foreach ( array( 'dau' => 0, 'duoi' => 1 ) as $k => $pos ) {
		$html .= '<div class="tkx-overflow" data-lt="' . $k . '" role="tabpanel"' . ( 1 === $pos ? ' hidden' : '' ) . '><table class="tkx-twintab' . ( $multi ? ' tkx-twintab-multi' : '' ) . '"><colgroup><col class="tkx-pillar-p">' . str_repeat( '<col>', count( $data ) ) . '</colgroup><thead><tr><th scope="col">' . ( $pos ? 'Đuôi' : 'Đầu' ) . '</th>';
		$groups = array();
		$marks  = array();
		foreach ( $data as $slug => [ $lotos ] ) {
			$html           .= '<th scope="col">' . esc_html( $multi ? tkx_t_province( $slug, true ) : 'Lô tô' ) . '</th>';
			$groups[ $slug ] = tkx_loto_groups( $lotos, $pos );
			$marks[ $slug ]  = false;
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i <= 9; $i++ ) {
			$html .= '<tr><th scope="row">' . $i . '</th>';
			foreach ( $data as $slug => [ , $sp ] ) {
				$html .= '<td>' . tkx_loto_cell( $groups[ $slug ][ $i ], $sp, $marks[ $slug ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	return $html . '</div>';
}

function tkx_loto_rows( array $groups, string $sp, string $label ): string {
	$marked = false;
	$html   = '<div class="tkx-twingrid-hh">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<div class="tkx-twingrid-degree"><b>' . $i . '</b><span>' . tkx_loto_cell( $groups[ $i ], $sp, $marked ) . '</span></div>';
	}
	return $html;
}

function tkx_loto_grids( array $prizes, string $name, bool $open ): string {
	[ $lotos, $sp ] = tkx_loto_list( $prizes );
	$html = '';
	foreach ( array( 'Đầu', 'Đuôi' ) as $pos => $label ) {
		$rows  = tkx_loto_rows( tkx_loto_groups( $lotos, $pos ), $sp, $label . ' lô tô ' . $name );
		$html .= $open ? '<div class="tkx-twingrid-c">' . $rows . '</div>' : $rows;
	}
	return $open
		? '<div class="tkx-tails tkx-tails-opened"><div class="tkx-twingrid tkx-twingrid-2">' . $html . '</div></div>'
		: '<div class="tkx-tails tkx-tails-beside"><div class="tkx-twingrid tkx-twingrid-stack">' . $html . '</div></div>';
}

function tkx_board_nav( string $region, string $date, string $single = '' ): string {
	if ( '' === $single ) {
		return tkx_daynav( $date, tkx_date_neighbours( $date ), static fn( string $d ): string => tkx_url_region_date( $region, $d ) );
	}
	$prev = '';
	$next = '';
	foreach ( array_column( array_filter( tkx_province_draws( $single ), 'tkx_draw_complete' ), 'd' ) as $d ) {
		if ( $d > $date ) {
			$next = $d;
		} elseif ( $d < $date ) {
			$prev = $d;
			break;
		}
	}
	return tkx_daynav( $date, array( $prev, $next ), static fn( string $d ): string => tkx_url_province( $single, $d ) );
}

function tkx_date_neighbours( string $date ): array {
	$prev = tkx_date_shift( $date, -1 );
	$next = tkx_date_shift( $date, 1 );
	return array( $prev >= tkx_min_date() ? $prev : '', $next <= tkx_today() ? $next : '' );
}

function tkx_daynav( string $date, array $around, callable $url, string $class = '' ): string {
	[ $prev, $next ] = $around;
	return '<nav class="tkx-daywalk' . $class . '" aria-label="Chọn ngày">'
		. ( '' !== $prev ? '<a rel="prev" href="' . esc_url( $url( $prev ) ) . '">‹ ' . esc_html( tkx_t_date( $prev ) ) . '</a>' : '<span></span>' )
		. tkx_date_picker( $date, $url( '2000-01-01' ) )
		. ( '' !== $next ? '<a rel="next" href="' . esc_url( $url( $next ) ) . '">' . esc_html( tkx_t_date( $next ) ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
}

function tkx_date_picker( string $date, string $pattern ): string {
	return '<label class="tkx-datefield"><span class="screen-reader-text">Chọn ngày</span><input type="date" value="' . esc_attr( $date ) . '" min="' . esc_attr( tkx_min_date() ) . '" max="' . esc_attr( tkx_date_shift( tkx_today(), 30 ) ) . '" data-tkx-date-nav="' . esc_attr( $pattern ) . '"></label>';
}

function tkx_calendar( string $ym = '' ): string {
	$today = tkx_today();
	$ym    = preg_match( '/^\d{4}-\d{2}$/', $ym ) ? $ym : substr( $today, 0, 7 );
	$slugs = array();
	$tabs  = '<button type="button" data-r="" aria-pressed="true">3 miền</button>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$slugs[ $r ] = tkx_regions()[ $r ]['slug'];
		$tabs       .= '<button type="button" data-r="' . esc_attr( $r ) . '" aria-pressed="false">' . esc_html( tkx_t_code( $r ) ) . '</button>';
	}
	$html  = '<div class="tkx-monthview" data-tkx-cal data-ym="' . esc_attr( $ym ) . '" data-min="' . esc_attr( tkx_min_date() ) . '" data-home="' . esc_url( home_url( '/' ) ) . '" data-slugs="' . esc_attr( (string) wp_json_encode( $slugs ) ) . '">';
	$html .= '<div class="tkx-monthview-tabrow" role="group" aria-label="Chọn miền">' . $tabs . '</div>';
	$html .= '<div class="tkx-monthview-track"><button type="button" class="tkx-monthview-course" data-step="-1" aria-label="Tháng trước">‹</button><b data-tkx-cal-title>' . esc_html( 'Tháng ' . substr( $ym, 5, 2 ) . '/' . substr( $ym, 0, 4 ) ) . '</b><button type="button" class="tkx-monthview-course" data-step="1" aria-label="Tháng sau"' . ( substr( $today, 0, 7 ) <= $ym ? ' disabled' : '' ) . '>›</button></div>';
	$html .= '<table class="tkx-monthview-g"><thead><tr>';
	foreach ( tkx_weekdays() as $w ) {
		$html .= '<th scope="col">' . esc_html( $w['short'] ) . '</th>';
	}
	$html .= '</tr></thead><tbody data-tkx-cal-body>';

	$first = strtotime( $ym . '-01 12:00:00 UTC' );
	$days  = (int) gmdate( 't', $first );
	$lead  = (int) gmdate( 'N', $first ) - 1;
	$cells = array_fill( 0, $lead, '<td></td>' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$d = $ym . '-' . sprintf( '%02d', $i );
		if ( $d > $today || $d < tkx_min_date() ) {
			$cells[] = '<td class="tkx-can-off"><span>' . $i . '</span></td>';
			continue;
		}
		$cells[] = '<td' . ( $d === $today ? ' class="tkx-can-today"' : '' ) . '><a class="tkx-monthview-digit" href="' . esc_url( tkx_url_date( $d ) ) . '">' . $i . '</a></td>';
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = '<td></td>';
	}
	foreach ( array_chunk( $cells, 7 ) as $row ) {
		$html .= '<tr>' . implode( '', $row ) . '</tr>';
	}
	return $html . '</tbody></table><a class="tkx-monthview-bookrow" data-tkx-cal-book href="' . esc_url( tkx_book_url( 'mb' ) ) . '">Sổ kết quả XSMB ›</a></div>';
}
