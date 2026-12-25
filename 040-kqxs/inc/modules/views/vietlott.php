<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', kqx_url_vietlott() ) );
	foreach ( kqx_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], kqx_url_vietlott( $game ) );
	}
	return kqx_tabs( $items, $current, 'Trò chơi' );
}

function kqx_vl_title( array $v ): string {
	return kqx_vl_games()[ $v['game'] ]['name'] . ' ' . kqx_t_weekday( kqx_date_weekday( $v['d'] ) ) . ' ngày ' . kqx_t_date( $v['d'] );
}

function kqx_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'kqx-marble' . ( $small ? ' kqx-marble-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' kqx-marble-specialset" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="kqx-spheres' . ( $small ? ' kqx-spheres-sm' : '' ) . '">' . $html . '</div>';
}

function kqx_vl_trios( array $nums ): string {
	return '<span class="kqx-trebles">' . implode( '', array_map( static fn( $n ) => '<span class="kqx-digitset">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function kqx_vl_digits( array $v ): string {
	$html = '<table class="kqx-chart-digitset"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="kqx-digitset-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( kqx_res_label( (string) $prize ) ) . '</th><td>' . kqx_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function kqx_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="kqx-kenofield" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="kqx-so-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function kqx_vl_facts( array $v ): string {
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
	return '<ul class="kqx-pointers">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function kqx_vl_show( array $v, bool $full ): string {
	if ( kqx_vl_is( $v['game'], 'digits' ) ) {
		return kqx_vl_digits( $v );
	}
	if ( kqx_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? kqx_vl_keno( $v ) : kqx_vl_balls( $v, true ) ) . kqx_vl_facts( $v );
	}
	return kqx_vl_balls( $v ) . kqx_vl_facts( $v );
}

function kqx_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function kqx_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = kqx_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="kqx-so-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="kqx-lottgame-rule">' . esc_html( kqx_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( kqx_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( kqx_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="kqx-chart kqx-chart-lottgame">' . kqx_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function kqx_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="kqx-glide">' . kqx_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="kqx-lottgame-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="kqx-glide">' . kqx_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function kqx_vl_clock( string $game ): string {
	$at = kqx_vl_next( $game );
	return $at ? '<span class="kqx-lottgame-next">Kỳ tới <b data-kqx-countdown="' . $at . '">–</b></span>' : '';
}

function kqx_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( kqx_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="kqx-lottgame-jp">' . implode( '', $out ) . '</p>' : '';
}

