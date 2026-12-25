<?php
defined( 'ABSPATH' ) || exit;

function skn_price_row( array $m ): string {
	return '<tr><td class="skn-pricelist-time">' . skn_mk_when( $m ) . '</td><td class="skn-pricelist-match">' . skn_mk_teams( $m )
		. '</td>' . skn_mk_tds( $m, 'ou' ) . skn_mk_tds( $m, 'mw' ) . skn_mk_tds( $m, 'ah' ) . '</tr>';
}

function skn_price_table( array $rows ): string {
	return skn_mk_table(
		$rows,
		skn_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'skn_price_row',
		'',
		11
	);
}

add_filter(
	'skn_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => skn_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'skn_price_row',
			'',
			11
		);
		return skn_mk_board( $date, $rest, $group, skn_mk_table(
			array(),
			skn_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'skn_price_row',
			'skn-by-head',
			11
		) );
	},
	10,
	3
);

function skn_gap( array $m ): float {
	$mw = array_filter( array_map( fn ( $s ) => $s['mw'][0] ?? array(), $m['src'] ) );
	if ( count( $mw ) < 2 ) {
		return 0.0;
	}
	$gap = 0.0;
	foreach ( array( 0, 1, 2 ) as $i ) {
		$side = array_filter( array_map( fn ( $p ) => (float) ( $p[ $i ] ?? 0 ), $mw ) );
		$gap = max( $gap, $side ? ( max( $side ) / min( $side ) - 1 ) * 100 : 0 );
	}
	return $gap;
}

function skn_gap_list( array $rows, int $limit ): string {
	$gaps = array();
	foreach ( skn_mk_followed( $rows ) as $m ) {
		$gap = skn_gap( $m );
		if ( $gap >= 1 && $gap < 60 ) {
			$gaps[] = array( $gap, $m );
		}
	}
	usort( $gaps, fn ( $a, $b ) => array( $b[0], $a[1]['id'] ) <=> array( $a[0], $b[1]['id'] ) );
	$html = '';
	foreach ( array_slice( $gaps, 0, $limit ) as [ $gap, $m ] ) {
		$html .= '<li>' . skn_mk_when( $m ) . skn_mk_teams( $m ) . '<b>' . esc_html( number_format( $gap, 1, ',', '' ) )
			. '%</b></li>';
	}
	return $html === ''
		? ''
		: skn_card(
			'Các nguồn lệch nhau nhất',
			'<ol class="skn-gaps">' . $html
				. '</ol><p class="skn-pricelist-note">Chênh giữa giá cao nhất và thấp nhất của cùng một cửa 1X2.</p>',
			skn_url( 'compare' )
		);
}
