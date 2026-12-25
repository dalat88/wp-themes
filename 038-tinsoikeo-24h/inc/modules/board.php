<?php
defined( 'ABSPATH' ) || exit;

function tsh_price_row( array $m ): string {
	return '<tr><td class="tsh-rates-time">' . tsh_mk_when( $m ) . '</td><td class="tsh-rates-match">' . tsh_mk_teams( $m )
		. '</td>' . tsh_mk_tds( $m, 'mw' ) . tsh_mk_tds( $m, 'ou' ) . tsh_mk_tds( $m, 'ah' ) . '</tr>';
}

function tsh_price_table( array $rows ): string {
	return tsh_mk_table(
		$rows,
		tsh_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'mw', 'ou', 'ah' ) ),
		'tsh_price_row',
		'',
		11
	);
}

add_filter(
	'tsh_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => tsh_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'tsh_price_row',
			'',
			11
		);
		return tsh_mk_board( $date, $rest, $group, tsh_mk_table(
			array(),
			tsh_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'mw', 'ou', 'ah' ) ),
			'tsh_price_row',
			'tsh-at-head',
			11
		) );
	},
	10,
	3
);

function tsh_around_now( int $back, int $ahead ): array {
	$now = time();
	$rows = array();
	foreach ( array( -1, 0, 1 ) as $day ) {
		$feed = tsh_match_feed( 'fixtures/' . tsh_today( 'Ymd', $day ) . '.json' );
		$rows = array_merge( $rows, is_wp_error( $feed ) ? array() : $feed['matches'] );
	}
	$rows = array_filter(
		$rows,
		fn ( $m ) => $m['ts'] >= $now - $back * HOUR_IN_SECONDS && $m['ts'] <= $now + $ahead * HOUR_IN_SECONDS
	);
	$main = array_filter( $rows, fn ( $m ) => tsh_mk_rank( $m ) < 99 );
	$fill = array_filter(
		array_diff_key( $rows, $main ),
		fn ( $m ) => $m['ts'] >= $now - 14 * HOUR_IN_SECONDS && ! in_array( tsh_state( $m ), array( 'unk', 'off' ), true )
	);
	usort( $fill, fn ( $a, $b ) => array( ! $a['hot'], abs( $a['ts'] - $now ) ) <=> array( ! $b['hot'], abs( $b['ts'] - $now ) ) );
	return array_merge( array_values( $main ), array_slice( $fill, 0, max( 0, 16 - count( $main ) ) ) );
}

function tsh_hours( array $matches, array $posts ): array {
	$hours = array();
	foreach ( $matches as $m ) {
		$hours[ intdiv( $m['ts'], HOUR_IN_SECONDS ) ]['matches'][] = $m;
	}
	foreach ( $posts as $post ) {
		$hours[ intdiv( (int) get_post_time( 'U', true, $post ), HOUR_IN_SECONDS ) ]['posts'][] = $post;
	}
	return $hours;
}

function tsh_entry( WP_Post $post ): string {
	$cat = get_the_category( $post->ID )[0]->name ?? '';
	return '<a class="tsh-essay-linebit" href="' . esc_url( get_permalink( $post ) ) . '">'
		. get_the_post_thumbnail( $post, 'medium', array( 'alt' => get_the_title( $post ), 'loading' => 'lazy' ) )
		. '<span><small>' . esc_html( get_the_date( 'H:i', $post ) . ' · ' . $cat ) . '</small><b>'
		. esc_html( get_the_title( $post ) ) . '</b></span></a>';
}

function tsh_hour( int $hour, array $block ): string {
	$ts = $hour * HOUR_IN_SECONDS;
	$day = tsh_time( $ts, 'Ymd' ) === tsh_today( 'Ymd' )
		? ''
		: '<small>' . esc_html( tsh_time( $ts, 'd/m' ) ) . '</small>';
	$matches = $block['matches'] ?? array();
	usort(
		$matches,
		fn ( $a, $b ) => array( tsh_mk_rank( $a ), $a['ts'], $a['id'] ) <=> array( tsh_mk_rank( $b ), $b['ts'], $b['id'] )
	);
	$rest = count( $matches ) - 8;
	return '<li class="tsh-hour"><time datetime="' . esc_attr( wp_date( DATE_ATOM, $ts ) ) . '">'
		. esc_html( tsh_time( $ts, 'H' ) ) . '<i>giờ</i>' . $day . '</time><div>'
		. implode( '', array_map( 'tsh_entry', $block['posts'] ?? array() ) )
		. (
			$matches
				? '<div class="tsh-hour-matches">'
					. implode( '', array_map( 'tsh_match_html', array_slice( $matches, 0, 8 ) ) ) . '</div>'
				: ''
		)
		. (
			$rest > 0
				? '<a class="tsh-hour-rest" href="'
					. esc_url( tsh_url( $hour * HOUR_IN_SECONDS > time() ? 'fixtures' : 'live' ) ) . '">và ' . $rest
					. ' trận khác trong giờ này</a>'
				: ''
		) . '</div></li>';
}

function tsh_timeline( array $hours ): string {
	$now = intdiv( time(), HOUR_IN_SECONDS );
	$ahead = array_filter( $hours, fn ( $h ) => $h > $now, ARRAY_FILTER_USE_KEY );
	$past = array_filter( $hours, fn ( $h ) => $h <= $now, ARRAY_FILTER_USE_KEY );
	ksort( $ahead );
	krsort( $past );
	$list = fn ( array $part ) => '<ol>' . implode( '', array_map( 'tsh_hour', array_keys( $part ), $part ) ) . '</ol>';
	return ( $ahead ? '<section class="tsh-ahead"><h2>Vài giờ tới</h2>' . $list( $ahead ) . '</section>' : '' )
		. '<section class="tsh-past"><h2><i class="tsh-bullet"></i>Bây giờ là ' . esc_html( tsh_time( time() ) ) . '</h2>'
		. $list( $past ) . '</section>';
}
