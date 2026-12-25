<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_num( string $n, string $region, string $prize, string $key = '' ): string {
	$k = '' !== $key ? ' data-k="' . esc_attr( $key ) . '"' : '';
	if ( '' === $n ) {
		return '<span class="smb-figure smb-figure-patience"' . $k . ' style="--d:' . (int) smb_prize_digits( $region, $prize ) . '"><i class="smb-spin" aria-hidden="true"></i><span class="screen-reader-text">Đang chờ kết quả</span></span>';
	}
	return '<span class="smb-figure"' . $k . ' data-n="' . esc_attr( $n ) . '" data-l="' . esc_attr( substr( $n, -2 ) ) . '">' . esc_html( $n ) . '</span>';
}

function smb_res_label( string $prize ): string {
	return 'db' === $prize ? 'Đặc biệt' : smb_prize_label( $prize, false );
}

function smb_chip( string $region, string $text = '' ): string {
	$text = '' !== $text ? $text : smb_t_code( $region );
	return '<span class="smb-badge smb-badge-' . esc_attr( $region ) . '">' . esc_html( $text ) . '</span>';
}

function smb_state_badge( array $draw ): string {
	if ( smb_draw_complete( $draw ) ) {
		return '';
	}
	if ( smb_today() === $draw['d'] && 'before' === smb_region_phase( $draw['region'] ) ) {
		return '<span class="smb-condition smb-condition-patience">Chờ quay ' . esc_html( smb_regions()[ $draw['region'] ]['start'] ) . '</span>';
	}
	return '<span class="smb-condition smb-condition-airing"><i></i>Đang quay</span>';
}

function smb_digit_switch( bool $loto = false ): string {
	return '<div class="smb-chooser' . ( $loto ? ' smb-chooser-lastwo' : '' ) . '" role="group" aria-label="Hiển thị số">'
		. '<button type="button" data-digits="0" aria-pressed="true">Đủ</button>'
		. '<button type="button" data-digits="2" aria-pressed="false">2 số</button>'
		. '<button type="button" data-digits="3" aria-pressed="false">3 số</button>'
		. '</div>';
}

