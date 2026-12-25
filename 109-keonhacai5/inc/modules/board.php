<?php
defined( 'ABSPATH' ) || exit;

function knm_price_row( array $m ): string {
	return '<tr><td class="knm-figures-time">' . knm_mk_when( $m ) . '</td><td class="knm-figures-match">' . knm_mk_teams( $m )
		. '</td>' . knm_mk_tds( $m, 'ou' ) . knm_mk_tds( $m, 'mw' ) . knm_mk_tds( $m, 'ah' ) . '</tr>';
}

function knm_price_table( array $rows ): string {
	return knm_mk_table(
		$rows,
		knm_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'knm_price_row',
		'',
		11
	);
}

add_filter(
	'knm_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => knm_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'knm_price_row',
			'',
			11
		);
		return knm_mk_board( $date, $rest, $group, knm_mk_table(
			array(),
			knm_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'knm_price_row',
			'knm-by-head',
			11
		) );
	},
	10,
	3
);

function knm_tile( array $m, int $no ): string {
	$team = fn ( array $t ) => '<span>' . knm_img( 'teams', $t['logo'], 'Logo ' . $t['name'], 40 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$ah = knm_mk_cells( $m, 'ah' );
	$ou = knm_mk_cells( $m, 'ou' );
	$mw = knm_mk_cells( $m, 'mw' );
	return '<li><article class="knm-tile"><p class="knm-tile-upper"><b>' . $no . '</b>' . knm_mk_when( $m )
		. '</p><a href="' . esc_url( knm_match_url( $m ) ) . '">' . $team( $m['home'] ) . $team( $m['away'] ) . '</a>'
		. '<dl><div><dt>Chấp</dt><dd>' . ( $ah ? implode( '', $ah ) : '—' ) . '</dd></div><div><dt>Tài xỉu</dt><dd>'
		. ( $ou ? implode( '', $ou ) : '—' ) . '</dd></div><div><dt>1X2</dt><dd>' . ( $mw ? implode( '', $mw ) : '—' )
		. '</dd></div></dl><small>' . esc_html( $m['league_rec']['short'] ) . '</small></article></li>';
}
