<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', xs_url_vietlott() ) );
	foreach ( xs_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], xs_url_vietlott( $game ) );
	}
	return xs_tabs( $items, $current, 'Trò chơi' );
}

function xs_vl_title( array $v ): string {
	return xs_vl_games()[ $v['game'] ]['name'] . ' ' . xs_t_weekday( xs_date_weekday( $v['d'] ) ) . ' ngày ' . xs_t_date( $v['d'] );
}

function xs_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'xs-ball' . ( $small ? ' xs-ball-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' xs-ball-sp" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="xs-balls' . ( $small ? ' xs-balls-sm' : '' ) . '">' . $html . '</div>';
}

function xs_vl_trios( array $nums ): string {
	return '<span class="xs-trios">' . implode( '', array_map( static fn( $n ) => '<span class="xs-trio">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function xs_vl_digits( array $v ): string {
	$html = '<table class="xs-tbl-trio"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="xs-trio-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( xs_res_label( (string) $prize ) ) . '</th><td>' . xs_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function xs_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="xs-keno" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="xs-is-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function xs_vl_facts( array $v ): string {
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
	return '<ul class="xs-facts">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function xs_vl_show( array $v, bool $full ): string {
	if ( xs_vl_is( $v['game'], 'digits' ) ) {
		return xs_vl_digits( $v );
	}
	if ( xs_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? xs_vl_keno( $v ) : xs_vl_balls( $v, true ) ) . xs_vl_facts( $v );
	}
	return xs_vl_balls( $v ) . xs_vl_facts( $v );
}

function xs_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function xs_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = xs_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="xs-is-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="xs-vl-rule">' . esc_html( xs_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( xs_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( xs_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="xs-tbl xs-tbl-vl">' . xs_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function xs_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="xs-scroll">' . xs_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="xs-vl-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="xs-scroll">' . xs_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function xs_vl_clock( string $game ): string {
	$at = xs_vl_next( $game );
	return $at ? '<span class="xs-vl-next">Kỳ tới <b data-xs-countdown="' . $at . '">–</b></span>' : '';
}

function xs_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( xs_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="xs-vl-jp">' . implode( '', $out ) . '</p>' : '';
}

function xs_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? xs_vl_full( $v ) : $v;
	$title = xs_vl_title( $v );
	$live  = $o['live'] ? ' data-xs-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . xs_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="xs-bd xs-bd-vl xs-vl-' . esc_attr( xs_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="xs-bd-head"><h2 class="xs-bd-title">' . xs_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( xs_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="xs-vl-ky" href="' . esc_url( xs_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="xs-vl-body">' . xs_vl_show( $v, $o['full'] ) . xs_vl_money( $v ) . ( $o['full'] ? xs_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="xs-vl-foot">' . xs_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( xs_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( xs_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function xs_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = xs_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? xs_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="xs-grid-2 xs-vls"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function xs_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( xs_vl_games() ) as $game ) {
		if ( xs_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( xs_vl_day( $game, $date ) as $v ) {
				$html .= xs_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="xs-grid-2 xs-vls">' . $html . '</div>';
}

function xs_vl_summary( array $v ): string {
	$g = xs_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . xs_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . xs_t_money( $v['jackpot'] ),
	};
}

function xs_vl_cols( string $game ): array {
	return match ( xs_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function xs_vl_row( array $v ): string {
	$fast  = xs_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = xs_t_weekday( xs_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . xs_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( xs_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( xs_vl_trios( $v['pr']['db'] ?? array() ), xs_vl_trios( $v['pr']['g1'] ?? array() ), xs_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( xs_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( xs_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( xs_vl_balls( $v, true ), '<b class="xs-vl-sum">' . esc_html( xs_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? xs_url_vietlott_ky( $v['game'], $v['ky'] ) : xs_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : xs_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function xs_vl_tally_block( string $game ): string {
	$tally = xs_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="xs-tally' . ( $wide ? ' xs-tally-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="xs-tally-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = xs_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( xs_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return xs_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="xs-card xs-card-tally">' . $html . '</ol><p class="xs-note">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function xs_vl_check_block( string $game ): string {
	$g = xs_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = xs_section( 'Dò vé ' . $g['name'] ) . '<form class="xs-card xs-form xs-vl-check" method="get" action="' . esc_url( xs_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="xs-btn xs-btn-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = xs_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . xs_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( xs_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = xs_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = xs_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( xs_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( xs_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? xs_vl_trios( $v['pr']['db'] ?? array() ) : xs_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="xs-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="xs-alert' . ( $won ? ' xs-is-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? xs_table( 'xs-tbl-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function xs_view_vietlott_hub(): string {
	$copy = xs_copy( 'vietlott_hub' );
	xs_seo_from_copy( $copy, array( 'canonical' => xs_url_vietlott() ) );
	$main  = xs_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] );
	return xs_layout( $main . xs_vl_tabs( '' ) . xs_vl_cards( array_keys( xs_vl_games() ) ) );
}

function xs_view_vietlott( string $game ): string {
	$g      = xs_vl_games()[ $game ];
	$latest = xs_vl_draws( $game, 32 )[0] ?? null;
	$copy   = xs_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . xs_t_date_long( $latest['d'] ) . ': ' . xs_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => xs_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = xs_breadcrumbs( array( array( 'Vietlott', xs_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= xs_page_head( $copy['h1'], $copy['lead'] ) . xs_vl_tabs( $game );
	$main .= $latest ? xs_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : xs_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= xs_vl_check_block( $game ) . xs_vl_tally_block( $game );
	return xs_layout( $main . xs_more_section( 'vietlott', $game, 1, xs_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function xs_view_vietlott_date( string $game, string $date ): string {
	$g            = xs_vl_games()[ $game ];
	$list         = xs_vl_day( $game, $date );
	$copy         = xs_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . xs_t_date( $date ) . '. Lịch quay: ' . xs_lcfirst( xs_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . xs_t_date_long( $date ) . ': ' . xs_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	xs_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? xs_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : xs_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = xs_breadcrumbs( array( array( 'Vietlott', xs_url_vietlott() ), array( $g['name'], xs_url_vietlott( $game ) ), array( xs_t_date( $date ), '' ) ) );
	$main .= xs_page_head( $copy['h1'] );
	if ( ! $list ) {
		return xs_layout( $main . xs_empty( $none, '<p><a class="xs-btn" href="' . esc_url( xs_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= xs_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return xs_layout( $main );
	}
	$main .= xs_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return xs_layout( $main . xs_section( count( $list ) . ' kỳ quay trong ngày' ) . xs_table( 'xs-tbl-hist xs-tbl-vlh', xs_vl_cols( $game ), implode( '', array_map( 'xs_vl_row', $list ) ) ) );
}

function xs_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = xs_vl_games()[ $game ];
	[ $v, $prev, $next ] = xs_vl_draw( $game, $ky );
	$copy                = xs_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . xs_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . xs_t_date_long( $v['d'] ) . ': ' . xs_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	xs_seo_from_copy( $copy, array( 'canonical' => xs_url_vietlott_ky( $game, $ky ) ) );
	$main  = xs_breadcrumbs( array( array( 'Vietlott', xs_url_vietlott() ), array( $g['name'], xs_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= xs_page_head( $copy['h1'] );
	$main .= '<nav class="xs-daynav xs-daynav-page" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( xs_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( xs_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( xs_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return xs_layout( $main . xs_vl_card( $v, array( 'full' => true ) ) );
}
