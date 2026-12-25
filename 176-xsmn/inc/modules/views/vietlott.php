<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', smn_url_vietlott() ) );
	foreach ( smn_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], smn_url_vietlott( $game ) );
	}
	return smn_tabs( $items, $current, 'Trò chơi' );
}

function smn_vl_title( array $v ): string {
	return smn_vl_games()[ $v['game'] ]['name'] . ' ' . smn_t_weekday( smn_date_weekday( $v['d'] ) ) . ' ngày ' . smn_t_date( $v['d'] );
}

function smn_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'smn-globe' . ( $small ? ' smn-globe-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' smn-globe-specialset" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="smn-marbles' . ( $small ? ' smn-marbles-sm' : '' ) . '">' . $html . '</div>';
}

function smn_vl_trios( array $nums ): string {
	return '<span class="smn-triples">' . implode( '', array_map( static fn( $n ) => '<span class="smn-triad">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function smn_vl_digits( array $v ): string {
	$html = '<table class="smn-ledger-triad"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="smn-triad-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( smn_res_label( (string) $prize ) ) . '</th><td>' . smn_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function smn_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="smn-kenofield" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="smn-can-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function smn_vl_facts( array $v ): string {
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
	return '<ul class="smn-insights">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function smn_vl_show( array $v, bool $full ): string {
	if ( smn_vl_is( $v['game'], 'digits' ) ) {
		return smn_vl_digits( $v );
	}
	if ( smn_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? smn_vl_keno( $v ) : smn_vl_balls( $v, true ) ) . smn_vl_facts( $v );
	}
	return smn_vl_balls( $v ) . smn_vl_facts( $v );
}

function smn_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function smn_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = smn_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="smn-can-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="smn-jackgame-rule">' . esc_html( smn_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( smn_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( smn_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="smn-ledger smn-ledger-jackgame">' . smn_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function smn_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="smn-roll">' . smn_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="smn-jackgame-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="smn-roll">' . smn_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function smn_vl_clock( string $game ): string {
	$at = smn_vl_next( $game );
	return $at ? '<span class="smn-jackgame-next">Kỳ tới <b data-smn-countdown="' . $at . '">–</b></span>' : '';
}

function smn_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( smn_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="smn-jackgame-jp">' . implode( '', $out ) . '</p>' : '';
}

function smn_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? smn_vl_full( $v ) : $v;
	$title = smn_vl_title( $v );
	$live  = $o['live'] ? ' data-smn-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . smn_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="smn-board smn-board-vl smn-jackgame-' . esc_attr( smn_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="smn-board-head"><h2 class="smn-board-title">' . smn_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( smn_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="smn-jackgame-ky" href="' . esc_url( smn_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="smn-jackgame-body">' . smn_vl_show( $v, $o['full'] ) . smn_vl_money( $v ) . ( $o['full'] ? smn_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="smn-jackgame-foot">' . smn_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( smn_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( smn_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function smn_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = smn_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? smn_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="smn-gridbox-2 smn-lotteries"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function smn_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( smn_vl_games() ) as $game ) {
		if ( smn_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( smn_vl_day( $game, $date ) as $v ) {
				$html .= smn_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="smn-gridbox-2 smn-lotteries">' . $html . '</div>';
}

function smn_vl_summary( array $v ): string {
	$g = smn_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . smn_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . smn_t_money( $v['jackpot'] ),
	};
}

function smn_vl_cols( string $game ): array {
	return match ( smn_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function smn_vl_row( array $v ): string {
	$fast  = smn_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = smn_t_weekday( smn_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . smn_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( smn_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( smn_vl_trios( $v['pr']['db'] ?? array() ), smn_vl_trios( $v['pr']['g1'] ?? array() ), smn_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( smn_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( smn_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( smn_vl_balls( $v, true ), '<b class="smn-jackgame-sum">' . esc_html( smn_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? smn_url_vietlott_ky( $v['game'], $v['ky'] ) : smn_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : smn_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function smn_vl_tally_block( string $game ): string {
	$tally = smn_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="smn-frequency' . ( $wide ? ' smn-frequency-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="smn-frequency-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = smn_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( smn_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return smn_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="smn-tile smn-tile-frequency">' . $html . '</ol><p class="smn-memo">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function smn_vl_check_block( string $game ): string {
	$g = smn_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = smn_section( 'Dò vé ' . $g['name'] ) . '<form class="smn-tile smn-formbox smn-jackgame-check" method="get" action="' . esc_url( smn_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="smn-push smn-push-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = smn_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . smn_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( smn_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = smn_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = smn_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( smn_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( smn_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? smn_vl_trios( $v['pr']['db'] ?? array() ) : smn_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="smn-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="smn-alarm' . ( $won ? ' smn-can-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? smn_table( 'smn-ledger-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function smn_view_vietlott_hub(): string {
	$copy = smn_copy( 'vietlott_hub' );
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url_vietlott() ) );
	$main  = smn_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] );
	return smn_layout( $main . smn_vl_tabs( '' ) . smn_vl_cards( array_keys( smn_vl_games() ) ) );
}

function smn_view_vietlott( string $game ): string {
	$g      = smn_vl_games()[ $game ];
	$latest = smn_vl_draws( $game, 32 )[0] ?? null;
	$copy   = smn_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . smn_t_date_long( $latest['d'] ) . ': ' . smn_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => smn_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = smn_breadcrumbs( array( array( 'Vietlott', smn_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= smn_page_head( $copy['h1'], $copy['lead'] ) . smn_vl_tabs( $game );
	$main .= $latest ? smn_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : smn_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= smn_vl_check_block( $game ) . smn_vl_tally_block( $game );
	return smn_layout( $main . smn_more_section( 'vietlott', $game, 1, smn_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function smn_view_vietlott_date( string $game, string $date ): string {
	$g            = smn_vl_games()[ $game ];
	$list         = smn_vl_day( $game, $date );
	$copy         = smn_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . smn_t_date( $date ) . '. Lịch quay: ' . smn_lcfirst( smn_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . smn_t_date_long( $date ) . ': ' . smn_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	smn_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? smn_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : smn_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = smn_breadcrumbs( array( array( 'Vietlott', smn_url_vietlott() ), array( $g['name'], smn_url_vietlott( $game ) ), array( smn_t_date( $date ), '' ) ) );
	$main .= smn_page_head( $copy['h1'] );
	if ( ! $list ) {
		return smn_layout( $main . smn_empty( $none, '<p><a class="smn-push" href="' . esc_url( smn_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= smn_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return smn_layout( $main );
	}
	$main .= smn_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return smn_layout( $main . smn_section( count( $list ) . ' kỳ quay trong ngày' ) . smn_table( 'smn-ledger-hist smn-ledger-vlh', smn_vl_cols( $game ), implode( '', array_map( 'smn_vl_row', $list ) ) ) );
}

function smn_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = smn_vl_games()[ $game ];
	[ $v, $prev, $next ] = smn_vl_draw( $game, $ky );
	$copy                = smn_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . smn_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . smn_t_date_long( $v['d'] ) . ': ' . smn_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	smn_seo_from_copy( $copy, array( 'canonical' => smn_url_vietlott_ky( $game, $ky ) ) );
	$main  = smn_breadcrumbs( array( array( 'Vietlott', smn_url_vietlott() ), array( $g['name'], smn_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= smn_page_head( $copy['h1'] );
	$main .= '<nav class="smn-dayshift smn-dayshift-leaf" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( smn_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( smn_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( smn_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return smn_layout( $main . smn_vl_card( $v, array( 'full' => true ) ) );
}
