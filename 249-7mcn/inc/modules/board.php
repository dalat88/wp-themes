<?php
defined( 'ABSPATH' ) || exit;

function mcn_price_row( array $m ): string {
	return '<tr><td class="mcn-tariff-time">' . mcn_mk_when( $m ) . '</td><td class="mcn-tariff-match">' . mcn_mk_teams( $m )
		. '</td>' . mcn_mk_tds( $m, 'ou' ) . mcn_mk_tds( $m, 'mw' ) . mcn_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'mcn_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => mcn_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'mcn_price_row',
			'',
			11
		);
		return mcn_mk_board( $date, $rest, $group, mcn_mk_table(
			array(),
			mcn_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'mcn_price_row',
			'mcn-by-head',
			11
		) );
	},
	10,
	3
);

function mcn_league_menu( array $groups ): string {
	$count = array();
	foreach ( $groups as $g ) {
		$count[ $g['league']['id'] ] = count( $g['matches'] );
	}
	$row = fn ( array $l, int $n ) => '<li><a href="' . esc_url( mcn_league_url( $l ) ) . '">'
		. mcn_img( 'leagues', $l['logo'], 'Logo ' . $l['name'], 18 ) . '<span>' . esc_html( $l['name'] ) . '</span>'
		. ( $n ? '<b>' . $n . '</b>' : '' ) . '</a></li>';
	$top = $more = '';
	foreach ( mcn_featured() as $id => $l ) {
		$top .= $row( $l, $count[ $id ] ?? 0 );
		unset( $count[ $id ] );
	}
	foreach ( array_slice( array_filter( $groups, fn ( $g ) => isset( $count[ $g['league']['id'] ] ) ), 0, 18 ) as $g ) {
		$more .= $row( $g['league'], count( $g['matches'] ) );
	}
	return mcn_card( 'Giải hàng đầu', '<ul class="mcn-lmenu">' . $top . '</ul>', mcn_url( 'leagues' ), 'Mọi giải' )
		. ( $more === '' ? '' : mcn_card( 'Đá hôm nay', '<ul class="mcn-lmenu">' . $more . '</ul>' ) );
}
