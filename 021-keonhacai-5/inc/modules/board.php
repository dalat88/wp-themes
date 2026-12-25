<?php
defined( 'ABSPATH' ) || exit;

const KNA_FIVE = array( 39, 140, 135, 78, 61 );

function kna_price_row( array $m, array $markets = array( 'ou', 'mw', 'ah' ) ): string {
	return '<tr><td class="kna-figures-time">' . kna_mk_when( $m ) . '</td><td class="kna-figures-match">' . kna_mk_teams( $m )
		. '</td>' . implode( '', array_map( fn ( $mk ) => kna_mk_tds( $m, $mk ), $markets ) ) . '</tr>';
}

function kna_price_table( array $rows ): string {
	$handicap = (bool) array_filter( $rows, fn ( $m ) => (bool) kna_mk_cells( $m, 'ah' ) );
	$markets = $handicap ? array( 'ou', 'mw', 'ah' ) : array( 'ou', 'mw' );
	return kna_mk_table(
		$rows,
		kna_mk_head( array( 'Giờ', 'Trận đấu' ), $markets ),
		fn ( $m ) => kna_price_row( $m, $markets ),
		$handicap ? '' : 'kna-when-short',
		$handicap ? 11 : 8
	);
}

add_filter(
	'kna_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kna_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kna_price_row',
			'',
			11
		);
		return kna_mk_board( $date, $rest, $group, kna_mk_table(
			array(),
			kna_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kna_price_row',
			'kna-when-head',
			11
		) );
	},
	10,
	3
);

function kna_five_ranks( int $league ): array {
	$table = kna_standings( $league );
	$out = array();
	foreach ( is_wp_error( $table ) ? array() : $table['groups'] as $group ) {
		foreach ( $group['rows'] as $row ) {
			$out[ (int) $row['tid'] ] = (int) $row['rk'];
		}
	}
	return $out;
}

function kna_five_row( array $m, array $ranks ): string {
	$team = fn ( array $t ) => '<span>' . esc_html( $t['name'] )
		. ( isset( $ranks[ (int) $t['id'] ] ) ? ' <i title="Thứ hạng">' . $ranks[ (int) $t['id'] ] . '</i>' : '' )
		. '</span>';
	$prices = '';
	foreach ( array( 'ah' => 'Chấp', 'ou' => 'T/X' ) as $mk => $label ) {
		$cells = isset( $m['odds'] ) ? kna_mk_cells( $m, $mk ) : array();
		$prices .= $cells ? '<p><small>' . $label . '</small>' . implode( '', $cells ) . '</p>' : '';
	}
	return '<li><a href="' . esc_url( kna_match_url( $m ) ) . '">' . kna_mk_when( $m ) . $team( $m['home'] )
		. $team( $m['away'] ) . '</a>' . $prices . '</li>';
}

function kna_five_ahead( int $league, int $limit ): array {
	$season = kna_season( $league );
	return is_wp_error( $season )
		? array()
		: array_slice(
			array_values( array_filter(
				$season['fixtures'],
				fn ( $m ) => 'ns' === kna_state( $m ) && $m['ts'] > time()
			) ),
			0,
			$limit
		);
}

function kna_five_columns( array $rows, int $limit ): string {
	$all = kna_featured();
	$quiet = array_filter(
		KNA_FIVE,
		fn ( $id ) => ! in_array( $id, array_map( 'intval', array_column( $rows, 'league' ) ), true )
			&& kna_league( $id )
	);
	KNA_API::prefetch( array_merge(
		array_map( fn ( $id ) => 'standings/' . $id . '.json', KNA_FIVE ),
		array_map( fn ( $id ) => 'leagues/' . $id . '/' . kna_league( $id )['season'] . '.json', $quiet )
	) );
	$html = '';
	foreach ( KNA_FIVE as $id ) {
		$l = $all[ $id ] ?? null;
		if ( ! $l ) {
			continue;
		}
		$ranks = kna_five_ranks( $id );
		$list = array_slice( array_values( array_filter( $rows, fn ( $m ) => (int) $m['league'] === $id ) ), 0, $limit );
		$note = $list ? '' : '<p class="kna-fcol-rest">Chưa có kèo. Lịch gần nhất:</p>';
		$list = $list ?: kna_five_ahead( $id, $limit );
		$html .= '<section class="kna-fcol"><h2><a href="' . esc_url( kna_league_url( $l ) ) . '">'
			. kna_img( 'leagues', $l['logo'], 'Logo ' . $l['name'], 34 ) . esc_html( $l['short'] ) . '</a></h2>'
			. (
				$list
					? $note . '<ul>' . implode( '', array_map( fn ( $m ) => kna_five_row( $m, $ranks ), $list ) )
						. '</ul>'
					: '<p class="kna-fcol-rest">Chưa có lịch đấu mới.</p>'
			) . '</section>';
	}
	return '<div class="kna-fcols">' . $html . '</div>';
}
