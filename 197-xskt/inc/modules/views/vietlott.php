<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', skt_url_vietlott() ) );
	foreach ( skt_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], skt_url_vietlott( $game ) );
	}
	return skt_tabs( $items, $current, 'Trò chơi' );
}

function skt_vl_title( array $v ): string {
	return skt_vl_games()[ $v['game'] ]['name'] . ' ' . skt_t_weekday( skt_date_weekday( $v['d'] ) ) . ' ngày ' . skt_t_date( $v['d'] );
}

function skt_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'skt-droplet' . ( $small ? ' skt-droplet-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' skt-droplet-topprizes" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="skt-globes' . ( $small ? ' skt-globes-sm' : '' ) . '">' . $html . '</div>';
}

function skt_vl_trios( array $nums ): string {
	return '<span class="skt-digitsets">' . implode( '', array_map( static fn( $n ) => '<span class="skt-digitset">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function skt_vl_digits( array $v ): string {
	$html = '<table class="skt-tableau-digitset"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="skt-digitset-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( skt_res_label( (string) $prize ) ) . '</th><td>' . skt_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function skt_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="skt-kenoboard" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="skt-has-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function skt_vl_facts( array $v ): string {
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
	return '<ul class="skt-traits">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function skt_vl_show( array $v, bool $full ): string {
	if ( skt_vl_is( $v['game'], 'digits' ) ) {
		return skt_vl_digits( $v );
	}
	if ( skt_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? skt_vl_keno( $v ) : skt_vl_balls( $v, true ) ) . skt_vl_facts( $v );
	}
	return skt_vl_balls( $v ) . skt_vl_facts( $v );
}

function skt_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function skt_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = skt_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="skt-has-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="skt-numbergame-rule">' . esc_html( skt_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( skt_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( skt_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="skt-tableau skt-tableau-numbergame">' . skt_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function skt_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="skt-roll">' . skt_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="skt-numbergame-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="skt-roll">' . skt_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function skt_vl_clock( string $game ): string {
	$at = skt_vl_next( $game );
	return $at ? '<span class="skt-numbergame-next">Kỳ tới <b data-skt-countdown="' . $at . '">–</b></span>' : '';
}

function skt_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( skt_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="skt-numbergame-jp">' . implode( '', $out ) . '</p>' : '';
}

