<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', tkx_url_vietlott() ) );
	foreach ( tkx_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], tkx_url_vietlott( $game ) );
	}
	return tkx_tabs( $items, $current, 'Trò chơi' );
}

function tkx_vl_title( array $v ): string {
	return tkx_vl_games()[ $v['game'] ]['name'] . ' ' . tkx_t_weekday( tkx_date_weekday( $v['d'] ) ) . ' ngày ' . tkx_t_date( $v['d'] );
}

function tkx_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'tkx-droplet' . ( $small ? ' tkx-droplet-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' tkx-droplet-topprizes" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="tkx-globes' . ( $small ? ' tkx-globes-sm' : '' ) . '">' . $html . '</div>';
}

function tkx_vl_trios( array $nums ): string {
	return '<span class="tkx-threes">' . implode( '', array_map( static fn( $n ) => '<span class="tkx-triple">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function tkx_vl_digits( array $v ): string {
	$html = '<table class="tkx-chart-triple"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="tkx-triple-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( tkx_res_label( (string) $prize ) ) . '</th><td>' . tkx_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function tkx_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="tkx-kenoboard" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="tkx-can-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function tkx_vl_facts( array $v ): string {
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
	return '<ul class="tkx-traits">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function tkx_vl_show( array $v, bool $full ): string {
	if ( tkx_vl_is( $v['game'], 'digits' ) ) {
		return tkx_vl_digits( $v );
	}
	if ( tkx_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? tkx_vl_keno( $v ) : tkx_vl_balls( $v, true ) ) . tkx_vl_facts( $v );
	}
	return tkx_vl_balls( $v ) . tkx_vl_facts( $v );
}

function tkx_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function tkx_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = tkx_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="tkx-can-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="tkx-lottgame-rule">' . esc_html( tkx_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( tkx_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( tkx_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="tkx-chart tkx-chart-lottgame">' . tkx_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function tkx_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="tkx-overflow">' . tkx_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="tkx-lottgame-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="tkx-overflow">' . tkx_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function tkx_vl_clock( string $game ): string {
	$at = tkx_vl_next( $game );
	return $at ? '<span class="tkx-lottgame-next">Kỳ tới <b data-tkx-countdown="' . $at . '">–</b></span>' : '';
}

function tkx_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( tkx_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="tkx-lottgame-jp">' . implode( '', $out ) . '</p>' : '';
}

