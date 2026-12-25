<?php
defined( 'ABSPATH' ) || exit;

function skb_price_row( array $m ): string {
	return '<tr><td class="skb-valuations-time">' . skb_mk_when( $m ) . '</td><td class="skb-valuations-match">' . skb_mk_teams( $m )
		. '</td>' . skb_mk_tds( $m, 'ou' ) . skb_mk_tds( $m, 'mw' ) . skb_mk_tds( $m, 'ah' ) . '</tr>';
}

function skb_price_table( array $rows ): string {
	return skb_mk_table(
		$rows,
		skb_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'skb_price_row',
		'',
		11
	);
}

add_filter(
	'skb_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => skb_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'skb_price_row',
			'',
			11
		);
		return skb_mk_board( $date, $rest, $group, skb_mk_table(
			array(),
			skb_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'skb_price_row',
			'skb-as-head',
			11
		) );
	},
	10,
	3
);

function skb_slip( array $m ): string {
	$team = fn ( array $t ) => '<span>' . skb_img( 'teams', $t['logo'], 'Logo ' . $t['name'], 44 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$lines = '';
	foreach ( array( 'ah' => 'Chấp', 'ou' => 'Tài xỉu', 'mw' => '1X2' ) as $mk => $label ) {
		$cells = skb_mk_cells( $m, $mk );
		$lines .= '<tr><th scope="row">' . $label . '</th>'
			. ( $cells ? '<td>' . implode( '</td><td>', $cells ) . '</td>' : '<td colspan="3">chưa có giá</td>' )
			. '</tr>';
	}
	$post = skb_match_posts( (int) $m['league'], (int) $m['id'], 1 )[0] ?? null;
	return '<article class="skb-slip"><header>' . skb_mk_when( $m ) . '<a href="'
		. esc_url( skb_league_url( $m['league_rec'] ) ) . '">' . esc_html( $m['league_rec']['short'] ) . '</a></header>'
		. '<a class="skb-slip-headtohead" href="' . esc_url( skb_match_url( $m ) ) . '">' . $team( $m['home'] ) . '<i>gặp</i>'
		. $team( $m['away'] ) . '</a>' . '<table><tbody>' . $lines . '</tbody></table>' . skb_mk_chance( $m )
		. '<footer>'
		. (
			$post
				? '<a href="' . esc_url( get_permalink( $post ) ) . '">Đọc bài soi trận này</a>'
				: '<a href="' . esc_url( skb_match_url( $m ) ) . '">Xem đối đầu và phong độ</a>'
		) . '</footer></article>';
}