function smb_board( array $draw, array $options = array() ): string {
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
	$complete = smb_draw_complete( $draw );
	if ( ! $complete && 'mb' !== $region ) {
		$full = array();
		foreach ( smb_schedule( $region, smb_date_weekday( (string) $draw['d'] ) ) as $slug ) {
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
		$any = $any || (bool) smb_column_numbers( (array) $c );
	}
	$has_loto = $o['loto'] && $any;
	$h        = in_array( $o['heading'], array( 'h2', 'h3' ), true ) ? $o['heading'] : 'h2';
	$code     = '' !== $single ? ( smb_province( $single )['code'] ?? smb_t_code( $region ) ) : smb_t_code( $region );
	$title    = '' !== $o['title'] ? $o['title'] : $code . ' ' . smb_t_weekday( $draw['w'] ) . ' ngày ' . smb_t_date( $draw['d'] );
	$tabbed   = $has_loto && '' === $single && 'mb' !== $region;
	$href     = '' !== $single ? smb_url_province( $single, $draw['d'] ) : smb_url_region_date( $region, $draw['d'] );
	$classes  = 'smb-slate smb-slate-' . $region . ( $has_loto ? ' smb-slate-loto' : '' ) . ( '' !== $single ? ' smb-slate-single' : '' ) . ( $tabbed ? ' smb-slate-tabs' : '' );

	$html  = '<section' . ( '' !== $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . ' class="' . esc_attr( $classes ) . '"' . ( $o['latest'] ? ' data-latest="1"' : '' ) . ' data-region="' . esc_attr( $region ) . '" data-date="' . esc_attr( $draw['d'] ) . '" data-complete="' . ( $complete ? '1' : '0' ) . '" data-loto="' . ( $o['loto'] ? '1' : '0' ) . '"' . ( '' !== $o['single'] ? ' data-single="' . esc_attr( $o['single'] ) . '"' : '' ) . '>';
	$html .= '<header class="smb-slate-head"><' . $h . ' class="smb-slate-title">' . smb_chip( $region ) . ( $o['link'] ? '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . ( $o['badge'] ? smb_state_badge( $draw ) : '' ) . '</' . $h . '>' . smb_digit_switch() . '</header>';

	$table = 'mb' === $region ? smb_result_mb( (array) reset( $cols ) ) : smb_result_multi( $region, $cols, $draw['d'] );
	if ( '' !== $single && $has_loto ) {
		$html .= '<div class="smb-slate-split">' . $table . smb_loto_grids( (array) reset( $cols ), smb_t_province( $single ), false ) . '</div>';
	} elseif ( $has_loto ) {
		$html .= $table . ( 'mb' === $region ? smb_loto_grids( (array) reset( $cols ), smb_t_province( (string) array_key_first( $cols ) ), true ) : smb_loto_block( $region, $cols ) );
	} else {
		$html .= $table;
	}
	if ( $o['nav'] ) {
		$html .= smb_board_nav( $region, $draw['d'], $single );
	}
	$zoom = '<button type="button" class="smb-expand" data-smb-zoom aria-label="Xem toàn màn hình" title="Xem toàn màn hình"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	return $html . $zoom . '</section>';
}

function smb_prize_th( string $prize ): string {
	return '<tr class="smb-class-' . esc_attr( $prize ) . '"><th scope="row">' . esc_html( smb_res_label( $prize ) ) . '</th>';
}

function smb_prize_nums( array $prizes, string $region, string $prize, int $count, string $col ): string {
	$html = '';
	foreach ( array_pad( array_values( (array) ( $prizes[ $prize ] ?? array() ) ), $count, '' ) as $i => $n ) {
		$html .= smb_num( (string) $n, $region, $prize, $col . '|' . $prize . '|' . $i );
	}
	return $html;
}

function smb_result_mb( array $prizes ): string {
	$grid = array( 'db' => 1, 'g1' => 1, 'g2' => 2, 'g3' => 3, 'g4' => 4, 'g5' => 3, 'g6' => 3, 'g7' => 4 );
	$html = '<table class="smb-figures smb-figures-mb"><caption class="screen-reader-text">Bảng kết quả</caption><colgroup><col class="smb-vertical-p"><col></colgroup><tbody>';
	foreach ( smb_prize_layout( 'mb' ) as $prize => $count ) {
		$html .= smb_prize_th( $prize ) . '<td><div class="smb-mesh" style="--c:' . (int) $grid[ $prize ] . '">' . smb_prize_nums( $prizes, 'mb', $prize, $count, 'mb' ) . '</div></td></tr>';
	}
	return $html . '</tbody></table>';
}

function smb_result_multi( string $region, array $cols, string $date ): string {
	$html  = '<div class="smb-scroller"><table class="smb-figures smb-figures-multi smb-pillars-' . count( $cols ) . '"><caption class="screen-reader-text">Bảng kết quả</caption>';
	$html .= '<colgroup><col class="smb-vertical-p">' . str_repeat( '<col>', count( $cols ) ) . '</colgroup><thead><tr><th scope="col"><span class="screen-reader-text">Giải</span></th>';
	foreach ( array_keys( $cols ) as $slug ) {
		$slug  = (string) $slug;
		$p     = smb_province( $slug );
		$html .= '<th scope="col"><a href="' . esc_url( smb_url_province( $slug, $date ) ) . '" title="' . esc_attr( 'Xổ số ' . smb_t_province( $slug ) ) . '">' . esc_html( smb_t_province( $slug, true ) ) . '</a>' . ( $p ? '<small>' . esc_html( $p['code'] ) . '</small>' : '' ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( smb_prize_layout( $region ) as $prize => $count ) {
		$html .= smb_prize_th( $prize );
		foreach ( $cols as $slug => $prizes ) {
			$html .= '<td><div class="smb-stack">' . smb_prize_nums( (array) $prizes, $region, $prize, $count, (string) $slug ) . '</div></td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

function smb_loto_list( array $prizes ): array {
	$lotos = smb_column_loto( $prizes );
	sort( $lotos, SORT_STRING );
	return array( $lotos, substr( smb_column_special( $prizes ), -2 ) );
}

function smb_loto_cell( array $items, string $special, bool &$marked ): string {
	if ( empty( $items ) ) {
		return '<span class="smb-lotto smb-lotto-blankbox">–</span>';
	}
	$out = array();
	foreach ( $items as $l ) {
		$is     = ! $marked && $l === $special;
		$marked = $marked || $is;
		$out[]  = '<span class="smb-lotto' . ( $is ? ' smb-lotto-db' : '' ) . '" data-l="' . esc_attr( $l ) . '">' . esc_html( $l ) . '</span>';
	}
	return implode( '<span class="smb-lotto-sep">, </span>', $out );
}

function smb_loto_groups( array $lotos, int $pos ): array {
	$groups = array_fill( 0, 10, array() );
	foreach ( $lotos as $l ) {
		$groups[ (int) $l[ $pos ] ][] = $l;
	}
	return $groups;
}

function smb_loto_block( string $region, array $cols ): string {
	$data = array();
	foreach ( $cols as $slug => $prizes ) {
		$data[ (string) $slug ] = smb_loto_list( (array) $prizes );
	}
	$multi = count( $data ) > 1;
	$where = smb_t_region( $region );
	$html  = '<div class="smb-lastwo"><div class="smb-lastwo-rod"><div class="smb-tailnav" role="tablist" aria-label="Bảng lô tô">';
	foreach ( array( 'dau' => 'Đầu', 'duoi' => 'Đuôi' ) as $k => $label ) {
		$html .= '<button type="button" role="tab" data-smb-lt="' . $k . '" aria-selected="' . ( 'dau' === $k ? 'true' : 'false' ) . '">' . $label . ' lô tô ' . esc_html( $where ) . '</button>';
	}
	$html .= '</div>' . smb_digit_switch( true ) . '</div>';

	foreach ( array( 'dau' => 0, 'duoi' => 1 ) as $k => $pos ) {
		$html .= '<div class="smb-scroller" data-lt="' . $k . '" role="tabpanel"' . ( 1 === $pos ? ' hidden' : '' ) . '><table class="smb-pairtab' . ( $multi ? ' smb-pairtab-multi' : '' ) . '"><colgroup><col class="smb-vertical-p">' . str_repeat( '<col>', count( $data ) ) . '</colgroup><thead><tr><th scope="col">' . ( $pos ? 'Đuôi' : 'Đầu' ) . '</th>';
		$groups = array();
		$marks  = array();
		foreach ( $data as $slug => [ $lotos ] ) {
			$html           .= '<th scope="col">' . esc_html( $multi ? smb_t_province( $slug, true ) : 'Lô tô' ) . '</th>';
			$groups[ $slug ] = smb_loto_groups( $lotos, $pos );
			$marks[ $slug ]  = false;
		}
		$html .= '</tr></thead><tbody>';
		for ( $i = 0; $i <= 9; $i++ ) {
			$html .= '<tr><th scope="row">' . $i . '</th>';
			foreach ( $data as $slug => [ , $sp ] ) {
				$html .= '<td>' . smb_loto_cell( $groups[ $slug ][ $i ], $sp, $marks[ $slug ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	return $html . '</div>';
}

function smb_loto_rows( array $groups, string $sp, string $label ): string {
	$marked = false;
	$html   = '<div class="smb-headtail-hdr">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i <= 9; $i++ ) {
		$html .= '<div class="smb-headtail-class"><b>' . $i . '</b><span>' . smb_loto_cell( $groups[ $i ], $sp, $marked ) . '</span></div>';
	}
	return $html;
}

function smb_loto_grids( array $prizes, string $name, bool $open ): string {
	[ $lotos, $sp ] = smb_loto_list( $prizes );
	$html = '';
	foreach ( array( 'Đầu', 'Đuôi' ) as $pos => $label ) {
		$rows  = smb_loto_rows( smb_loto_groups( $lotos, $pos ), $sp, $label . ' lô tô ' . $name );
		$html .= $open ? '<div class="smb-headtail-c">' . $rows . '</div>' : $rows;
	}
	return $open
		? '<div class="smb-lastwo smb-lastwo-unlocked"><div class="smb-headtail smb-headtail-2">' . $html . '</div></div>'
		: '<div class="smb-lastwo smb-lastwo-edge"><div class="smb-headtail smb-headtail-stack">' . $html . '</div></div>';
}

function smb_board_nav( string $region, string $date, string $single = '' ): string {
	if ( '' === $single ) {
		return smb_daynav( $date, smb_date_neighbours( $date ), static fn( string $d ): string => smb_url_region_date( $region, $d ) );
	}
	$prev = '';
	$next = '';
	foreach ( array_column( array_filter( smb_province_draws( $single ), 'smb_draw_complete' ), 'd' ) as $d ) {
		if ( $d > $date ) {
			$next = $d;
		} elseif ( $d < $date ) {
			$prev = $d;
			break;
		}
	}
	return smb_daynav( $date, array( $prev, $next ), static fn( string $d ): string => smb_url_province( $single, $d ) );
}

function smb_date_neighbours( string $date ): array {
	$prev = smb_date_shift( $date, -1 );
	$next = smb_date_shift( $date, 1 );
	return array( $prev >= smb_min_date() ? $prev : '', $next <= smb_today() ? $next : '' );
}

function smb_daynav( string $date, array $around, callable $url, string $class = '' ): string {
	[ $prev, $next ] = $around;
	return '<nav class="smb-datewalk' . $class . '" aria-label="Chọn ngày">'
		. ( '' !== $prev ? '<a rel="prev" href="' . esc_url( $url( $prev ) ) . '">‹ ' . esc_html( smb_t_date( $prev ) ) . '</a>' : '<span></span>' )
		. smb_date_picker( $date, $url( '2000-01-01' ) )
		. ( '' !== $next ? '<a rel="next" href="' . esc_url( $url( $next ) ) . '">' . esc_html( smb_t_date( $next ) ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
}

function smb_date_picker( string $date, string $pattern ): string {
	return '<label class="smb-datefield"><span class="screen-reader-text">Chọn ngày</span><input type="date" value="' . esc_attr( $date ) . '" min="' . esc_attr( smb_min_date() ) . '" max="' . esc_attr( smb_date_shift( smb_today(), 30 ) ) . '" data-smb-date-nav="' . esc_attr( $pattern ) . '"></label>';
}

function smb_calendar( string $ym = '' ): string {
	$today = smb_today();
	$ym    = preg_match( '/^\d{4}-\d{2}$/', $ym ) ? $ym : substr( $today, 0, 7 );
	$slugs = array();
	$tabs  = '<button type="button" data-r="" aria-pressed="true">3 miền</button>';
	foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
		$slugs[ $r ] = smb_regions()[ $r ]['slug'];
		$tabs       .= '<button type="button" data-r="' . esc_attr( $r ) . '" aria-pressed="false">' . esc_html( smb_t_code( $r ) ) . '</button>';
	}
	$html  = '<div class="smb-calendar" data-smb-cal data-ym="' . esc_attr( $ym ) . '" data-min="' . esc_attr( smb_min_date() ) . '" data-home="' . esc_url( home_url( '/' ) ) . '" data-slugs="' . esc_attr( (string) wp_json_encode( $slugs ) ) . '">';
	$html .= '<div class="smb-calendar-switches" role="group" aria-label="Chọn miền">' . $tabs . '</div>';
	$html .= '<div class="smb-calendar-rod"><button type="button" class="smb-calendar-pilot" data-step="-1" aria-label="Tháng trước">‹</button><b data-smb-cal-title>' . esc_html( 'Tháng ' . substr( $ym, 5, 2 ) . '/' . substr( $ym, 0, 4 ) ) . '</b><button type="button" class="smb-calendar-pilot" data-step="1" aria-label="Tháng sau"' . ( substr( $today, 0, 7 ) <= $ym ? ' disabled' : '' ) . '>›</button></div>';
	$html .= '<table class="smb-calendar-g"><thead><tr>';
	foreach ( smb_weekdays() as $w ) {
		$html .= '<th scope="col">' . esc_html( $w['short'] ) . '</th>';
	}
	$html .= '</tr></thead><tbody data-smb-cal-body>';

	$first = strtotime( $ym . '-01 12:00:00 UTC' );
	$days  = (int) gmdate( 't', $first );
	$lead  = (int) gmdate( 'N', $first ) - 1;
	$cells = array_fill( 0, $lead, '<td></td>' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$d = $ym . '-' . sprintf( '%02d', $i );
		if ( $d > $today || $d < smb_min_date() ) {
			$cells[] = '<td class="smb-has-off"><span>' . $i . '</span></td>';
			continue;
		}
		$cells[] = '<td' . ( $d === $today ? ' class="smb-has-today"' : '' ) . '><a class="smb-calendar-figure" href="' . esc_url( smb_url_date( $d ) ) . '">' . $i . '</a></td>';
	}
	while ( count( $cells ) % 7 ) {
		$cells[] = '<td></td>';
	}
	foreach ( array_chunk( $cells, 7 ) as $row ) {
		$html .= '<tr>' . implode( '', $row ) . '</tr>';
	}
	return $html . '</tbody></table><a class="smb-calendar-source" data-smb-cal-book href="' . esc_url( smb_book_url( 'mb' ) ) . '">Sổ kết quả XSMB ›</a></div>';
}