function tkx_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? tkx_vl_full( $v ) : $v;
	$title = tkx_vl_title( $v );
	$live  = $o['live'] ? ' data-tkx-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . tkx_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="tkx-result tkx-result-vl tkx-lottgame-' . esc_attr( tkx_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="tkx-result-head"><h2 class="tkx-result-title">' . tkx_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( tkx_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="tkx-lottgame-ky" href="' . esc_url( tkx_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="tkx-lottgame-body">' . tkx_vl_show( $v, $o['full'] ) . tkx_vl_money( $v ) . ( $o['full'] ? tkx_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="tkx-lottgame-foot">' . tkx_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( tkx_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( tkx_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function tkx_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = tkx_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? tkx_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="tkx-mosaic-2 tkx-lottgames"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function tkx_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( tkx_vl_games() ) as $game ) {
		if ( tkx_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( tkx_vl_day( $game, $date ) as $v ) {
				$html .= tkx_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="tkx-mosaic-2 tkx-lottgames">' . $html . '</div>';
}

function tkx_vl_summary( array $v ): string {
	$g = tkx_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . tkx_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . tkx_t_money( $v['jackpot'] ),
	};
}

function tkx_vl_cols( string $game ): array {
	return match ( tkx_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function tkx_vl_row( array $v ): string {
	$fast  = tkx_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = tkx_t_weekday( tkx_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . tkx_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( tkx_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( tkx_vl_trios( $v['pr']['db'] ?? array() ), tkx_vl_trios( $v['pr']['g1'] ?? array() ), tkx_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( tkx_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( tkx_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( tkx_vl_balls( $v, true ), '<b class="tkx-lottgame-sum">' . esc_html( tkx_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? tkx_url_vietlott_ky( $v['game'], $v['ky'] ) : tkx_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : tkx_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function tkx_vl_tally_block( string $game ): string {
	$tally = tkx_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="tkx-occurrence' . ( $wide ? ' tkx-occurrence-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="tkx-occurrence-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = tkx_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( tkx_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return tkx_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="tkx-slab tkx-slab-occurrence">' . $html . '</ol><p class="tkx-remark">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function tkx_vl_check_block( string $game ): string {
	$g = tkx_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = tkx_section( 'Dò vé ' . $g['name'] ) . '<form class="tkx-slab tkx-request tkx-lottgame-check" method="get" action="' . esc_url( tkx_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="tkx-push tkx-push-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = tkx_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . tkx_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( tkx_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = tkx_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = tkx_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( tkx_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( tkx_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? tkx_vl_trios( $v['pr']['db'] ?? array() ) : tkx_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="tkx-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="tkx-alertbox' . ( $won ? ' tkx-can-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? tkx_table( 'tkx-chart-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function tkx_view_vietlott_hub(): string {
	$copy = tkx_copy( 'vietlott_hub' );
	tkx_seo_from_copy( $copy, array( 'canonical' => tkx_url_vietlott() ) );
	$main  = tkx_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] );
	return tkx_layout( $main . tkx_vl_tabs( '' ) . tkx_vl_cards( array_keys( tkx_vl_games() ) ) );
}

function tkx_view_vietlott( string $game ): string {
	$g      = tkx_vl_games()[ $game ];
	$latest = tkx_vl_draws( $game, 32 )[0] ?? null;
	$copy   = tkx_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . tkx_t_date_long( $latest['d'] ) . ': ' . tkx_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => tkx_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = tkx_breadcrumbs( array( array( 'Vietlott', tkx_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= tkx_page_head( $copy['h1'], $copy['lead'] ) . tkx_vl_tabs( $game );
	$main .= $latest ? tkx_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : tkx_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= tkx_vl_check_block( $game ) . tkx_vl_tally_block( $game );
	return tkx_layout( $main . tkx_more_section( 'vietlott', $game, 1, tkx_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function tkx_view_vietlott_date( string $game, string $date ): string {
	$g            = tkx_vl_games()[ $game ];
	$list         = tkx_vl_day( $game, $date );
	$copy         = tkx_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . tkx_t_date( $date ) . '. Lịch quay: ' . tkx_lcfirst( tkx_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . tkx_t_date_long( $date ) . ': ' . tkx_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	tkx_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? tkx_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : tkx_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = tkx_breadcrumbs( array( array( 'Vietlott', tkx_url_vietlott() ), array( $g['name'], tkx_url_vietlott( $game ) ), array( tkx_t_date( $date ), '' ) ) );
	$main .= tkx_page_head( $copy['h1'] );
	if ( ! $list ) {
		return tkx_layout( $main . tkx_empty( $none, '<p><a class="tkx-push" href="' . esc_url( tkx_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= tkx_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return tkx_layout( $main );
	}
	$main .= tkx_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return tkx_layout( $main . tkx_section( count( $list ) . ' kỳ quay trong ngày' ) . tkx_table( 'tkx-chart-hist tkx-chart-vlh', tkx_vl_cols( $game ), implode( '', array_map( 'tkx_vl_row', $list ) ) ) );
}

function tkx_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = tkx_vl_games()[ $game ];
	[ $v, $prev, $next ] = tkx_vl_draw( $game, $ky );
	$copy                = tkx_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . tkx_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . tkx_t_date_long( $v['d'] ) . ': ' . tkx_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	tkx_seo_from_copy( $copy, array( 'canonical' => tkx_url_vietlott_ky( $game, $ky ) ) );
	$main  = tkx_breadcrumbs( array( array( 'Vietlott', tkx_url_vietlott() ), array( $g['name'], tkx_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= tkx_page_head( $copy['h1'] );
	$main .= '<nav class="tkx-daywalk tkx-daywalk-folio" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( tkx_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( tkx_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( tkx_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return tkx_layout( $main . tkx_vl_card( $v, array( 'full' => true ) ) );
}
