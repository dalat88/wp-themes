<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_num( string $n, string $region, string $prize, string $key = '' ): string {
	$k = '' !== $key ? ' data-k="' . esc_attr( $key ) . '"' : '';
	if ( '' === $n ) {
		return '<span class="kqx-cipher kqx-cipher-delaying"' . $k . ' style="--d:' . (int) kqx_prize_digits( $region, $prize ) . '"><i class="kqx-spin" aria-hidden="true"></i><span class="screen-reader-text">Đang chờ kết quả</span></span>';
	}
	return '<span class="kqx-cipher"' . $k . ' data-n="' . esc_attr( $n ) . '" data-l="' . esc_attr( substr( $n, -2 ) ) . '">' . esc_html( $n ) . '</span>';
}

function kqx_res_label( string $prize ): string {
	return 'db' === $prize ? 'Đặc biệt' : kqx_prize_label( $prize, false );
}

function kqx_chip( string $region, string $text = '' ): string {
	$text = '' !== $text ? $text : kqx_t_code( $region );
	return '<span class="kqx-badge kqx-badge-' . esc_attr( $region ) . '">' . esc_html( $text ) . '</span>';
}

function kqx_state_badge( array $draw ): string {
	if ( kqx_draw_complete( $draw ) ) {
		return '';
	}
	if ( kqx_today() === $draw['d'] && 'before' === kqx_region_phase( $draw['region'] ) ) {
		return '<span class="kqx-standing kqx-standing-delaying">Chờ quay ' . esc_html( kqx_regions()[ $draw['region'] ]['start'] ) . '</span>';
	}
	return '<span class="kqx-standing kqx-standing-playing"><i></i>Đang quay</span>';
}

function kqx_digit_switch( bool $loto = false ): string {
	return '<div class="kqx-toggler' . ( $loto ? ' kqx-toggler-tails' : '' ) . '" role="group" aria-label="Hiển thị số">'
		. '<button type="button" data-digits="0" aria-pressed="true">Đủ</button>'
		. '<button type="button" data-digits="2" aria-pressed="false">2 số</button>'
		. '<button type="button" data-digits="3" aria-pressed="false">3 số</button>'
		. '</div>';
}

