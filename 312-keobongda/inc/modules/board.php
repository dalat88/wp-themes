<?php
defined( 'ABSPATH' ) || exit;

function kbo_price_row( array $m ): string {
	return '<tr><td class="kbo-pricing-time">' . kbo_mk_when( $m ) . '</td><td class="kbo-pricing-match">' . kbo_mk_teams( $m )
		. '</td>' . kbo_mk_tds( $m, 'ou' ) . kbo_mk_tds( $m, 'mw' ) . kbo_mk_tds( $m, 'ah' ) . '</tr>';
}

function kbo_price_table( array $rows ): string {
	return kbo_mk_table(
		$rows,
		kbo_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'kbo_price_row',
		'',
		11
	);
}

add_filter(
	'kbo_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kbo_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kbo_price_row',
			'',
			11
		);
		return kbo_mk_board( $date, $rest, $group, kbo_mk_table(
			array(),
			kbo_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kbo_price_row',
			'kbo-at-head',
			11
		) );
	},
	10,
	3
);

function kbo_has_table( array $l ): bool {
	return str_contains( implode( '', kbo_league_seasons( kbo_league( (int) $l['id'] ) ?? $l ) ), 'B' );
}

function kbo_league_tabs( array $rows, int $limit ): string {
	$leagues = array();
	foreach ( $rows as $m ) {
		$leagues[ $m['league'] ][] = $m;
	}
	$tabs = $panels = '';
	foreach ( array_slice( $leagues, 0, $limit, true ) as $id => $list ) {
		$l = $list[0]['league_rec'];
		$on = $tabs === '';
		$tabs .= '<button type="button" role="tab" id="kbo-giai-' . $id . '-tab" aria-controls="kbo-giai-' . $id
			. '" aria-selected="' . ( $on ? 'true' : 'false' ) . '"' . ( $on ? '' : ' tabindex="-1"' ) . '>'
			. kbo_img( 'leagues', $l['logo'], 'Logo ' . $l['name'], 30 ) . '<b>' . esc_html( $l['short'] )
			. '</b><small>' . count( $list ) . ' trận</small></button>';
		$panels .= '<div class="kbo-scoreboard" role="tabpanel" id="kbo-giai-' . $id . '" aria-labelledby="kbo-giai-' . $id
			. '-tab"' . ( $on ? '' : ' hidden' ) . '>' . kbo_price_table( array_slice( $list, 0, 14 ) )
			. '<p class="kbo-contests-rest">' . ( kbo_has_table( $l ) ? '<a href="' . esc_url( kbo_standings_url( $l ) ) . '">Bảng xếp hạng '
			. esc_html( $l['name'] ) . '</a>' : '' ) . '<a href="' . esc_url( kbo_league_url( $l ) )
			. '">Lịch và kết quả của giải</a></p></div>';
	}
	return $tabs === ''
		? ''
		: '<section class="kbo-module kbo-contests" data-tabs><div class="kbo-contests-beam" role="tablist" aria-label="Chọn giải">'
			. $tabs . '</div>' . $panels . '</section>';
}
