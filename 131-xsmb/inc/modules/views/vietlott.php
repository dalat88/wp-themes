<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_vl_tabs( string $current ): string {
	$items = array( '' => array( 'Tất cả', smb_url_vietlott() ) );
	foreach ( smb_vl_games() as $game => $g ) {
		$items[ $game ] = array( $g['name'], smb_url_vietlott( $game ) );
	}
	return smb_tabs( $items, $current, 'Trò chơi' );
}

function smb_vl_title( array $v ): string {
	return smb_vl_games()[ $v['game'] ]['name'] . ' ' . smb_t_weekday( smb_date_weekday( $v['d'] ) ) . ' ngày ' . smb_t_date( $v['d'] );
}

function smb_vl_balls( array $v, bool $small = false ): string {
	$cls  = 'smb-sphere' . ( $small ? ' smb-sphere-sm' : '' );
	$html = '';
	foreach ( $v['numbers'] as $n ) {
		$html .= '<span class="' . $cls . '">' . esc_html( $n ) . '</span>';
	}
	if ( '' !== $v['special'] ) {
		$html .= '<span class="' . $cls . ' smb-sphere-firstprizes" title="Số đặc biệt">' . esc_html( $v['special'] ) . '</span>';
	}
	return '<div class="smb-drops' . ( $small ? ' smb-drops-sm' : '' ) . '">' . $html . '</div>';
}

function smb_vl_trios( array $nums ): string {
	return '<span class="smb-digitsets">' . implode( '', array_map( static fn( $n ) => '<span class="smb-triad">' . esc_html( $n ) . '</span>', $nums ) ) . '</span>';
}

