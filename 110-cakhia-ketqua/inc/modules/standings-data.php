<?php
defined( 'ABSPATH' ) || exit;
function ckkq_team_matches( $tid, $exclude = 0 ) {
	return array_values( array_filter(
		ckkq_fx_team_matches( [ $tid ] ),
		function ( $m ) use ( $exclude ) { return $m['id'] !== (int) $exclude; }
	) );
}

function ckkq_match_table_data( $m ) {
	static $memo = [];
	$key = ( $m['id'] ?? 0 ) . '-' . ( $m['eid'] ?? '' );
	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ];
	}
	$lid = (int) ( $m['league']['id'] ?? 0 );
	$out = [ 'st' => null, 'h' => null, 'a' => null, 'hrows' => [], 'arows' => [], 'hhist' => [], 'ahist' => [] ];
	if ( ! $lid || ! ckkq_has_standings( ckkq_league( $lid ) ?: [ 'id' => $lid ] ) ) {
		return $memo[ $key ] = $out;
	}
	$st = ckkq_standings( $lid, (int) ( $m['season'] ?? 0 ) ?: null );
	if ( ! $st ) {
		return $memo[ $key ] = $out;
	}
	$out['st'] = $st;
	$out['h'] = ckkq_team_row( $st['groups'], $m['home']['id'] );
	$out['a'] = ckkq_team_row( $st['groups'], $m['away']['id'] );
	$out['hrows'] = ckkq_team_rows( $st['groups'], $m['home']['id'] );
	$out['arows'] = ckkq_team_rows( $st['groups'], $m['away']['id'] );
	$out['hhist'] = ckkq_team_history( $lid, $m['home']['id'] );
	$out['ahist'] = ckkq_team_history( $lid, $m['away']['id'] );
	return $memo[ $key ] = $out;
}

function ckkq_row_stats( $r ) {
	if ( ! $r ) {
		return null;
	}
	$pl = max( 1, (int) $r['pl'] );
	$form = str_split( strtoupper( (string) $r['form'] ) );
	$fp = 0;
	foreach ( $form as $f ) {
		$fp += 'W' === $f ? 3 : ( 'D' === $f ? 1 : 0 );
	}
	return [
		'rk' => (int) $r['rk'],
		'size' => (int) ( $r['size'] ?? 0 ),
		'pl' => (int) $r['pl'],
		'w' => (int) $r['w'],
		'd' => (int) $r['d'],
		'l' => (int) $r['l'],
		'gf' => (int) $r['gf'],
		'ga' => (int) $r['ga'],
		'gd' => (int) $r['gd'],
		'pts' => (int) $r['pts'],
		'ppg' => round( $r['pts'] / $pl, 2 ),
		'gfpg' => round( $r['gf'] / $pl, 2 ),
		'gapg' => round( $r['ga'] / $pl, 2 ),
		'wpct' => round( 100 * $r['w'] / $pl ),
		'dpct' => round( 100 * $r['d'] / $pl ),
		'lpct' => round( 100 * $r['l'] / $pl ),
		'form' => array_values( array_filter( $form ) ),
		'fpts' => $fp,
		'desc' => (string) $r['desc'],
		'group' => (string) ( $r['group'] ?? '' ),
	];
}

function ckkq_form_vi( $form ) {
	return implode( '', array_map(
		function ( $f ) { return [ 'W' => 'T', 'D' => 'H', 'L' => 'B' ][ $f ] ?? $f; },
		(array) $form
	) );
}

