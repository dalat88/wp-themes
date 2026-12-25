<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', dvs_url_vietlott() ) );
	foreach ( dvs_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], dvs_url_vietlott( $game ) );
	}
	return dvs_tabs( $items, $current, 'Trò chơi' );
}

function dvs_vl_title( array $v ): string {
	return dvs_vl_games()[ $v['game'] ]['name'] . ' ' . dvs_t_weekday( dvs_date_weekday( $v['d'] ) ) . ' ngày ' . dvs_t_date( $v['d'] );
}

function dvs_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'dvs-marble' . ( $small ? ' dvs-marble-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' dvs-marble-firstprizes" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="dvs-drops' . ( $small ? ' dvs-drops-sm' : '' ) . '">' . $html . '</div>';
}

function dvs_vl_trios( array $nums ): string {
	return '<span class="dvs-digitsets">' . implode( '', array_map( static fn( $n ) => '<span class="dvs-triple">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function dvs_vl_digits( array $v ): string {
	$html = '<table class="dvs-chart-triple"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="dvs-triple-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( dvs_res_label( (string) $prize ) ) . '</th><td>' . dvs_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function dvs_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="dvs-kenoplate" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="dvs-can-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function dvs_vl_facts( array $v ): string {
	$facts = array();
	if ( $v['stats'] ) {
		foreach ( array( 'even' => 'Chẵn', 'odd' => 'Lẻ', 'big' => 'Lớn', 'small' => 'Nhỏ' ) as $k => $label ) {
			$facts[] = array( $label, (string) ( $v['stats'][ $k ] ?? 0 ) );
		}
	} elseif ( $v['total'] ) {
		$facts = array( array( 'Tổng', (string) $v['total'] ), array( 'Cỡ', $v['size'] ) );
	}
	if ( ! $facts ) {
		return '';
	}
	return '<ul class="dvs-traits">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function dvs_vl_show( array $v, bool $full ): string {
	if ( dvs_vl_is( $v['game'], 'digits' ) ) {
		return dvs_vl_digits( $v );
	}
	if ( dvs_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? dvs_vl_keno( $v ) : dvs_vl_balls( $v, true ) ) . dvs_vl_facts( $v );
	}
	return dvs_vl_balls( $v ) . dvs_vl_facts( $v );
}

function dvs_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function dvs_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = dvs_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="dvs-can-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="dvs-vlott-rule">' . esc_html( dvs_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( dvs_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( dvs_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="dvs-chart dvs-chart-vlott">' . dvs_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function dvs_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="dvs-scroller">' . dvs_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="dvs-vlott-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="dvs-scroller">' . dvs_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function dvs_vl_clock( string $game ): string {
	$at = dvs_vl_next( $game );
	return $at ? '<span class="dvs-vlott-next">Kỳ tới <b data-dvs-countdown="' . $at . '">–</b></span>' : '';
}

function dvs_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( dvs_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="dvs-vlott-jp">' . implode( '', $out ) . '</p>' : '';
}

