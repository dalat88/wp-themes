<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'xtt_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( XTT_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'xtt_' . $id ]    = $boxes[ 'xtt_' . $id ];
				$out[ 'xtt_' . $id ][2] = $title;
				$out[ 'xtt_' . $id ][3] = 'xtt-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'xtt_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? xtt_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? xtt_t_weekday( xtt_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? xtt_t_code( $region ) : '',
			'{mien}' => '' !== $region ? xtt_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? xtt_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), XTT_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'xtt_predict_title',
	static fn( $title, $region, $date ) => strtr(
		XTT_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => xtt_t_code( $region ),
			'{mien}' => xtt_t_region( $region ),
			'{ngay}' => xtt_t_date( $date ),
			'{thu}'  => xtt_t_weekday( xtt_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function xtt_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['xtt_lead'] ?? '' );
	return '<header class="xtt-pagebanner"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function xtt_layout( string $main ): string {
	return '<div class="xtt-layout"><div class="xtt-content">' . $main . xtt_chat_section() . xtt_page_intro() . '</div><div class="xtt-margins">'
		. xtt_cached_fragment( 'sl', 'xtt_sidebar_left' ) . xtt_cached_fragment( 'sr', 'xtt_sidebar_right' ) . '</div></div>';
}

function xtt_wide( string $main ): string {
	return '<div class="xtt-roomy">' . $main . '</div>';
}

function xtt_brand_link( int $height ): string {
	return '<a class="xtt-emblem" href="' . esc_url( xtt_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . xtt_logo( $height ) . '</a>';
}

function xtt_main_nav(): string {
	$html = '<nav class="xtt-navwrap" aria-label="Menu chính"><ul class="xtt-pilot" id="xtt-pilot">';
	foreach ( xtt_menu( 'main' ) as $item ) {
		$html .= '<li><a class="xtt-pilot-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="xtt-pilot-small">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function xtt_menu_button(): string {
	return '<button type="button" class="xtt-iconbtn xtt-menubtn" aria-controls="xtt-pilot" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function xtt_foot_columns(): string {
	$html = '';
	foreach ( xtt_menu( 'foot' ) as $col ) {
		$html .= '<nav class="xtt-groundfloor-lane" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'xtt-footer' );
	return $html . ob_get_clean();
}

function xtt_foot_legal(): string {
	return '<div class="xtt-groundfloor-beam"><span>© ' . esc_html( xtt_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . xtt_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function xtt_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="xtt-postlist"><h2 class="xtt-heading">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