function kqx_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? kqx_vl_full( $v ) : $v;
	$title = kqx_vl_title( $v );
	$live  = $o['live'] ? ' data-kqx-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . kqx_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="kqx-slate kqx-slate-vl kqx-lottgame-' . esc_attr( kqx_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="kqx-slate-head"><h2 class="kqx-slate-title">' . kqx_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( kqx_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="kqx-lottgame-ky" href="' . esc_url( kqx_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="kqx-lottgame-body">' . kqx_vl_show( $v, $o['full'] ) . kqx_vl_money( $v ) . ( $o['full'] ? kqx_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="kqx-lottgame-foot">' . kqx_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( kqx_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( kqx_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function kqx_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = kqx_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? kqx_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="kqx-mosaic-2 kqx-vlotts"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function kqx_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( kqx_vl_games() ) as $game ) {
		if ( kqx_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( kqx_vl_day( $game, $date ) as $v ) {
				$html .= kqx_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="kqx-mosaic-2 kqx-vlotts">' . $html . '</div>';
}

function kqx_vl_summary( array $v ): string {
	$g = kqx_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . kqx_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . kqx_t_money( $v['jackpot'] ),
	};
}

function kqx_vl_cols( string $game ): array {
	return match ( kqx_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function kqx_vl_row( array $v ): string {
	$fast  = kqx_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = kqx_t_weekday( kqx_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . kqx_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( kqx_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( kqx_vl_trios( $v['pr']['db'] ?? array() ), kqx_vl_trios( $v['pr']['g1'] ?? array() ), kqx_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( kqx_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( kqx_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( kqx_vl_balls( $v, true ), '<b class="kqx-lottgame-sum">' . esc_html( kqx_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? kqx_url_vietlott_ky( $v['game'], $v['ky'] ) : kqx_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : kqx_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function kqx_vl_tally_block( string $game ): string {
	$tally = kqx_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="kqx-countbar' . ( $wide ? ' kqx-countbar-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="kqx-countbar-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = kqx_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( kqx_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return kqx_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="kqx-ticketbox kqx-ticketbox-countbar">' . $html . '</ol><p class="kqx-annotation">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function kqx_vl_check_block( string $game ): string {
	$g = kqx_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = kqx_section( 'Dò vé ' . $g['name'] ) . '<form class="kqx-ticketbox kqx-formbox kqx-lottgame-check" method="get" action="' . esc_url( kqx_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="kqx-action kqx-action-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = kqx_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . kqx_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( kqx_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = kqx_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = kqx_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( kqx_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( kqx_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? kqx_vl_trios( $v['pr']['db'] ?? array() ) : kqx_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="kqx-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="kqx-alarm' . ( $won ? ' kqx-so-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? kqx_table( 'kqx-chart-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function kqx_view_vietlott_hub(): string {
	$copy = kqx_copy( 'vietlott_hub' );
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_url_vietlott() ) );
	$main  = kqx_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] );
	return kqx_layout( $main . kqx_vl_tabs( '' ) . kqx_vl_cards( array_keys( kqx_vl_games() ) ) );
}

function kqx_view_vietlott( string $game ): string {
	$g      = kqx_vl_games()[ $game ];
	$latest = kqx_vl_draws( $game, 32 )[0] ?? null;
	$copy   = kqx_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . kqx_t_date_long( $latest['d'] ) . ': ' . kqx_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => kqx_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = kqx_breadcrumbs( array( array( 'Vietlott', kqx_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= kqx_page_head( $copy['h1'], $copy['lead'] ) . kqx_vl_tabs( $game );
	$main .= $latest ? kqx_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : kqx_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= kqx_vl_check_block( $game ) . kqx_vl_tally_block( $game );
	return kqx_layout( $main . kqx_more_section( 'vietlott', $game, 1, kqx_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function kqx_view_vietlott_date( string $game, string $date ): string {
	$g            = kqx_vl_games()[ $game ];
	$list         = kqx_vl_day( $game, $date );
	$copy         = kqx_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . kqx_t_date( $date ) . '. Lịch quay: ' . kqx_lcfirst( kqx_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . kqx_t_date_long( $date ) . ': ' . kqx_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	kqx_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? kqx_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : kqx_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = kqx_breadcrumbs( array( array( 'Vietlott', kqx_url_vietlott() ), array( $g['name'], kqx_url_vietlott( $game ) ), array( kqx_t_date( $date ), '' ) ) );
	$main .= kqx_page_head( $copy['h1'] );
	if ( ! $list ) {
		return kqx_layout( $main . kqx_empty( $none, '<p><a class="kqx-action" href="' . esc_url( kqx_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= kqx_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return kqx_layout( $main );
	}
	$main .= kqx_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return kqx_layout( $main . kqx_section( count( $list ) . ' kỳ quay trong ngày' ) . kqx_table( 'kqx-chart-hist kqx-chart-vlh', kqx_vl_cols( $game ), implode( '', array_map( 'kqx_vl_row', $list ) ) ) );
}

function kqx_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = kqx_vl_games()[ $game ];
	[ $v, $prev, $next ] = kqx_vl_draw( $game, $ky );
	$copy                = kqx_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . kqx_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . kqx_t_date_long( $v['d'] ) . ': ' . kqx_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	kqx_seo_from_copy( $copy, array( 'canonical' => kqx_url_vietlott_ky( $game, $ky ) ) );
	$main  = kqx_breadcrumbs( array( array( 'Vietlott', kqx_url_vietlott() ), array( $g['name'], kqx_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= kqx_page_head( $copy['h1'] );
	$main .= '<nav class="kqx-dayturn kqx-dayturn-folio" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( kqx_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( kqx_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( kqx_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return kqx_layout( $main . kqx_vl_card( $v, array( 'full' => true ) ) );
}