function skt_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? skt_vl_full( $v ) : $v;
	$title = skt_vl_title( $v );
	$live  = $o['live'] ? ' data-skt-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . skt_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="skt-ledger skt-ledger-vl skt-numbergame-' . esc_attr( skt_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="skt-ledger-head"><h2 class="skt-ledger-title">' . skt_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( skt_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="skt-numbergame-ky" href="' . esc_url( skt_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="skt-numbergame-body">' . skt_vl_show( $v, $o['full'] ) . skt_vl_money( $v ) . ( $o['full'] ? skt_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="skt-numbergame-foot">' . skt_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( skt_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( skt_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function skt_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = skt_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? skt_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="skt-matrix-2 skt-lotteries"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function skt_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( skt_vl_games() ) as $game ) {
		if ( skt_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( skt_vl_day( $game, $date ) as $v ) {
				$html .= skt_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="skt-matrix-2 skt-lotteries">' . $html . '</div>';
}

function skt_vl_summary( array $v ): string {
	$g = skt_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . skt_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . skt_t_money( $v['jackpot'] ),
	};
}

function skt_vl_cols( string $game ): array {
	return match ( skt_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function skt_vl_row( array $v ): string {
	$fast  = skt_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = skt_t_weekday( skt_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . skt_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( skt_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( skt_vl_trios( $v['pr']['db'] ?? array() ), skt_vl_trios( $v['pr']['g1'] ?? array() ), skt_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( skt_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( skt_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( skt_vl_balls( $v, true ), '<b class="skt-numbergame-sum">' . esc_html( skt_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? skt_url_vietlott_ky( $v['game'], $v['ky'] ) : skt_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : skt_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function skt_vl_tally_block( string $game ): string {
	$tally = skt_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="skt-occurrence' . ( $wide ? ' skt-occurrence-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="skt-occurrence-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = skt_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( skt_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return skt_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="skt-tablet skt-tablet-occurrence">' . $html . '</ol><p class="skt-footnote">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function skt_vl_check_block( string $game ): string {
	$g = skt_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = skt_section( 'Dò vé ' . $g['name'] ) . '<form class="skt-tablet skt-request skt-numbergame-check" method="get" action="' . esc_url( skt_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="skt-push skt-push-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = skt_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . skt_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( skt_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = skt_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = skt_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( skt_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( skt_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? skt_vl_trios( $v['pr']['db'] ?? array() ) : skt_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="skt-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="skt-caution' . ( $won ? ' skt-has-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? skt_table( 'skt-tableau-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function skt_view_vietlott_hub(): string {
	$copy = skt_copy( 'vietlott_hub' );
	skt_seo_from_copy( $copy, array( 'canonical' => skt_url_vietlott() ) );
	$main  = skt_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] );
	return skt_layout( $main . skt_vl_tabs( '' ) . skt_vl_cards( array_keys( skt_vl_games() ) ) );
}

function skt_view_vietlott( string $game ): string {
	$g      = skt_vl_games()[ $game ];
	$latest = skt_vl_draws( $game, 32 )[0] ?? null;
	$copy   = skt_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . skt_t_date_long( $latest['d'] ) . ': ' . skt_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => skt_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = skt_breadcrumbs( array( array( 'Vietlott', skt_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= skt_page_head( $copy['h1'], $copy['lead'] ) . skt_vl_tabs( $game );
	$main .= $latest ? skt_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : skt_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= skt_vl_check_block( $game ) . skt_vl_tally_block( $game );
	return skt_layout( $main . skt_more_section( 'vietlott', $game, 1, skt_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function skt_view_vietlott_date( string $game, string $date ): string {
	$g            = skt_vl_games()[ $game ];
	$list         = skt_vl_day( $game, $date );
	$copy         = skt_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . skt_t_date( $date ) . '. Lịch quay: ' . skt_lcfirst( skt_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . skt_t_date_long( $date ) . ': ' . skt_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	skt_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? skt_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : skt_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = skt_breadcrumbs( array( array( 'Vietlott', skt_url_vietlott() ), array( $g['name'], skt_url_vietlott( $game ) ), array( skt_t_date( $date ), '' ) ) );
	$main .= skt_page_head( $copy['h1'] );
	if ( ! $list ) {
		return skt_layout( $main . skt_empty( $none, '<p><a class="skt-push" href="' . esc_url( skt_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= skt_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return skt_layout( $main );
	}
	$main .= skt_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return skt_layout( $main . skt_section( count( $list ) . ' kỳ quay trong ngày' ) . skt_table( 'skt-tableau-hist skt-tableau-vlh', skt_vl_cols( $game ), implode( '', array_map( 'skt_vl_row', $list ) ) ) );
}

function skt_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = skt_vl_games()[ $game ];
	[ $v, $prev, $next ] = skt_vl_draw( $game, $ky );
	$copy                = skt_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . skt_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . skt_t_date_long( $v['d'] ) . ': ' . skt_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	skt_seo_from_copy( $copy, array( 'canonical' => skt_url_vietlott_ky( $game, $ky ) ) );
	$main  = skt_breadcrumbs( array( array( 'Vietlott', skt_url_vietlott() ), array( $g['name'], skt_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= skt_page_head( $copy['h1'] );
	$main .= '<nav class="skt-dayshift skt-dayshift-folio" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( skt_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( skt_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( skt_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return skt_layout( $main . skt_vl_card( $v, array( 'full' => true ) ) );
}