function dvs_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? dvs_vl_full( $v ) : $v;
	$title = dvs_vl_title( $v );
	$live  = $o['live'] ? ' data-dvs-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . dvs_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="dvs-tablet dvs-tablet-vl dvs-vlott-' . esc_attr( dvs_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="dvs-tablet-head"><h2 class="dvs-tablet-title">' . dvs_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( dvs_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="dvs-vlott-ky" href="' . esc_url( dvs_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="dvs-vlott-body">' . dvs_vl_show( $v, $o['full'] ) . dvs_vl_money( $v ) . ( $o['full'] ? dvs_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="dvs-vlott-foot">' . dvs_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( dvs_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( dvs_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function dvs_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = dvs_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? dvs_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="dvs-lattice-2 dvs-statelots"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function dvs_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( dvs_vl_games() ) as $game ) {
		if ( dvs_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( dvs_vl_day( $game, $date ) as $v ) {
				$html .= dvs_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="dvs-lattice-2 dvs-statelots">' . $html . '</div>';
}

function dvs_vl_summary( array $v ): string {
	$g = dvs_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . dvs_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . dvs_t_money( $v['jackpot'] ),
	};
}

function dvs_vl_cols( string $game ): array {
	return match ( dvs_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function dvs_vl_row( array $v ): string {
	$fast  = dvs_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = dvs_t_weekday( dvs_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . dvs_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( dvs_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( dvs_vl_trios( $v['pr']['db'] ?? array() ), dvs_vl_trios( $v['pr']['g1'] ?? array() ), dvs_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( dvs_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( dvs_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( dvs_vl_balls( $v, true ), '<b class="dvs-vlott-sum">' . esc_html( dvs_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? dvs_url_vietlott_ky( $v['game'], $v['ky'] ) : dvs_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : dvs_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function dvs_vl_tally_block( string $game ): string {
	$tally = dvs_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="dvs-tallies' . ( $wide ? ' dvs-tallies-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="dvs-tallies-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = dvs_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( dvs_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return dvs_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="dvs-slab dvs-slab-tallies">' . $html . '</ol><p class="dvs-footnote">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function dvs_vl_check_block( string $game ): string {
	$g = dvs_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = dvs_section( 'Dò vé ' . $g['name'] ) . '<form class="dvs-slab dvs-fillin dvs-vlott-check" method="get" action="' . esc_url( dvs_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="dvs-press dvs-press-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = dvs_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . dvs_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( dvs_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = dvs_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = dvs_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( dvs_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( dvs_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? dvs_vl_trios( $v['pr']['db'] ?? array() ) : dvs_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="dvs-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="dvs-warning' . ( $won ? ' dvs-can-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? dvs_table( 'dvs-chart-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function dvs_view_vietlott_hub(): string {
	$copy = dvs_copy( 'vietlott_hub' );
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_url_vietlott() ) );
	$main  = dvs_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] );
	return dvs_layout( $main . dvs_vl_tabs( '' ) . dvs_vl_cards( array_keys( dvs_vl_games() ) ) );
}

function dvs_view_vietlott( string $game ): string {
	$g      = dvs_vl_games()[ $game ];
	$latest = dvs_vl_draws( $game, 32 )[0] ?? null;
	$copy   = dvs_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . dvs_t_date_long( $latest['d'] ) . ': ' . dvs_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => dvs_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = dvs_breadcrumbs( array( array( 'Vietlott', dvs_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= dvs_page_head( $copy['h1'], $copy['lead'] ) . dvs_vl_tabs( $game );
	$main .= $latest ? dvs_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : dvs_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= dvs_vl_check_block( $game ) . dvs_vl_tally_block( $game );
	return dvs_layout( $main . dvs_more_section( 'vietlott', $game, 1, dvs_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function dvs_view_vietlott_date( string $game, string $date ): string {
	$g            = dvs_vl_games()[ $game ];
	$list         = dvs_vl_day( $game, $date );
	$copy         = dvs_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . dvs_t_date( $date ) . '. Lịch quay: ' . dvs_lcfirst( dvs_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . dvs_t_date_long( $date ) . ': ' . dvs_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	dvs_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? dvs_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : dvs_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = dvs_breadcrumbs( array( array( 'Vietlott', dvs_url_vietlott() ), array( $g['name'], dvs_url_vietlott( $game ) ), array( dvs_t_date( $date ), '' ) ) );
	$main .= dvs_page_head( $copy['h1'] );
	if ( ! $list ) {
		return dvs_layout( $main . dvs_empty( $none, '<p><a class="dvs-press" href="' . esc_url( dvs_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= dvs_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return dvs_layout( $main );
	}
	$main .= dvs_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return dvs_layout( $main . dvs_section( count( $list ) . ' kỳ quay trong ngày' ) . dvs_table( 'dvs-chart-hist dvs-chart-vlh', dvs_vl_cols( $game ), implode( '', array_map( 'dvs_vl_row', $list ) ) ) );
}

function dvs_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = dvs_vl_games()[ $game ];
	[ $v, $prev, $next ] = dvs_vl_draw( $game, $ky );
	$copy                = dvs_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . dvs_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . dvs_t_date_long( $v['d'] ) . ': ' . dvs_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	dvs_seo_from_copy( $copy, array( 'canonical' => dvs_url_vietlott_ky( $game, $ky ) ) );
	$main  = dvs_breadcrumbs( array( array( 'Vietlott', dvs_url_vietlott() ), array( $g['name'], dvs_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= dvs_page_head( $copy['h1'] );
	$main .= '<nav class="dvs-datestep dvs-datestep-leaf" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( dvs_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( dvs_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( dvs_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return dvs_layout( $main . dvs_vl_card( $v, array( 'full' => true ) ) );
}
