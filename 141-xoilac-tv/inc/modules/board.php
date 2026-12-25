<?php
defined( 'ABSPATH' ) || exit;

const XLT_EPG_SLOTS = 16;
const XLT_EPG_SLOT = 1800;
const XLT_EPG_LENGTH = 4;

function xlt_price_row( array $m ): string {
	return '<tr><td class="xlt-trading-time">' . xlt_mk_when( $m ) . '</td><td class="xlt-trading-match">' . xlt_mk_teams( $m )
		. '</td>' . xlt_mk_tds( $m, 'ou' ) . xlt_mk_tds( $m, 'mw' ) . xlt_mk_tds( $m, 'ah' ) . '</tr>';
}

function xlt_price_table( array $rows ): string {
	return xlt_mk_table(
		$rows,
		xlt_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'xlt_price_row',
		'',
		11
	);
}

add_filter(
	'xlt_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => xlt_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'xlt_price_row',
			'',
			11
		);
		return xlt_mk_board( $date, $rest, $group, xlt_mk_table(
			array(),
			xlt_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'xlt_price_row',
			'xlt-by-head',
			11
		) );
	},
	10,
	3
);

function xlt_channel( array $e, int $number ): string {
	$team = fn ( array $t ) => '<span>' . xlt_stream_img( $t['logo'], 'Logo ' . $t['name'], 44 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$names = array_slice( array_filter( array_column( $e['streams'], 'name' ) ), 0, 2 );
	return '<a class="xlt-channel" href="' . esc_url( xlt_stream_url( $e ) ) . '"><p><em>Kênh ' . $number
		. '</em><small>' . esc_html( $e['sport_label'] ) . '</small></p><div>' . $team( $e['home'] ) . '<strong>'
		. ( $e['score'] ? esc_html( $e['score'][0] . '-' . $e['score'][1] ) : 'vs' ) . '</strong>' . $team( $e['away'] )
		. '</div>' . '<footer><span>' . esc_html( $e['league']['name'] ) . '</span>'
		. ( $names ? '<small>' . esc_html( implode( ', ', $names ) ) . '</small>' : '' ) . '</footer></a>';
}

function xlt_epg_lanes( array $events, int $start ): array {
	$ends = $out = array();
	foreach ( $events as $e ) {
		$from = (int) floor( ( $e['ts'] - $start ) / XLT_EPG_SLOT );
		$to = min( XLT_EPG_SLOTS, $from + XLT_EPG_LENGTH );
		$from = max( 0, $from );
		if ( $to <= $from ) {
			continue;
		}
		$lane = 0;
		while ( ( $ends[ $lane ] ?? 0 ) > $from ) {
			$lane++;
		}
		$ends[ $lane ] = $to;
		$out[] = array( $e, $from + 1, $to - $from, $lane + 1 );
	}
	return $out;
}

function xlt_epg( array $events, int $sports, int $lanes ): string {
	$start = intdiv( time(), XLT_EPG_SLOT ) * XLT_EPG_SLOT;
	$rows = array();
	foreach ( $events as $e ) {
		if ( $e['ts'] > $start - XLT_EPG_LENGTH * XLT_EPG_SLOT && $e['ts'] < $start + XLT_EPG_SLOTS * XLT_EPG_SLOT ) {
			$rows[ $e['sport'] ][] = $e;
		}
	}
	uksort(
		$rows,
		fn ( $a, $b ) => array(
			$a !== 'football',
			-count( $rows[ $a ] )
		) <=> array( $b !== 'football', -count( $rows[ $b ] ) )
	);
	if ( ! $rows ) {
		return '';
	}
	$head = $body = '';
	for ( $i = 0; $i < XLT_EPG_SLOTS; $i += 2 ) {
		$head .= '<time>' . esc_html( xlt_time( $start + $i * XLT_EPG_SLOT ) ) . '</time>';
	}
	foreach ( array_slice( $rows, 0, $sports, true ) as $list ) {
		$blocks = '';
		$left = 0;
		foreach ( xlt_epg_lanes( $list, $start ) as [ $e, $col, $span, $lane ] ) {
			if ( $lane > $lanes ) {
				$left++;
				continue;
			}
			$blocks .= '<a href="' . esc_url( xlt_stream_url( $e ) ) . '" style="--xlt-c:' . $col . ';--xlt-s:' . $span
				. ';--xlt-l:' . $lane . '"' . ( $e['live'] ? ' class="xlt-by-on"' : '' ) . '><b>'
				. esc_html( $e['home']['name'] . ' – ' . $e['away']['name'] ) . '</b><small>'
				. esc_html( xlt_time( $e['ts'] ) . ' · ' . $e['league']['name'] ) . '</small></a>';
		}
		$body .= '<div class="xlt-epg-record"><h3>' . esc_html( $list[0]['sport_label'] )
			. ( $left ? '<small>và ' . $left . ' trận nữa</small>' : '' ) . '</h3><div class="xlt-epg-stroke">' . $blocks
			. '</div></div>';
	}
	return '<section class="xlt-epg"><header><h2>Chương trình 8 giờ tới</h2><a href="' . esc_url( xlt_url( 'stream' ) )
		. '">Lịch cả ngày</a></header><div class="xlt-epg-glide" tabindex="0" role="region" aria-label="Bảng chương trình"><div class="xlt-epg-record xlt-by-hours"><h3>Môn</h3><div class="xlt-epg-stroke">'
		. $head . '</div></div>' . $body . '</div></section>';
}
