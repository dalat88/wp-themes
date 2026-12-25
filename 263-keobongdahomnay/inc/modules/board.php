<?php
defined( 'ABSPATH' ) || exit;

const KBH_SESSIONS = array(
	array( 'Sáng', 0, 12 ),
	array( 'Chiều', 12, 18 ),
	array( 'Tối', 18, 22 ),
	array( 'Đêm', 22, 30 ),
);

function kbh_price_row( array $m ): string {
	return '<tr><td class="kbh-valuations-time">' . kbh_mk_when( $m ) . '</td><td class="kbh-valuations-match">' . kbh_mk_teams( $m )
		. '</td>' . kbh_mk_tds( $m, 'ou' ) . kbh_mk_tds( $m, 'mw' ) . kbh_mk_tds( $m, 'ah' ) . '</tr>';
}

function kbh_price_table( array $rows ): string {
	return kbh_mk_table(
		$rows,
		kbh_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'kbh_price_row',
		'',
		11
	);
}

add_filter(
	'kbh_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kbh_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kbh_price_row',
			'',
			11
		);
		return kbh_mk_board( $date, $rest, $group, kbh_mk_table(
			array(),
			kbh_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kbh_price_row',
			'kbh-by-head',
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
				'kbh-countdown',
				kbh_asset_url( 'js/countdown.js' ),
				array(),
				null,
				array( 'in_footer' => true, 'strategy' => 'defer' )
			);
		}
	},
	30
);

function kbh_day_rows(): array {
	$start = (int) ( new DateTimeImmutable( 'today', wp_timezone() ) )->format( 'U' );
	$rows = array_merge( kbh_mk_day( kbh_today( 'Ymd' ) ), kbh_mk_day( kbh_today( 'Ymd', 1 ) ) );
	$rows = array_filter( $rows, fn ( $m ) => $m['ts'] >= $start && $m['ts'] < $start + 30 * HOUR_IN_SECONDS );
	usort(
		$rows,
		fn ( $a, $b ) => array( kbh_mk_rank( $a ), $a['ts'], $a['id'] ) <=> array( kbh_mk_rank( $b ), $b['ts'], $b['id'] )
	);
	return array_map( fn ( $m ) => $m + array( 'hour' => ( $m['ts'] - $start ) / HOUR_IN_SECONDS ), $rows );
}

function kbh_session_row( array $m ): string {
	$line = fn ( string $mk ) => kbh_mk_cells( $m, $mk )[0] ?? '—';
	return '<li' . ( $m['ts'] < time() ? ' class="kbh-by-past"' : '' ) . '>' . kbh_mk_when( $m ) . kbh_mk_teams( $m )
		. '<span>' . $line( 'ah' ) . $line( 'ou' ) . '</span></li>';
}

function kbh_sessions( array $rows, int $limit ): string {
	$now = (int) wp_date( 'G' );
	$html = '';
	foreach ( KBH_SESSIONS as [ $name, $from, $to ] ) {
		$list = array_filter( $rows, fn ( $m ) => $m['hour'] >= $from && $m['hour'] < $to );
		$show = array_slice( $list, 0, $limit );
		usort( $show, fn ( $a, $b ) => array( $a['ts'], $a['id'] ) <=> array( $b['ts'], $b['id'] ) );
		$html .= '<section class="kbh-session' . ( $now >= $from && $now < $to ? ' kbh-by-now' : '' ) . '"><h2>'
			. esc_html( $name ) . ' <small>' . count( $list ) . ' trận</small></h2>'
			. (
				$show
					? '<ul>' . implode( '', array_map( 'kbh_session_row', $show ) ) . '</ul>'
					: '<p>Không có trận nào có kèo.</p>'
			) . '</section>';
	}
	return '<div class="kbh-sessions">' . $html . '</div>';
}

function kbh_countdown( array $m ): string {
	$team = fn ( array $t ) => '<span>' . kbh_img( 'teams', $t['logo'], 'Logo ' . $t['name'], 56 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$left = max( 0, $m['ts'] - time() );
	$clock = sprintf( '%02d:%02d:%02d', intdiv( $left, 3600 ), intdiv( $left, 60 ) % 60, $left % 60 );
	return '<a class="kbh-upnext" href="' . esc_url( kbh_match_url( $m ) ) . '">' . $team( $m['home'] )
		. '<p><small>Trận kế tiếp · ' . esc_html( $m['league_rec']['short'] ) . '</small><strong data-countdown="'
		. (int) $m['ts'] . '">' . $clock . '</strong><em>bóng lăn lúc ' . esc_html( kbh_time( $m['ts'] ) ) . '</em></p>'
		. $team( $m['away'] ) . '</a>';
}
