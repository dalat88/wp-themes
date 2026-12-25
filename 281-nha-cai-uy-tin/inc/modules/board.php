<?php
defined( 'ABSPATH' ) || exit;

function nct_price_row( array $m ): string {
	return '<tr><td class="nct-exchange-time">' . nct_mk_when( $m ) . '</td><td class="nct-exchange-match">' . nct_mk_teams( $m )
		. '</td>' . nct_mk_tds( $m, 'ou' ) . nct_mk_tds( $m, 'mw' ) . nct_mk_tds( $m, 'ah' ) . '</tr>';
}

function nct_price_table( array $rows ): string {
	return nct_mk_table(
		$rows,
		nct_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'nct_price_row',
		'',
		11
	);
}

add_filter(
	'nct_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => nct_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'nct_price_row',
			'',
			11
		);
		return nct_mk_board( $date, $rest, $group, nct_mk_table(
			array(),
			nct_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'nct_price_row',
			'nct-can-head',
			11
		) );
	},
	10,
	3
);

function nct_questions( string $slug, int $limit ): string {
	$cat = get_category_by_slug( $slug );
	$posts = $cat ? get_posts( array( 'category' => $cat->term_id, 'numberposts' => $limit ) ) : array();
	$html = '';
	foreach ( $posts as $i => $post ) {
		$html .= '<details' . ( $i ? '' : ' open' ) . '><summary>' . esc_html( get_the_title( $post ) )
			. '</summary><p>' . esc_html( wp_trim_words( get_the_excerpt( $post ), 60 ) ) . ' <a href="'
			. esc_url( get_permalink( $post ) ) . '">Đọc câu trả lời đầy đủ</a></p></details>';
	}
	return $html === ''
		? ''
		: '<section class="nct-faq"><header><h2>' . esc_html( $cat->name ) . '</h2><a href="'
			. esc_url( get_category_link( $cat ) ) . '">Mọi câu hỏi</a></header>' . $html . '</section>';
}