function smb_vl_digits( array $v ): string {
	$html = '<table class="smb-table-triad"><caption class="screen-reader-text">Bảng kết quả</caption><tbody>';
	foreach ( $v['pr'] as $prize => $nums ) {
		$html .= '<tr class="smb-triad-' . esc_attr( (string) $prize ) . '"><th scope="row">' . esc_html( smb_res_label( (string) $prize ) ) . '</th><td>' . smb_vl_trios( $nums ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}

function smb_vl_keno( array $v ): string {
	$hit  = array_flip( $v['numbers'] );
	$html = '<ol class="smb-kenoplate" aria-label="' . esc_attr( 'Các số trúng: ' . implode( ', ', $v['numbers'] ) ) . '">';
	for ( $i = 1; $i <= 80; $i++ ) {
		$n     = sprintf( '%02d', $i );
		$html .= '<li' . ( isset( $hit[ $n ] ) ? ' class="smb-has-hit"' : '' ) . '>' . $n . '</li>';
	}
	return $html . '</ol>';
}

function smb_vl_facts( array $v ): string {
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
	return '<ul class="smb-findings">' . implode( '', array_map( static fn( $f ) => '<li>' . esc_html( $f[0] ) . ' <b>' . esc_html( $f[1] ) . '</b></li>', $facts ) ) . '</ul>';
}

function smb_vl_show( array $v, bool $full ): string {
	if ( smb_vl_is( $v['game'], 'digits' ) ) {
		return smb_vl_digits( $v );
	}
	if ( smb_vl_is( $v['game'], 'keno' ) ) {
		return ( $full ? smb_vl_keno( $v ) : smb_vl_balls( $v, true ) ) . smb_vl_facts( $v );
	}
	return smb_vl_balls( $v ) . smb_vl_facts( $v );
}

function smb_vl_rule( string $rule ): string {
	if ( preg_match( '/^O[O +|]*$/', $rule ) ) {
		[ $main, $plus ] = array_map( static fn( $part ) => substr_count( $part, 'O' ), preg_split( '/[+|]/', $rule ) ) + array( 0, 0 );
		return $main . ' số' . ( $plus ? ' + số đặc biệt' : '' );
	}
	if ( str_contains( $rule, '/' ) ) {
		return 'Trùng số đặc biệt';
	}
	return (string) preg_replace( '/(bộ ba số)(?: \d{3}){2,}$/u', '$1', $rule );
}

function smb_vl_tiers( array $tiers ): string {
	$ruled = (bool) array_filter( array_column( $tiers, 'rule' ) );
	$rows  = '';
	foreach ( $tiers as $t ) {
		$name  = smb_t_vietlott_prize( (string) ( $t['name'] ?? '' ) );
		$rows .= '<tr' . ( preg_match( '/^(Jackpot|Giải độc đắc)/u', $name ) ? ' class="smb-has-jp"' : '' ) . '><th scope="row">' . esc_html( $name ) . '</th>'
			. ( $ruled ? '<td class="smb-lottery-rule">' . esc_html( smb_vl_rule( (string) ( $t['rule'] ?? '' ) ) ) . '</td>' : '' )
			. '<td>' . esc_html( smb_t_count( $t['winners'] ?? '' ) ) . '</td><td>' . esc_html( smb_t_money( $t['value'] ?? '' ) ) . '</td></tr>';
	}
	return '<table class="smb-table smb-table-lottery">' . smb_thead( $ruled ? array( 'Giải', 'Trùng', 'Số giải', 'Giá trị' ) : array( 'Giải', 'Số giải', 'Giá trị' ) ) . '<tbody>' . $rows . '</tbody></table>';
}

function smb_vl_prizes( array $v ): string {
	if ( count( $v['groups'] ) < 2 ) {
		return $v['groups'] ? '<div class="smb-scroller">' . smb_vl_tiers( (array) $v['groups'][0]['tiers'] ) . '</div>' : '';
	}
	$html = '';
	foreach ( $v['groups'] as $i => $group ) {
		$html .= '<details class="smb-lottery-g"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( 'Cơ cấu giải ' . $group['name'] ) . '</summary><div class="smb-scroller">' . smb_vl_tiers( (array) $group['tiers'] ) . '</div></details>';
	}
	return $html;
}

function smb_vl_clock( string $game ): string {
	$at = smb_vl_next( $game );
	return $at ? '<span class="smb-lottery-next">Kỳ tới <b data-smb-countdown="' . $at . '">–</b></span>' : '';
}

function smb_vl_money( array $v ): string {
	$out = array();
	foreach ( array( 'jackpot' => '' === $v['jackpot2'] ? 'Jackpot' : 'Jackpot 1', 'jackpot2' => 'Jackpot 2' ) as $k => $label ) {
		if ( '' !== $v[ $k ] ) {
			$out[] = '<span>' . $label . ' <strong>' . esc_html( smb_t_money( $v[ $k ] ) ) . '</strong></span>';
		}
	}
	return $out ? '<p class="smb-lottery-jp">' . implode( '', $out ) . '</p>' : '';
}

function smb_vl_card( array $v, array $options = array() ): string {
	$o     = $options + array(
		'full'  => false,
		'live'  => false,
		'link'  => true,
		'class' => '',
	);
	$v     = $o['full'] ? smb_vl_full( $v ) : $v;
	$title = smb_vl_title( $v );
	$live  = $o['live'] ? ' data-smb-vl="' . esc_attr( $v['game'] ) . '" data-ky="' . esc_attr( $v['ky'] ) . '" data-next="' . smb_vl_next( $v['game'] ) . '"' . ( $o['full'] ? ' data-full="1"' : '' ) : '';
	$html  = '<section class="smb-slate smb-slate-vl smb-lottery-' . esc_attr( smb_vl_games()[ $v['game'] ]['type'] ) . ( '' !== $o['class'] ? ' ' . $o['class'] : '' ) . '"' . $live . '>'
		. '<header class="smb-slate-head"><h2 class="smb-slate-title">' . smb_chip( 'vl', 'Vietlott' ) . ( $o['link'] ? '<a href="' . esc_url( smb_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $title ) . '</a>' : '<span>' . esc_html( $title ) . '</span>' ) . '</h2>'
		. ( '' !== $v['ky'] ? '<a class="smb-lottery-ky" href="' . esc_url( smb_url_vietlott_ky( $v['game'], $v['ky'] ) ) . '">Kỳ ' . esc_html( $v['ky'] ) . '</a>' : '' ) . '</header>'
		. '<div class="smb-lottery-body">' . smb_vl_show( $v, $o['full'] ) . smb_vl_money( $v ) . ( $o['full'] ? smb_vl_prizes( $v ) : '' ) . '</div>';
	if ( $o['live'] ) {
		$html .= '<footer class="smb-lottery-foot">' . smb_vl_clock( $v['game'] ) . ( $o['full'] ? '<span>' . esc_html( smb_vl_games()[ $v['game'] ]['note'] ) . '</span>' : '<a href="' . esc_url( smb_url_vietlott( $v['game'] ) ) . '">Cơ cấu giải và các kỳ trước ›</a>' ) . '</footer>';
	}
	return $html . '</section>';
}

function smb_vl_cards( array $games, string $id = '' ): string {
	$html = '';
	foreach ( $games as $game ) {
		$v     = smb_vl_draws( $game, 1 )[0] ?? null;
		$html .= $v ? smb_vl_card( $v, array( 'live' => true ) ) : '';
	}
	return '' === $html ? '' : '<div class="smb-mesh-2 smb-statelots"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . $html . '</div>';
}

function smb_vl_cards_on( string $date ): string {
	$html = '';
	foreach ( array_keys( smb_vl_games() ) as $game ) {
		if ( smb_vl_is( $game, 'jackpot', 'digits' ) ) {
			foreach ( smb_vl_day( $game, $date ) as $v ) {
				$html .= smb_vl_card( $v );
			}
		}
	}
	return '' === $html ? '' : '<div class="smb-mesh-2 smb-statelots">' . $html . '</div>';
}

function smb_vl_summary( array $v ): string {
	$g = smb_vl_games()[ $v['game'] ];
	return match ( $g['type'] ) {
		'digits' => 'giải đặc biệt ' . implode( ' ', $v['pr']['db'] ?? array() ) . ', giải nhất ' . implode( ' ', $v['pr']['g1'] ?? array() ),
		'bingo'  => implode( ' ', $v['numbers'] ) . ', tổng ' . $v['total'] . ', ' . smb_lcfirst( $v['size'] ),
		'keno'   => implode( ' ', $v['numbers'] ),
		default  => implode( ' ', $v['numbers'] ) . ( '' !== $v['special'] ? ' | ' . $v['special'] : '' ) . ', Jackpot ' . smb_t_money( $v['jackpot'] ),
	};
}

function smb_vl_cols( string $game ): array {
	return match ( smb_vl_games()[ $game ]['type'] ) {
		'digits' => array( 'Ngày', 'Đặc biệt', 'Giải nhất', 'Giải nhì' ),
		'keno'   => array( 'Kỳ', '20 số trúng', 'Chẵn / lẻ', 'Lớn / nhỏ' ),
		'bingo'  => array( 'Kỳ', 'Bộ số', 'Tổng', 'Cỡ' ),
		default  => array( 'Ngày', 'Bộ số', 'Jackpot' ),
	};
}

function smb_vl_row( array $v ): string {
	$fast  = smb_vl_is( $v['game'], 'keno', 'bingo' );
	$day   = smb_t_weekday( smb_date_weekday( $v['d'] ), $fast ) . ( $fast ? ' ' . smb_t_date( $v['d'], false ) : ' · ' . $v['ky'] );
	$cells = match ( smb_vl_games()[ $v['game'] ]['type'] ) {
		'digits' => array( smb_vl_trios( $v['pr']['db'] ?? array() ), smb_vl_trios( $v['pr']['g1'] ?? array() ), smb_vl_trios( $v['pr']['g2'] ?? array() ) ),
		'keno'   => array( smb_vl_balls( $v, true ), esc_html( ( $v['stats']['even'] ?? 0 ) . ' / ' . ( $v['stats']['odd'] ?? 0 ) ), esc_html( ( $v['stats']['big'] ?? 0 ) . ' / ' . ( $v['stats']['small'] ?? 0 ) ) ),
		'bingo'  => array( smb_vl_balls( $v, true ), '<b>' . $v['total'] . '</b>', esc_html( $v['size'] ) ),
		default  => array( smb_vl_balls( $v, true ), '<b class="smb-lottery-sum">' . esc_html( smb_t_money( $v['jackpot'] ) ) . '</b>' ),
	};
	return '<tr><th scope="row"><a href="' . esc_url( $fast ? smb_url_vietlott_ky( $v['game'], $v['ky'] ) : smb_url_vietlott( $v['game'], $v['d'] ) ) . '">' . esc_html( $fast ? $v['ky'] : smb_t_date( $v['d'] ) ) . '</a><small>' . esc_html( $day ) . '</small></th><td>' . implode( '</td><td>', $cells ) . '</td></tr>';
}

function smb_vl_tally_block( string $game ): string {
	$tally = smb_vl_tally( $game, 100 );
	if ( $tally['draws'] < 5 ) {
		return '';
	}
	$max   = max( 1, ...array_column( $tally['rows'], 'hits' ) );
	$wide  = count( $tally['rows'] ) > 20;
	$html  = '<ol class="smb-frequency' . ( $wide ? ' smb-frequency-grid' : '' ) . '">';
	foreach ( $tally['rows'] as $row ) {
		$level = (int) ceil( 5 * $row['hits'] / $max );
		$html .= '<li class="smb-frequency-' . $level . '" style="--w:' . (int) round( 100 * $row['hits'] / $max ) . '%" title="' . esc_attr( $row['n'] . ': ' . $row['hits'] . ' lần, ' . ( $row['gap'] ? $row['gap'] . ' kỳ chưa về' : 'vừa về kỳ gần nhất' ) ) . '"><b>' . esc_html( $row['n'] ) . '</b><span>' . (int) $row['hits'] . '</span></li>';
	}
	$what = smb_vl_is( $game, 'digits' ) ? 'Chữ số về nhiều' : ( smb_vl_is( $game, 'bingo' ) ? 'Tổng ba số' : 'Số lần về của từng số' );
	return smb_section( $what . ' trong ' . $tally['draws'] . ' kỳ gần nhất' ) . '<div class="smb-plate smb-plate-frequency">' . $html . '</ol><p class="smb-sidenote">Thống kê các kỳ đã quay, mỗi kỳ quay độc lập với kỳ trước.</p></div>';
}

function smb_vl_check_block( string $game ): string {
	$g = smb_vl_games()[ $game ];
	if ( ! in_array( $g['type'], array( 'jackpot', 'digits' ), true ) ) {
		return '';
	}
	$input = isset( $_GET['so'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['so'] ) ) : '';
	$hint  = 'digits' === $g['type'] ? 'Một hoặc hai bộ ba số, ví dụ 123 456' : ( 'lotto535' === $game ? 'Năm số và một số đặc biệt, ví dụ 03 09 14 22 31 07' : $g['balls'] . ' số, ví dụ 03 09 14 22 31 40' );
	$html  = smb_section( 'Dò vé ' . $g['name'] ) . '<form class="smb-plate smb-inputs smb-lottery-check" method="get" action="' . esc_url( smb_url_vietlott( $game ) ) . '"><label><span>Bộ số trên vé</span><input type="text" name="so" inputmode="numeric" autocomplete="off" required maxlength="40" placeholder="' . esc_attr( $hint ) . '" value="' . esc_attr( $input ) . '"></label><button class="smb-trigger smb-trigger-red" type="submit">Dò các kỳ đã quay</button></form>';
	if ( '' === $input ) {
		return $html;
	}
	[ $nums, $extra ] = smb_vl_ticket( $game, $input );
	if ( ! $nums ) {
		return $html . smb_alert( 'Bộ số chưa đúng. Cần nhập: ' . esc_html( smb_lcfirst( $hint ) ) . '.' );
	}
	$rows = '';
	$won  = 0;
	$all  = smb_vl_draws( $game );
	foreach ( $all as $v ) {
		[ $same, $prize ] = smb_vl_match( $v, $nums, $extra );
		if ( '' !== $prize && $won++ < 30 ) {
			$rows .= '<tr><th scope="row"><a href="' . esc_url( smb_url_vietlott( $game, $v['d'] ) ) . '">' . esc_html( smb_t_date( $v['d'] ) ) . '</a><small>Kỳ ' . esc_html( $v['ky'] ) . '</small></th><td>' . ( 'digits' === $g['type'] ? smb_vl_trios( $v['pr']['db'] ?? array() ) : smb_vl_balls( $v, true ) ) . '</td><td>' . (int) $same . '</td><td><strong class="smb-win">' . esc_html( $prize ) . '</strong></td></tr>';
		}
	}
	$say = 'Bộ số ' . implode( ' ', $nums ) . ( '' !== $extra ? ' | ' . $extra : '' ) . ( $won ? ' trúng ' . $won . ' lần' : ' chưa trúng giải nào' ) . ' trong ' . count( $all ) . ' kỳ ' . $g['name'] . ' gần nhất.';
	return $html . '<p class="smb-signal' . ( $won ? ' smb-has-win' : '' ) . '">' . esc_html( $say ) . '</p>' . ( $won ? smb_table( 'smb-table-rows', array( 'Ngày', 'Kết quả', 'Trùng', 'Giải' ), $rows ) : '' );
}

function smb_view_vietlott_hub(): string {
	$copy = smb_copy( 'vietlott_hub' );
	smb_seo_from_copy( $copy, array( 'canonical' => smb_url_vietlott() ) );
	$main  = smb_breadcrumbs( array( array( 'Vietlott', '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] );
	return smb_layout( $main . smb_vl_tabs( '' ) . smb_vl_cards( array_keys( smb_vl_games() ) ) );
}

function smb_view_vietlott( string $game ): string {
	$g      = smb_vl_games()[ $game ];
	$latest = smb_vl_draws( $game, 32 )[0] ?? null;
	$copy   = smb_copy( 'vietlott', array( 'game' => $game ) );
	if ( $latest ) {
		$copy['desc'] = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . smb_t_date_long( $latest['d'] ) . ': ' . smb_vl_summary( $latest ) . '. ' . $g['note'] . ', các kỳ trước và thống kê.';
	}
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => smb_url_vietlott( $game ),
			'noindex'   => isset( $_GET['so'] ),
		)
	);
	$main  = smb_breadcrumbs( array( array( 'Vietlott', smb_url_vietlott() ), array( $g['name'], '' ) ) );
	$main .= smb_page_head( $copy['h1'], $copy['lead'] ) . smb_vl_tabs( $game );
	$main .= $latest ? smb_vl_card( $latest, array( 'full' => true, 'live' => true ) ) : smb_empty( 'Chưa lấy được dữ liệu, vui lòng thử lại sau ít phút.' );
	$main .= smb_vl_check_block( $game ) . smb_vl_tally_block( $game );
	return smb_layout( $main . smb_more_section( 'vietlott', $game, 1, smb_section( 'Các kỳ ' . $g['name'] . ' trước' ) ) );
}

function smb_view_vietlott_date( string $game, string $date ): string {
	$g            = smb_vl_games()[ $game ];
	$list         = smb_vl_day( $game, $date );
	$copy         = smb_copy( 'vietlott', array( 'game' => $game, 'date' => $date, 'dated' => true ) );
	$none         = $g['name'] . ' không có kỳ quay ngày ' . smb_t_date( $date ) . '. Lịch quay: ' . smb_lcfirst( smb_vl_when( $game ) ) . '.';
	$copy['desc'] = $list
		? 'Kết quả Vietlott ' . $g['name'] . ' ' . smb_t_date_long( $date ) . ': ' . smb_vl_summary( $list[0] ) . ( count( $list ) > 1 ? '. Đủ ' . count( $list ) . ' kỳ quay trong ngày' : '' ) . '.'
		: $none;
	smb_seo_from_copy(
		$copy,
		array(
			'canonical' => 1 === count( $list ) && '' !== $list[0]['ky'] ? smb_url_vietlott_ky( $game, (string) $list[0]['ky'] ) : smb_url_vietlott( $game, $date ),
			'noindex'   => ! $list,
		)
	);
	$main  = smb_breadcrumbs( array( array( 'Vietlott', smb_url_vietlott() ), array( $g['name'], smb_url_vietlott( $game ) ), array( smb_t_date( $date ), '' ) ) );
	$main .= smb_page_head( $copy['h1'] );
	if ( ! $list ) {
		return smb_layout( $main . smb_empty( $none, '<p><a class="smb-trigger" href="' . esc_url( smb_url_vietlott( $game ) ) . '">Xem kỳ mới nhất</a></p>' ) );
	}
	if ( count( $list ) < 3 ) {
		foreach ( $list as $v ) {
			$main .= smb_vl_card( $v, array( 'full' => true, 'link' => false ) );
		}
		return smb_layout( $main );
	}
	$main .= smb_vl_card( $list[0], array( 'link' => false, 'full' => true ) );
	return smb_layout( $main . smb_section( count( $list ) . ' kỳ quay trong ngày' ) . smb_table( 'smb-table-hist smb-table-vlh', smb_vl_cols( $game ), implode( '', array_map( 'smb_vl_row', $list ) ) ) );
}

function smb_view_vietlott_ky( string $game, string $ky ): string {
	$g                   = smb_vl_games()[ $game ];
	[ $v, $prev, $next ] = smb_vl_draw( $game, $ky );
	$copy                = smb_copy( 'vietlott', array( 'game' => $game, 'date' => $v['d'], 'dated' => true ) );
	$copy['title']       = 'Kết quả ' . $g['name'] . ' kỳ ' . $ky . ' ngày ' . smb_t_date( $v['d'] );
	$copy['h1']          = $g['name'] . ' kỳ ' . $ky;
	$copy['desc']        = 'Kết quả Vietlott ' . $g['name'] . ' kỳ ' . $ky . ' ' . smb_t_date_long( $v['d'] ) . ': ' . smb_vl_summary( $v ) . '. Cơ cấu giải và số người trúng.';
	smb_seo_from_copy( $copy, array( 'canonical' => smb_url_vietlott_ky( $game, $ky ) ) );
	$main  = smb_breadcrumbs( array( array( 'Vietlott', smb_url_vietlott() ), array( $g['name'], smb_url_vietlott( $game ) ), array( 'Kỳ ' . $ky, '' ) ) );
	$main .= smb_page_head( $copy['h1'] );
	$main .= '<nav class="smb-datewalk smb-datewalk-sheetpage" aria-label="Chọn kỳ">'
		. ( $prev ? '<a rel="prev" href="' . esc_url( smb_url_vietlott_ky( $game, $prev['ky'] ) ) . '">‹ Kỳ ' . esc_html( $prev['ky'] ) . '</a>' : '<span></span>' )
		. '<strong>' . esc_html( smb_t_date( $v['d'] ) ) . '</strong>'
		. ( $next ? '<a rel="next" href="' . esc_url( smb_url_vietlott_ky( $game, $next['ky'] ) ) . '">Kỳ ' . esc_html( $next['ky'] ) . ' ›</a>' : '<span></span>' )
		. '</nav>';
	return smb_layout( $main . smb_vl_card( $v, array( 'full' => true ) ) );
}
