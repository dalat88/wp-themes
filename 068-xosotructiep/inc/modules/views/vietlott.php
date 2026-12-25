<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', xtt_url_vietlott() ) );
	foreach ( xtt_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], xtt_url_vietlott( $game ) );
	}
	return xtt_tabs( $items, $current, 'Trò chơi' );
}

function xtt_vl_title( array $v ): string {
	return xtt_vl_games()[ $v['game'] ]['name'] . ' ' . xtt_t_weekday( xtt_date_weekday( $v['d'] ) ) . ' ngày ' . xtt_t_date( $v['d'] );
}

function xtt_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'xtt-orb' . ( $small ? ' xtt-orb-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' xtt-orb-headprizes" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="xtt-spheres' . ( $small ? ' xtt-spheres-sm' : '' ) . '">' . $html . '</div>';
}

function xtt_vl_trios( array $nums ): string {
	return '<span class="xtt-threes">' . implode( '', array_map( static fn( $n ) => '<span class="xtt-triple">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function xtt_vl_digits( array $v ): string {
	$html = '<table class="xtt-datagrid-triple"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="xtt-triple-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( xtt_res_label( (string) $prize ) ) . '</th><td>' . xtt_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function xtt_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="xtt-kenoplate" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="xtt-can-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function xtt_vl_facts( array $v ): string {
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
	return '<ul class="xtt-findings">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function xtt_vl_show( array $v, bool $full ): string {
	if ( xtt_vl_is( $v['game'], 'digits' ) ) {
		return xtt_vl_digits( $v );
	}
	if ( xtt_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? xtt_vl_keno( $v ) : xtt_vl_balls( $v, true ) ) . xtt_vl_facts( $v );
	}
	return xtt_vl_balls( $v ) . xtt_vl_facts( $v );
}

function xtt_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function xtt_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = xtt_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="xtt-can-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="xtt-statelot-rule">' . esc_html( xtt_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( xtt_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( xtt_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="xtt-datagrid xtt-datagrid-statelot">' . xtt_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function xtt_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="xtt-swipe">' . xtt_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="xtt-statelot-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="xtt-swipe">' . xtt_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function xtt_vl_clock( string $game ): string {
	$at = xtt_vl_next( $game );
	return $at ? '<span class="xtt-statelot-next">Kỳ tới <b data-xtt-countdown="' . $at . '">–</b></span>' : '';
}

function xtt_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( xtt_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="xtt-statelot-jp">' . implode( '', $out ) . '</p>' : '';
}

