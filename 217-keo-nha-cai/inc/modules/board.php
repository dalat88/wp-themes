<?php
defined( 'ABSPATH' ) || exit;

function knk_price_row( array $m ): string {
	return '<tr><td class="knk-valuations-time">' . knk_mk_when( $m ) . '</td><td class="knk-valuations-match">' . knk_mk_teams( $m )
		. '</td>' . knk_mk_tds( $m, 'ou' ) . knk_mk_tds( $m, 'mw' ) . knk_mk_tds( $m, 'ah' ) . '</tr>';
}

function knk_price_table( array $rows ): string {
	return knk_mk_table(
		$rows,
		knk_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'knk_price_row',
		'',
		11
	);
}

add_filter(
	'knk_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => knk_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'knk_price_row',
			'',
			11
		);
		return knk_mk_board( $date, $rest, $group, knk_mk_table(
			array(),
			knk_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'knk_price_row',
			'knk-so-head',
			11
		) );
	},
	10,
	3
);

function knk_by_league( array $rows ): array {
	$out = array();
	foreach ( $rows as $m ) {
		$out[ $m['league'] ][] = $m;
	}
	return $out;
}

function knk_league_index( array $leagues ): string {
	$html = '';
	foreach ( $leagues as $id => $rows ) {
		$l = $rows[0]['league_rec'];
		$html .= '<li><a href="#knk-keo-' . (int) $id . '">'
			. knk_img( 'leagues', $l['logo'], 'Logo ' . $l['name'], 20 ) . '<span>' . esc_html( $l['name'] )
			. '</span><b>' . count( $rows ) . '</b></a></li>';
	}
	return '<nav class="knk-index" aria-label="Giải có kèo"><h2>Chọn giải</h2><ul>' . $html
		. '</ul><a class="knk-index-all" href="' . esc_url( knk_url( 'odds' ) ) . '">Bảng kèo mọi giải</a></nav>';
}

function knk_league_boards( array $leagues ): string {
	$html = '';
	$no = 0;
	foreach ( $leagues as $id => $rows ) {
		$l = $rows[0]['league_rec'];
		$html .= '<details class="knk-fold" id="knk-keo-' . (int) $id . '"' . ( $no++ < 4 ? ' open' : '' )
			. '><summary>' . knk_img( 'leagues', $l['logo'], 'Logo ' . $l['name'], 24 ) . '<b>' . esc_html( $l['name'] )
			. '</b><small>' . count( $rows ) . ' trận</small></summary><div class="knk-scoreboard">'
			. knk_price_table( array_slice( $rows, 0, 12 ) ) . '</div></details>';
	}
	return $html;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_front_page() ) {
			wp_enqueue_script( 'knk-fold', knk_asset_url( 'js/fold.js' ), array(), null, array(
				'in_footer' => true,
				'strategy' => 'defer'
			) );
		}
	},
	30
);