function kqx_board( array $draw, array $options = array() ): string {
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
	$complete = kqx_draw_complete( $draw );
	if ( ! $complete && 'mb' !== $region ) {
		$full = array();
		foreach ( kqx_schedule( $region, kqx_date_weekday( (string) $draw['d'] ) ) as $slug ) {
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
		$any = $any || (bool) kqx_column_numbers( (array) $c );
	}
	$has_loto = $o['loto'] && $any;
	$h        = in_array( $o['heading'], array( 'h2', 'h3' ), true ) ? $o['heading'] : 'h2';
	$code     = '' !== $single ? ( kqx_province( $single )['code'] ?? kqx_t_code( $region ) ) : kqx_t_code( $region );
	$title    = '' !== $o['title'] ? $o['title'] : $code . ' ' . kqx_t_weekday( $draw['w'] ) . ' ngày ' . kqx_t_date( $draw['d'] );
	$tabbed   = $has_loto && '' === $single && 'mb' !== $region;
	$href     = '' !== $single ? kqx_url_province( $single, $draw['d'] ) : kqx_url_region_date( $region, $draw['d'] );
	$classes  = 'kqx-slate kqx-slate-' . $region . ( $has_loto ? ' kqx-slate-loto' : '' ) . ( '' !== $single ? ' kqx-slate-single' : '' ) . ( $tabbed ? ' kqx-slate-tabs' : '' );

	$html  = '<section' . ( '' !== $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . ' class="' . esc_attr( $classes ) . '"' . ( $o['latest'] ? ' data-latest="1"' : '' ) . ' data-region="' . esc_attr( $region ) . '" data-date="' . esc_attr( $draw['d'] ) . '" data-complete="' . ( $complete ? '1' : '0' ) . '" data-loto="' . ( $o['loto'] ? '1' : '0' ) . '"' . ( '' !== $o['single'] ? ' data-single="' . esc_attr( $o['single'] ) . '"' : '' ) . '>';
	$html .= '<header class="kqx-slate-head"><' . $h . ' class="kqx-slate-title">' . kqx_chip( $region ) . ( $o['link'] ? '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . ( $o['badge'] ? kqx_state_badge( $draw ) : '' ) . '</' . $h . '>' . kqx_digit_switch() . '</header>';

	$table = 'mb' === $region ? kqx_result_mb( (array) reset( $cols ) ) : kqx_result_multi( $region, $cols, $draw['d'] );
	if ( '' !== $single && $has_loto ) {
		$html .= '<div class="kqx-slate-split">' . $table . kqx_loto_grids( (array) reset( $cols ), kqx_t_province( $single ), false ) . '</div>';
	} elseif ( $has_loto ) {
		$html .= $table . ( 'mb' === $region ? kqx_loto_grids( (array) reset( $cols ), kqx_t_province( (string) array_key_first( $cols ) ), true ) : kqx_loto_block( $region, $cols ) );
	} else {
		$html .= $table;
	}
	if ( $o['nav'] ) {
		$html .= kqx_board_nav( $region, $draw['d'], $single );
	}
	$zoom = '<button type="button" class="kqx-scaleup" data-kqx-zoom aria-label="Xem toàn màn hình" title="Xem toàn màn hình"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	return $html . $zoom . '</section>';
}

function kqx_prize_th( string $prize ): string {
	return '<tr class="kqx-level-' . esc_attr( $prize ) . '"><th scope="row">' . esc_html( kqx_res_label( $prize ) ) . '</th>';
}

function kqx_prize_nums( array $prizes, string $region, string $prize, int $count, string $col ): string {
	$html = '';
	foreach ( array_pad( array_values( (array) ( $prizes[ $prize ] ?? array() ) ), $count, '' ) as $i => $n ) {
		$html .= kqx_num( (string) $n, $region, $prize, $col . '|' . $prize . '|' . $i );
	}
	return $html;
}

function kqx_result_mb( array $prizes ): string {
	$grid = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$html = '<table class="kqx-figures kqx-figures-mb"><caption class="screen-reader-text">Bảng kết quả</caption><colgroup><col class="kqx-column-p"><col></colgroup><tbody>';
	foreach ( kqx_prize_layout( 'mb' ) as $prize => $count ) {
		$html .= kqx_prize_th( $prize ) . '<td><div class="kqx-mosaic" style="--c:' . (int) $grid[ $prize ] . '">' . kqx_prize_nums( $prizes, 'mb', $prize, $count, 'mb' ) . '</div></td></tr>';
	}
	return $html . '</tbody></table>';
}

function kqx_result_multi( string $region, array $cols, string $date ): string {
	$html  = '<div class="kqx-glide"><table class="kqx-figures kqx-figures-multi kqx-lanes-' . count( $cols ) . '"><caption class="screen-reader-text">Bảng kết quả</caption>';
	$html .= '<colgroup><col class="kqx-column-p">' . str_repeat( '<col>', count( $cols ) ) . '</colgroup><thead><tr><th scope="col"><span class="screen-reader-text">Giải</span></th>';
	foreach ( array_keys( $cols ) as $slug ) {
		$slug  = (string) $slug;
		$p     = kqx_province( $slug );
		$html .= '<th scope="col"><a href="' . esc_url( kqx_url_province( $slug, $date ) ) . '" title="' . esc_attr( 'Xổ số ' . kqx_t_province( $slug ) ) . '">' . esc_html( kqx_t_province( $slug, true ) ) . '</a>' . ( $p ? '<small>' . esc_html( $p['code'] ) . '</small>' : '' ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( kqx_prize_layout( $region ) as $prize => $count ) {
		$html .= kqx_prize_th( $prize );
		foreach ( $cols as $slug => $prizes ) {
			$html .= '<td><div class="kqx-stack">' . kqx_prize_nums( (array) $prizes, $region, $prize, $count, (string) $slug ) . '</div></td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function kqx_loto_list( array $prizes ): array {
	$lotos = kqx_column_loto( $prizes );
	sort( $lotos, SORT_STRING );
	return array( $lotos, substr( kqx_column_special( $prizes ), -2 ) );
}

function kqx_loto_cell( array $items, string $special, bool &$marked ): string {
	if ( empty( $items ) ) {
		return '<span class="kqx-lotto kqx-lotto-zero">–</span>';
	}
	$out = array();
	foreach ( $items as $l ) {
		$is     = ! $marked && $l === $special;
		$marked = $marked || $is;
		$out[]  = '<span class="kqx-lotto' . ( $is ? ' kqx-lotto-db' : '' ) . '" data-l="' . esc_attr( $l ) . '">' . esc_html( $l ) . '</span>';
	}
	return implode( '<span class="kqx-lotto-sep">, </span>', $out );
}

function kqx_loto_groups( array $lotos, int $pos ): array {
	$groups = array_fill( 0, 10, array() );
	foreach ( $lotos as $l ) {
		$groups[ (int) $l[ $pos ] ][] = $l;
	}
	return $groups;
}

function kqx_loto_block( string $region, array $cols ): string {
	$data = array();
	foreach ( $cols as $slug => $prizes ) {
		$data[ (string) $slug ] = kqx_loto_list( (array) $prizes );
	}
	$multi = count( $data ) > 1;
	$where = kqx_t_region( $region );
	$html  = '<div class="kqx-tails"><div class="kqx-tails-plank"><div class="kqx-endnav" role="tablist" aria-label="Bảng lô tô">';
	foreach ( array( 'dau' => 'Đầu', 'duoi' => 'Đuôi' ) as $k => $label ) {
		$html .= '<button type="button" role="tab" data-kqx-lt="' . $k . '" aria-selected="' . ( 'dau' === $k ? 'true' : 'false' ) . '">' . $label . ' lô tô ' . esc_html( $where ) . '</button>';
	}
	$html .= '</div>' . kqx_digit_switch( true ) . '</div>';

	foreach ( array( 'dau' => 0, 'duoi' => 1 ) as $k => $pos ) {
		$html .= '<div class="kqx-glide" data-lt="' . $k . '" role="tabpanel"' . ( 1 === $pos ? ' hidden' : '' ) . '><table class="kqx-couptab' . ( $multi ? ' kqx-couptab-multi' : '' ) . '"><colgroup><col class="kqx-column-p">' . str_repeat( '<col>', count( $data ) ) . '</colgroup><thead><tr><th scope="col">' . ( $pos ? 'Đuôi' : 'Đầu' ) . '</th>';
		$groups = array();
		$marks  = array();
		foreach ( $data as $slug => [ $lotos ] ) {
			$html           .= '<th scope="col">' . esc_html( $multi ? kqx_t_province( $slug, true ) : 'Lô tô' ) . '</th>';
			$groups[ $slug ] = kqx_loto_groups( $lotos, $pos );
			$marks[ $slug ]  = false;
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i <= 9; $i++ ) {
			$html .= '<tr><th scope="row">' . $i . '</th>';
			foreach ( $data as $slug => [ , $sp ] ) {
				$html .= '<td>' . kqx_loto_cell( $groups[ $slug ][ $i ], $sp, $marks[ $slug ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	return $html . '</div>';
}

function kqx_loto_rows( array $groups, string $sp, string $label ): string {
	$marked = false;
	$html   = '<div class="kqx-twingrid-hdg">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<div class="kqx-twingrid-level"><b>' . $i . '</b><span>' . kqx_loto_cell( $groups[ $i ], $sp, $marked ) . '</span></div>';
	}
	return $html;
}

function kqx_loto_grids( array $prizes, string $name, bool $open ): string {
	[ $lotos, $sp ] = kqx_loto_list( $prizes );
	$html = '';
	foreach ( array( 'Đầu', 'Đuôi' ) as $pos => $label ) {
		$rows  = kqx_loto_rows( kqx_loto_groups( $lotos, $pos ), $sp, $label . ' lô tô ' . $name );
		$html .= $open ? '<div class="kqx-twingrid-c">' . $rows . '</div>' : $rows;
	}
	return $open
		? '<div class="kqx-tails kqx-tails-unlocked"><div class="kqx-twingrid kqx-twingrid-2">' . $html . '</div></div>'
		: '<div class="kqx-tails kqx-tails-edge"><div class="kqx-twingrid kqx-twingrid-stack">' . $html . '</div></div>';
}

function kqx_board_nav( string $region, string $date, string $single = '' ): string {
	if ( '' === $single ) {
		return kqx_daynav( $date, kqx_date_neighbours( $date ), static fn( string $d ): string => kqx_url_region_date( $region, $d ) );
	}
	$prev = '';
	$next = '';
	foreach ( array_column( array_filter( kqx_province_draws( $single ), 'kqx_draw_complete' ), 'd' ) as $d ) {
		if ( $d > $date ) {
			$next = $d;
		} elseif ( $d < $date ) {
			$prev = $d;
			break;
		}
	}
	return kqx_daynav( $date, array( $prev, $next ), static fn( string $d ): string => kqx_url_province( $single, $d ) );
}

function kqx_date_neighbours( string $date ): array {
	$prev = kqx_date_shift( $date, -1 );
	$next = kqx_date_shift( $date, 1 );
	return array( $prev >= kqx_min_date() ? $prev : '', $next <= kqx_today() ? $next : '' );
}

function kqx_daynav( string $date, array $around, callable $url, string $class = '' ): string {
	[ $prev, $next ] = $around;
	return '<nav class="kqx-dayturn' . $class . '" aria-label="Chọn ngày">'
		. ( '' !== $prev ? '<a rel="prev" href="' . esc_url( $url( $prev ) ) . '">‹ ' . esc_html( kqx_t_date( $prev ) ) . '</a>' : '<span></span>' )
		. kqx_date_picker( $date, $url( '2000-01-01' ) )
		. ( '' !== $next ? '<a rel="next" href="' . esc_url( $url( $next ) ) . '">' . esc_html( kqx_t_date( $next ) ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
}

function kqx_date_picker( string $date, string $pattern ): string {
	return '<label class="kqx-whenpick"><span class="screen-reader-text">Chọn ngày</span><input type="date" value="' . esc_attr( $date ) . '" min="' . esc_attr( kqx_min_date() ) . '" max="' . esc_attr( kqx_date_shift( kqx_today(), 30 ) ) . '" data-kqx-date-nav="' . esc_attr( $pattern ) . '"></label>';
}

function kqx_calendar( string $ym = '' ): string {
	$today = kqx_today();
	$ym    = preg_match( '/^\d{4}-\d{2}$/', $ym ) ? $ym : substr( $today, 0, 7 );
	$slugs = array();
	$tabs  = '<button type="button" data-r="" aria-pressed="true">3 miền</button>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$slugs[ $r ] = kqx_regions()[ $r ]['slug'];
		$tabs       .= '<button type="button" data-r="' . esc_attr( $r ) . '" aria-pressed="false">' . esc_html( kqx_t_code( $r ) ) . '</button>';
	}
	$html  = '<div class="kqx-calendar" data-kqx-cal data-ym="' . esc_attr( $ym ) . '" data-min="' . esc_attr( kqx_min_date() ) . '" data-home="' . esc_url( home_url( '/' ) ) . '" data-slugs="' . esc_attr( (string) wp_json_encode( $slugs ) ) . '">';
	$html .= '<div class="kqx-calendar-segments" role="group" aria-label="Chọn miền">' . $tabs . '</div>';
	$html .= '<div class="kqx-calendar-plank"><button type="button" class="kqx-calendar-course" data-step="-1" aria-label="Tháng trước">‹</button><b data-kqx-cal-title>' . esc_html( 'Tháng ' . substr( $ym, 5, 2 ) . '/' . substr( $ym, 0, 4 ) ) . '</b><button type="button" class="kqx-calendar-course" data-step="1" aria-label="Tháng sau"' . ( substr( $today, 0, 7 ) <= $ym ? ' disabled' : '' ) . '>›</button></div>';
	$html .= '<table class="kqx-calendar-g"><thead><tr>';
	foreach ( kqx_weekdays() as $w ) {
		$html .= '<th scope="col">' . esc_html( $w['short'] ) . '</th>';
	}
	$html .= '</tr></thead><tbody data-kqx-cal-body>';

	$first = strtotime( $ym . '-01 12:00:00 UTC' );
	$days  = (int) gmdate( 't', $first );
	$lead  = (int) gmdate( 'N', $first ) - 1;
	$cells = array_fill( 0, $lead, '<td></td>' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$d = $ym . '-' . sprintf( '%02d', $i );
		if ( $d > $today || $d < kqx_min_date() ) {
			$cells[] = '<td class="kqx-so-off"><span>' . $i . '</span></td>';
			continue;
		}
		$cells[] = '<td' . ( $d === $today ? ' class="kqx-so-today"' : '' ) . '><a class="kqx-calendar-cipher" href="' . esc_url( kqx_url_date( $d ) ) . '">' . $i . '</a></td>';
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = '<td></td>';
	}
	foreach ( array_chunk( $cells, 7 ) as $row ) {
		$html .= '<tr>' . implode( '', $row ) . '</tr>';
	}
	return $html . '</tbody></table><a class="kqx-calendar-bookcell" data-kqx-cal-book href="' . esc_url( kqx_book_url( 'mb' ) ) . '">Sổ kết quả XSMB ›</a></div>';
}