function xtt_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? xtt_vl_full( $v ) : $v;
	$title = xtt_vl_title( $v );
	$live  = $o['live'] ? ' data-xtt-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . xtt_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="xtt-draw xtt-draw-vl xtt-statelot-' . esc_attr( xtt_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="xtt-draw-head"><h2 class="xtt-draw-title">' . xtt_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( xtt_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="xtt-statelot-ky" href="' . esc_url( xtt_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="xtt-statelot-body">' . xtt_vl_show( $v, $o['full'] ) . xtt_vl_money( $v ) . ( $o['full'] ? xtt_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="xtt-statelot-foot">' . xtt_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( xtt_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( xtt_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function xtt_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = xtt_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? xtt_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="xtt-mosaic-2 xtt-numbergames"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function xtt_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( xtt_vl_games() ) as $game ) {
		if ( xtt_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( xtt_vl_day( $game, $date ) as $v ) {
				$html .= xtt_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="xtt-mosaic-2 xtt-numbergames">' . $html . '</div>';
}

function xtt_vl_summary( array $v ): string {
	$g = xtt_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . xtt_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . xtt_t_money( $v['jackpot'] ),
	};
}

function xtt_vl_cols( string $game ): array {
	return match ( xtt_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function xtt_vl_row( array $v ): string {
	$fast  = xtt_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = xtt_t_weekday( xtt_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . xtt_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( xtt_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( xtt_vl_trios( $v['pr']['db'] ?? array() ), xtt_vl_trios( $v['pr']['g1'] ?? array() ), xtt_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( xtt_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( xtt_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( xtt_vl_balls( $v, true ), '<b class="xtt-statelot-sum">' . esc_html( xtt_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? xtt_url_vietlott_ky( $v['game'], $v['ky'] ) : xtt_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : xtt_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function xtt_vl_tally_block( string $game ): string {
	$tally = xtt_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="xtt-frequency' . ( $wide ? ' xtt-frequency-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="xtt-frequency-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = xtt_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( xtt_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return xtt_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="xtt-tile xtt-tile-frequency">' . $html . '</ol><p class="xtt-annotation">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function xtt_vl_check_block( string $game ): string {
	$g = xtt_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = xtt_section( 'Dò vé ' . $g['name'] ) . '<form class="xtt-tile xtt-inputs xtt-statelot-check" method="get" action="' . esc_url( xtt_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="xtt-push xtt-push-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = xtt_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . xtt_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( xtt_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = xtt_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = xtt_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( xtt_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( xtt_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? xtt_vl_trios( $v['pr']['db'] ?? array() ) : xtt_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="xtt-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="xtt-flare' . ( $won ? ' xtt-can-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? xtt_table( 'xtt-datagrid-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function xtt_view_vietlott_hub(): string {
	$copy = xtt_copy( 'vietlott_hub' );
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url_vietlott() ) );
	$main  = xtt_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] );
	return xtt_layout( $main . xtt_vl_tabs( '' ) . xtt_vl_cards( array_keys( xtt_vl_games() ) ) );
}

function xtt_view_vietlott( string $game ): string {
	$g      = xtt_vl_games()[ $game ];
	$latest = xtt_vl_draws( $game, 32 )[0] ?? null;
	$copy   = xtt_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . xtt_t_date_long( $latest['d'] ) . ': ' . xtt_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => xtt_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = xtt_breadcrumbs( array( array( 'Vietlott', xtt_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= xtt_page_head( $copy['h1'], $copy['lead'] ) . xtt_vl_tabs( $game );
	$main .= $latest ? xtt_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : xtt_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= xtt_vl_check_block( $game ) . xtt_vl_tally_block( $game );
	return xtt_layout( $main . xtt_more_section( 'vietlott', $game, 1, xtt_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function xtt_view_vietlott_date( string $game, string $date ): string {
	$g            = xtt_vl_games()[ $game ];
	$list         = xtt_vl_day( $game, $date );
	$copy         = xtt_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . xtt_t_date( $date ) . '. Lịch quay: ' . xtt_lcfirst( xtt_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . xtt_t_date_long( $date ) . ': ' . xtt_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	xtt_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? xtt_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : xtt_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = xtt_breadcrumbs( array( array( 'Vietlott', xtt_url_vietlott() ), array( $g['name'], xtt_url_vietlott( $game ) ), array( xtt_t_date( $date ), '' ) ) );
	$main .= xtt_page_head( $copy['h1'] );
	if ( ! $list ) {
		return xtt_layout( $main . xtt_empty( $none, '<p><a class="xtt-push" href="' . esc_url( xtt_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= xtt_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return xtt_layout( $main );
	}
	$main .= xtt_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return xtt_layout( $main . xtt_section( count( $list ) . ' kỳ quay trong ngày' ) . xtt_table( 'xtt-datagrid-hist xtt-datagrid-vlh', xtt_vl_cols( $game ), implode( '', array_map( 'xtt_vl_row', $list ) ) ) );
}

function xtt_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = xtt_vl_games()[ $game ];
	[ $v, $prev, $next ] = xtt_vl_draw( $game, $ky );
	$copy                = xtt_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . xtt_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . xtt_t_date_long( $v['d'] ) . ': ' . xtt_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	xtt_seo_from_copy( $copy, array( 'canonical' => xtt_url_vietlott_ky( $game, $ky ) ) );
	$main  = xtt_breadcrumbs( array( array( 'Vietlott', xtt_url_vietlott() ), array( $g['name'], xtt_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= xtt_page_head( $copy['h1'] );
	$main .= '<nav class="xtt-dayshift xtt-dayshift-document" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( xtt_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( xtt_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( xtt_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return xtt_layout( $main . xtt_vl_card( $v, array( 'full' => true ) ) );
}
