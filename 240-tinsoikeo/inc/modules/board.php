<?php
defined( 'ABSPATH' ) || exit;

function tsk_price_row( array $m ): string {
	return '<tr><td class="tsk-pricelist-time">' . tsk_mk_when( $m ) . '</td><td class="tsk-pricelist-match">' . tsk_mk_teams( $m )
		. '</td>' . tsk_mk_tds( $m, 'ou' ) . tsk_mk_tds( $m, 'mw' ) . tsk_mk_tds( $m, 'ah' ) . '</tr>';
}

function tsk_price_table( array $rows ): string {
	return tsk_mk_table(
		$rows,
		tsk_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'tsk_price_row',
		'',
		11
	);
}

add_filter(
	'tsk_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => tsk_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'tsk_price_row',
			'',
			11
		);
		return tsk_mk_board( $date, $rest, $group, tsk_mk_table(
			array(),
			tsk_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'tsk_price_row',
			'tsk-as-head',
			11
		) );
	},
	10,
	3
);

function tsk_story( WP_Post $post, string $size, bool $lead = false ): string {
	$title = esc_html( get_the_title( $post ) );
	$thumb = get_the_post_thumbnail( $post, $size, array(
		'alt' => get_the_title( $post ),
		'loading' => $lead ? 'eager' : 'lazy'
	) );
	return '<article class="tsk-newsfeed' . ( $lead ? ' tsk-as-lead' : '' ) . '"><a href="'
		. esc_url( get_permalink( $post ) ) . '">' . ( $thumb ? '<figure>' . $thumb . '</figure>' : '' ) . '<h3>'
		. $title . '</h3></a><p>' . esc_html( wp_trim_words( get_the_excerpt( $post ), $lead ? 38 : 18 ) )
		. '</p><time datetime="' . esc_attr( get_post_time( 'c', true, $post ) ) . '">'
		. esc_html( get_the_date( 'H:i, d/m/Y', $post ) ) . '</time></article>';
}

function tsk_front_page( array $posts ): string {
	$lead = array_shift( $posts );
	$side = '';
	foreach ( array_splice( $posts, 0, 7 ) as $post ) {
		$side .= '<li><time>' . esc_html( get_the_date( 'd/m', $post ) ) . '</time><a href="'
			. esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></li>';
	}
	return '<section class="tsk-front" aria-label="Tin mới nhất">' . tsk_story( $lead, 'large', true )
		. ( $side === '' ? '' : '<div class="tsk-front-sidepart"><h2>Mới lên trang</h2><ul>' . $side . '</ul></div>' )
		. '</section>';
}

function tsk_columns( array $slugs, array $shown = array() ): string {
	$html = '';
	foreach ( $slugs as $slug ) {
		$cat = get_category_by_slug( $slug );
		$posts = $cat
			? get_posts( array( 'category' => $cat->term_id, 'numberposts' => 4, 'exclude' => $shown ) )
			: array();
		if ( ! $posts ) {
			continue;
		}
		$first = array_shift( $posts );
		$html .= '<section class="tsk-column"><h2><a href="' . esc_url( get_category_link( $cat ) ) . '">'
			. esc_html( $cat->name ) . '</a></h2>' . tsk_story( $first, 'medium_large' ) . '<ul>';
		foreach ( $posts as $post ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) )
				. '</a></li>';
		}
		$html .= '</ul></section>';
	}
	return $html === '' ? '' : '<div class="tsk-columns">' . $html . '</div>';
}
