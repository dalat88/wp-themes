<?php
defined( 'ABSPATH' ) || exit;

function tyl_price_row( array $m ): string {
	return '<tr><td class="tyl-bazaar-time">' . tyl_mk_when( $m ) . '</td><td class="tyl-bazaar-match">' . tyl_mk_teams( $m )
		. '</td>' . tyl_mk_tds( $m, 'ou' ) . tyl_mk_tds( $m, 'mw' ) . tyl_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'tyl_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => tyl_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'tyl_price_row',
			'',
			11
		);
		return tyl_mk_board( $date, $rest, $group, tyl_mk_table(
			array(),
			tyl_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'tyl_price_row',
			'tyl-st-head',
			11
		) );
	},
	10,
	3
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_front_page() ) {
			wp_enqueue_script(
				'tyl-league-filter',
				tyl_asset_url( 'js/league-filter.js' ),
				array(),
				null,
				array( 'in_footer' => true, 'strategy' => 'defer' )
			);
		}
	},
	30
);

function tyl_flat_row( array $m ): string {
	return '<tr data-league="' . (int) $m['league'] . '"><td class="tyl-bazaar-time">' . tyl_mk_when( $m )
		. '</td><td class="tyl-bazaar-match">' . tyl_mk_teams( $m ) . '<small>' . esc_html( $m['league_rec']['short'] )
		. '</small></td>' . tyl_mk_tds( $m, 'ou' ) . tyl_mk_tds( $m, 'mw' ) . tyl_mk_tds( $m, 'ah' ) . '</tr>';
}

function tyl_flat_board( array $rows ): string {
	$leagues = array();
	foreach ( $rows as $m ) {
		$leagues[ $m['league'] ] ??= array( 'name' => $m['league_rec']['short'], 'n' => 0 );
		$leagues[ $m['league'] ]['n']++;
	}
	$chips = '<button type="button" aria-pressed="true" data-pick="">Tất cả</button>';
	foreach ( array_slice( $leagues, 0, 14, true ) as $id => $l ) {
		$chips .= '<button type="button" aria-pressed="false" data-pick="' . (int) $id . '">' . esc_html( $l['name'] )
			. ' <small>' . $l['n'] . '</small></button>';
	}
	usort( $rows, fn ( $a, $b ) => array( $a['ts'], $a['id'] ) <=> array( $b['ts'], $b['id'] ) );
	return '<div class="tyl-lgpick" role="group" aria-label="Lọc theo giải">' . $chips
		. '</div><div class="tyl-table"><div class="tyl-bazaar-wrap"><table class="tyl-bazaar"><colgroup><col class="tyl-bazaar-c1"><col class="tyl-bazaar-c2"><col span="9"></colgroup><thead>'
		. tyl_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ) . '</thead><tbody>'
		. implode( '', array_map( 'tyl_flat_row', $rows ) ) . '</tbody></table></div></div>';
}
