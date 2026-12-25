<?php
defined( 'ABSPATH' ) || exit;

function bds_price_row( array $m ): string {
	return '<tr><td class="bds-figures-time">' . bds_mk_when( $m ) . '</td><td class="bds-figures-match">' . bds_mk_teams( $m )
		. '</td>' . bds_mk_tds( $m, 'ou' ) . bds_mk_tds( $m, 'mw' ) . bds_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'bds_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => bds_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'bds_price_row',
			'',
			11
		);
		return bds_mk_board( $date, $rest, $group, bds_mk_table(
			array(),
			bds_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'bds_price_row',
			'bds-be-head',
			11
		) );
	},
	10,
	3
);

function bds_fact( string $value, string $label, string $note ): string {
	return '<li><b>' . esc_html( $value ) . '</b><span>' . esc_html( $label ) . '</span><small>' . esc_html( $note )
		. '</small></li>';
}

function bds_facts( array $matches ): string {
	$count = bds_count_states( $matches );
	$done = array_filter( $matches, fn ( $m ) => bds_state( $m ) === 'done' && $m['gh'] !== null );
	$goals = array_sum( array_map( fn ( $m ) => $m['gh'] + $m['ga'], $done ) );
	$sum = array( 'played' => 0, 'goals' => 0, 'btts' => 0 );
	foreach ( bds_mk_season() as $s ) {
		foreach ( $sum as $k => $v ) {
			$sum[ $k ] = $v + $s['sum'][ $k ];
		}
	}
	$n = max( 1, $sum['played'] );
	return '<ul class="bds-facts">'
		. bds_fact( (string) $count['all'], 'trận hôm nay', $count['live'] . ' trận đang đá' )
		. bds_fact( (string) $goals, 'bàn đã ghi hôm nay', 'trong ' . count( $done ) . ' trận đã xong' )
		. bds_fact(
			number_format( $sum['goals'] / $n, 2, ',', '' ),
			'bàn mỗi trận mùa này',
			'tính trên ' . number_format( $sum['played'], 0, ',', '.' ) . ' trận các giải lớn'
		) . bds_fact( round( $sum['btts'] * 100 / $n ) . '%', 'trận hai đội cùng ghi bàn', 'cùng số trận ở ô bên' )
		. '</ul>';
}

function bds_goal_chart( int $limit ): string {
	$rows = array_filter( bds_mk_season(), fn ( $s ) => $s['sum']['played'] >= 10 );
	uasort(
		$rows,
		fn ( $a, $b ) => $b['sum']['goals'] / $b['sum']['played'] <=> $a['sum']['goals'] / $a['sum']['played']
	);
	$html = '';
	foreach ( array_slice( $rows, 0, $limit ) as $s ) {
		$avg = $s['sum']['goals'] / $s['sum']['played'];
		$html .= '<li style="--bds-v:' . round( $avg * 25, 1 ) . '%"><a href="'
			. esc_url( bds_league_url( $s['league'] ) ) . '">'
			. bds_img( 'leagues', $s['league']['logo'], 'Logo ' . $s['league']['name'], 20 ) . '<span>'
			. esc_html( $s['league']['short'] ) . '</span></a><i></i><b>'
			. esc_html( number_format( $avg, 2, ',', '' ) ) . '</b></li>';
	}
	return $html === ''
		? ''
		: bds_card( 'Bàn thắng mỗi trận theo giải', '<ol class="bds-goalbars">' . $html . '</ol>', bds_url( 'trends' ) );
}
