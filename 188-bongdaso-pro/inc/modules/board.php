<?php
defined( 'ABSPATH' ) || exit;

function bdp_price_row( array $m ): string {
	return '<tr><td class="bdp-valuations-time">' . bdp_mk_when( $m ) . '</td><td class="bdp-valuations-match">' . bdp_mk_teams( $m )
		. '</td>' . bdp_mk_tds( $m, 'ou' ) . bdp_mk_tds( $m, 'mw' ) . bdp_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'bdp_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => bdp_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'bdp_price_row',
			'',
			11
		);
		return bdp_mk_board( $date, $rest, $group, bdp_mk_table(
			array(),
			bdp_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'bdp_price_row',
			'bdp-by-head',
			11
		) );
	},
	10,
	3
);

function bdp_index(): array {
	$rows = array();
	foreach ( bdp_mk_season() as $s ) {
		$n = $s['sum']['played'];
		if ( $n < 10 ) {
			continue;
		}
		$share = array_map( fn ( $k ) => $s['sum'][ $k ] * 100 / $n, array(
			'home' => 'home',
			'draw' => 'draw',
			'away' => 'away',
			'over' => 'over',
			'btts' => 'btts'
		) );
		$rows[] = $share + array(
			'goals' => $s['sum']['goals'] / $n,
			'n' => $n,
			'total' => $s['sum']['total'],
			'league' => $s['league'],
			'season' => $s['season'],
			'top' => $s['attack'][0] ?? null
		);
	}
	return $rows;
}

function bdp_extremes( array $index ): string {
	$html = '';
	foreach (
		array(
			array( 'Nhiều bàn nhất', 'goals', 1, 'bàn mỗi trận' ),
			array( 'Ít bàn nhất', 'goals', -1, 'bàn mỗi trận' ),
			array( 'Sân nhà mạnh nhất', 'home', 1, 'số trận chủ nhà thắng' ),
			array( 'Hòa nhiều nhất', 'draw', 1, 'số trận kết thúc hòa' ),
		) as [ $title, $key, $sign, $unit ]
	) {
		usort( $index, fn ( $a, $b ) => $sign * ( $b[ $key ] <=> $a[ $key ] ) );
		$r = $index[0];
		$value = $key === 'goals' ? bdp_dec( $r[ $key ], 2 ) : round( $r[ $key ] ) . '%';
		$html .= '<li><h3>' . $title . '</h3><b>' . esc_html( $value ) . '</b><small>' . $unit . '</small><a href="'
			. esc_url( bdp_league_url( $r['league'] ) ) . '">'
			. bdp_img( 'leagues', $r['league']['logo'], 'Logo ' . $r['league']['name'], 24 )
			. esc_html( $r['league']['short'] ) . '</a></li>';
	}
	return '<ul class="bdp-extremes">' . $html . '</ul>';
}

function bdp_index_card( array $r ): string {
	$pct = fn ( string $k ) => (int) round( $r[ $k ] );
	$top = $r['top'];
	$away = 100 - $pct( 'home' ) - $pct( 'draw' );
	return '<article class="bdp-index"><header><a href="' . esc_url( bdp_league_url( $r['league'] ) ) . '">'
		. bdp_img( 'leagues', $r['league']['logo'], 'Logo ' . $r['league']['name'], 32 ) . '<span><b>'
		. esc_html( $r['league']['name'] ) . '</b><small>'
		. esc_html( $r['season'] . ' · ' . $r['n'] . '/' . $r['total'] . ' trận' ) . '</small></span></a><strong>'
		. esc_html( bdp_dec( $r['goals'], 2 ) ) . '<small>bàn/trận</small></strong></header>'
		. '<p class="bdp-split" style="--bdp-h:' . $pct( 'home' ) . '%;--bdp-d:' . $pct( 'draw' ) . '%"><span>'
		. $pct( 'home' ) . '%<small>Chủ</small></span><span>' . $pct( 'draw' ) . '%<small>Hòa</small></span><span>'
		. $away . '%<small>Khách</small></span></p>' . '<dl><div><dt>Trên 2,5 bàn</dt><dd>' . $pct( 'over' )
		. '%</dd></div><div><dt>Hai đội ghi bàn</dt><dd>' . $pct( 'btts' ) . '%</dd></div></dl>'
		. (
			$top
				? '<footer>' . bdp_img( 'teams', $top['team']['logo'], 'Logo ' . $top['team']['name'], 20 ) . '<span>'
					. esc_html( $top['team']['name'] ) . '</span><b>' . (int) $top['gf'] . ' bàn / ' . (int) $top['pl']
					. ' trận</b></footer>'
				: ''
		) . '</article>';
}
