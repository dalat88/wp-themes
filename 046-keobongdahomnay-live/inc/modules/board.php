<?php
defined( 'ABSPATH' ) || exit;

function kbl_price_row( array $m ): string {
	return '<tr><td class="kbl-exchange-time">' . kbl_mk_when( $m ) . '</td><td class="kbl-exchange-match">' . kbl_mk_teams( $m )
		. '</td>' . kbl_mk_tds( $m, 'ou' ) . kbl_mk_tds( $m, 'mw' ) . kbl_mk_tds( $m, 'ah' ) . '</tr>';
}

add_filter(
	'kbl_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => kbl_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'kbl_price_row',
			'',
			11
		);
		return kbl_mk_board( $date, $rest, $group, kbl_mk_table(
			array(),
			kbl_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'kbl_price_row',
			'kbl-so-head',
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
			wp_enqueue_script( 'kbl-now', kbl_asset_url( 'js/now.js' ), array(), null, array(
				'in_footer' => true,
				'strategy' => 'defer'
			) );
		}
	},
	30
);

function kbl_now_card( array $m ): string {
	$team = fn ( array $t, $goals ) => '<span>' . kbl_img( 'teams', $t['logo'], 'Logo ' . $t['name'], 28 ) . '<b>'
		. esc_html( $t['name'] ) . '</b><strong>' . (int) $goals . '</strong></span>';
	$line = function ( string $mk, string $label ) use ( $m ): string {
		$was = array_values( (array) ( $m['open'][ $mk ] ?? array() ) );
		$cells = kbl_mk_cells( $m, $mk, 'prev' );
		return '<tr><th scope="row">' . $label . '</th><td>' . ( implode( '</td><td>', $cells ) ?: '—</td><td>—</td><td>—' )
			. '</td><td class="kbl-was">' . ( is_numeric( $was[0] ?? null ) ? esc_html( (string) (float) $was[0] ) : '—' )
			. '</td></tr>';
	};
	return '<article class="kbl-nowcard' . ( $m['locked'] ? ' kbl-so-locked' : '' ) . '"><a href="'
		. esc_url( kbl_match_url( $m ) ) . '"><p><em>' . esc_html( kbl_status_label( $m ) ) . '</em><small>'
		. esc_html( $m['league_rec']['short'] ) . '</small></p>' . $team( $m['home'], $m['gh'] )
		. $team( $m['away'], $m['ga'] ) . '</a>'
		. '<table><thead><tr><th></th><th>Mức</th><th>Chủ / Tài</th><th>Khách / Xỉu</th><th>Trước trận</th></tr></thead><tbody>'
		. $line( 'ah', 'Chấp' ) . $line( 'ou', 'T/X' ) . '</tbody></table></article>';
}

function kbl_now( array $rows, int $limit ): string {
	$html = implode( '', array_map( 'kbl_now_card', array_slice( $rows, 0, $limit ) ) );
	return '<section class="kbl-now" data-now><header><h2><i class="kbl-pin"></i>Lúc ' . esc_html( kbl_time( time() ) )
		. '</h2><p>'
		. (
			$rows
				? '<span data-count-live>' . count( $rows ) . '</span> trận đang đá có kèo'
				: 'Chưa có trận nào đang đá có kèo. Trận kế tiếp nằm ngay bên dưới.'
		) . '</p><a href="' . esc_url( kbl_url( 'inplay' ) ) . '">Bảng kèo live</a></header>'
		. ( $html === '' ? '' : '<div class="kbl-now-cards">' . $html . '</div>' ) . '</section>';
}

function kbl_rung( array $m ): string {
	$line = fn ( string $mk ) => implode( '', kbl_mk_cells( $m, $mk ) ) ?: '<span>—</span>';
	return '<article class="kbl-rung-tie"><p>' . kbl_mk_when( $m ) . '<small>' . esc_html( $m['league_rec']['short'] )
		. '</small></p>' . kbl_mk_teams( $m ) . '<dl><div><dt>Chấp</dt><dd>' . $line( 'ah' )
		. '</dd></div><div><dt>T/X</dt><dd>' . $line( 'ou' ) . '</dd></div></dl></article>';
}

function kbl_ladder( array $rows, int $limit ): string {
	$hours = array();
	foreach ( $rows as $m ) {
		$hours[ intdiv( $m['ts'], HOUR_IN_SECONDS ) ][] = $m;
	}
	ksort( $hours );
	$html = '';
	foreach ( $hours as $hour => $list ) {
		$ts = $hour * HOUR_IN_SECONDS;
		$rest = count( $list ) - $limit;
		$html .= '<li><header><time datetime="' . esc_attr( wp_date( DATE_ATOM, $ts ) ) . '">'
			. esc_html( kbl_time( $ts, 'G' ) ) . '<small>giờ</small></time><p>' . count( $list )
			. ' trận</p></header><div>' . implode( '', array_map( 'kbl_rung', array_slice( $list, 0, $limit ) ) )
			. (
				$rest > 0
					? '<a class="kbl-rung-rest" href="' . esc_url( kbl_url( 'odds', kbl_time( $ts, 'Y-m-d' ) ) )
						. '">Còn ' . $rest . ' trận trong giờ này</a>'
					: ''
			) . '</div></li>';
	}
	return $html === ''
		? kbl_empty( 'Hôm nay không còn trận nào có kèo.' )
		: '<ol class="kbl-ladder">' . $html . '</ol>';
}
