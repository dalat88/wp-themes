<?php
defined( 'ABSPATH' ) || exit;

function kqb_price_row( array $m ): string {
	return '<tr><td class="kqb-figures-time">' . kqb_mk_when( $m ) . '</td><td class="kqb-figures-match">' . kqb_mk_teams( $m )
		. '</td>' . kqb_mk_tds( $m, 'ou' ) . kqb_mk_tds( $m, 'mw' ) . kqb_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'kqb_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kqb_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kqb_price_row',
			'',
			11
		);
		return kqb_mk_board( $date, $rest, $group, kqb_mk_table(
			array(),
			kqb_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kqb_price_row',
			'kqb-sta-head',
			11
		) );
	},
	10,
	3
);

function kqb_finished( int $offset ): array {
	$feed = kqb_match_feed( 'fixtures/' . kqb_today( 'Ymd', $offset ) . '.json' );
	if ( is_wp_error( $feed ) ) {
		return array( array(), array() );
	}
	return array(
		array_values( array_filter( $feed['matches'], fn ( $m ) => kqb_state( $m ) === 'done' && $m['gh'] !== null ) ),
		$feed['leagues']
	);
}

function kqb_result_line( array $m ): string {
	$home = $m['gh'] > $m['ga'] ? ' class="kqb-sta-won"' : '';
	$away = $m['ga'] > $m['gh'] ? ' class="kqb-sta-won"' : '';
	$half = $m['hth'] === null ? '' : '<small title="Hiệp 1">(' . (int) $m['hth'] . '-' . (int) $m['hta'] . ')</small>';
	return '<li><a href="' . esc_url( kqb_match_url( $m ) ) . '"><span' . $home . '>' . esc_html( $m['home']['name'] )
		. '</span><b>' . (int) $m['gh'] . '-' . (int) $m['ga'] . '</b><span' . $away . '>'
		. esc_html( $m['away']['name'] ) . '</span>' . $half . '</a></li>';
}

function kqb_results_sheet( array $matches, array $leagues, int $limit ): string {
	$html = '';
	$shown = 0;
	foreach ( kqb_group_by_league( $matches, $leagues ) as $g ) {
		if ( $shown >= $limit ) {
			break;
		}
		$shown += count( $g['matches'] );
		$html .= '<section>' . kqb_league_head( $g['league'] ) . '<ul>'
			. implode( '', array_map( 'kqb_result_line', $g['matches'] ) ) . '</ul></section>';
	}
	return $html === '' ? kqb_empty( 'Chưa có trận nào kết thúc.' ) : '<div class="kqb-sheet">' . $html . '</div>';
}

function kqb_results_digest( array $matches ): string {
	$n = count( $matches );
	$goals = array_sum( array_map( fn ( $m ) => $m['gh'] + $m['ga'], $matches ) );
	$draws = count( array_filter( $matches, fn ( $m ) => $m['gh'] === $m['ga'] ) );
	$blank = count( array_filter( $matches, fn ( $m ) => $m['gh'] + $m['ga'] === 0 ) );
	$cells = array( 'trận đã xong' => $n, 'bàn thắng' => $goals, 'trận hòa' => $draws, 'trận 0-0' => $blank );
	return '<dl class="kqb-digest">'
		. implode( '', array_map(
			fn ( $label, $v ) => '<div><dd>' . (int) $v . '</dd><dt>' . esc_html( $label ) . '</dt></div>',
			array_keys( $cells ),
			$cells
		) ) . '</dl>';
}

function kqb_goal_feasts( array $matches, int $limit ): string {
	usort(
		$matches,
		fn ( $a, $b ) => array( $b['gh'] + $b['ga'], $a['id'] ) <=> array( $a['gh'] + $a['ga'], $b['id'] )
	);
	return kqb_card(
		'Nhiều bàn nhất',
		'<ul class="kqb-feasts">' . implode( '', array_map( 'kqb_result_line', array_slice( $matches, 0, $limit ) ) )
			. '</ul>'
	);
}
