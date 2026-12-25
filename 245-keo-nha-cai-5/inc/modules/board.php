<?php
defined( 'ABSPATH' ) || exit;

function kni_price_row( array $m ): string {
	return '<tr><td class="kni-tariff-time">' . kni_mk_when( $m ) . '</td><td class="kni-tariff-match">' . kni_mk_teams( $m )
		. '</td>' . kni_mk_tds( $m, 'ou' ) . kni_mk_tds( $m, 'mw' ) . kni_mk_tds( $m, 'ah' ) . '</tr>';
}

function kni_price_table( array $rows ): string {
	return kni_mk_table(
		$rows,
		kni_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'kni_price_row',
		'',
		11
	);
}

add_filter(
	'kni_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kni_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kni_price_row',
			'',
			11
		);
		return kni_mk_board( $date, $rest, $group, kni_mk_table(
			array(),
			kni_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kni_price_row',
			'kni-so-head',
			11
		) );
	},
	10,
	3
);

function kni_agenda_row( array $m ): string {
	$line = fn ( string $mk ) => kni_mk_cells( $m, $mk )[0] ?? '';
	return '<li><a href="' . esc_url( kni_match_url( $m ) ) . '"><time>' . esc_html( kni_time( $m['ts'] ) )
		. '</time><span><b>' . esc_html( $m['home']['name'] ) . '</b><b>' . esc_html( $m['away']['name'] )
		. '</b><small>' . esc_html( $m['league_rec']['short'] ) . '</small></span></a><em>' . $line( 'ah' )
		. $line( 'ou' ) . '</em></li>';
}

function kni_agenda( int $limit ): string {
	$html = '';
	$names = array( 'Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy' );
	for ( $d = 0; $d < 5; $d++ ) {
		$rows = array_filter( kni_mk_day( kni_today( 'Ymd', $d ) ), fn ( $m ) => $m['ts'] > time() );
		$n = count( $rows );
		usort(
			$rows,
			fn ( $a, $b ) => array( kni_mk_rank( $a ), $a['ts'], $a['id'] ) <=> array( kni_mk_rank( $b ), $b['ts'], $b['id'] )
		);
		$rows = array_slice( $rows, 0, $limit );
		usort( $rows, fn ( $a, $b ) => array( $a['ts'], $a['id'] ) <=> array( $b['ts'], $b['id'] ) );
		$html .= '<section class="kni-daycell' . ( $d ? '' : ' kni-so-today' ) . '"><h2><a href="'
			. esc_url( kni_url( 'odds', kni_today( 'Y-m-d', $d ) ) ) . '"><strong>' . esc_html( kni_today( 'd', $d ) )
			. '</strong><span>' . esc_html( $d ? $names[ (int) kni_today( 'w', $d ) ] : 'Hôm nay' ) . '<small>' . $n
			. ' trận có kèo</small></span></a></h2>'
			. ( $rows ? '<ul>' . implode( '', array_map( 'kni_agenda_row', $rows ) ) . '</ul>' : '<p>Chưa có kèo.</p>' )
			. '</section>';
	}
	return '<div class="kni-agenda">' . $html . '</div>';
}
