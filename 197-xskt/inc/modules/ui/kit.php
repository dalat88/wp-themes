<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'skt_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( SKT_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'skt_' . $id ]    = $boxes[ 'skt_' . $id ];
				$out[ 'skt_' . $id ][2] = $title;
				$out[ 'skt_' . $id ][3] = 'skt-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'skt_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? skt_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? skt_t_weekday( skt_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? skt_t_code( $region ) : '',
			'{mien}' => '' !== $region ? skt_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? skt_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), SKT_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'skt_predict_title',
	static fn( $title, $region, $date ) => strtr(
		SKT_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => skt_t_code( $region ),
			'{mien}' => skt_t_region( $region ),
			'{ngay}' => skt_t_date( $date ),
			'{thu}'  => skt_t_weekday( skt_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function skt_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['skt_lead'] ?? '' );
	return '<header class="skt-opener"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function skt_layout( string $main ): string {
	return '<div class="skt-layout"><div class="skt-column">' . $main . skt_chat_section() . skt_page_intro() . '</div><div class="skt-flank">'
		. skt_cached_fragment( 'sl', 'skt_sidebar_left' ) . skt_cached_fragment( 'sr', 'skt_sidebar_right' ) . '</div></div>';
}

function skt_wide( string $main ): string {
	return '<div class="skt-broad">' . $main . '</div>';
}

function skt_brand_link( int $height ): string {
	return '<a class="skt-crestmark" href="' . esc_url( skt_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . skt_logo( $height ) . '</a>';
}

function skt_main_nav(): string {
	$html = '<nav class="skt-navwrap" aria-label="Menu chính"><ul class="skt-menu" id="skt-menu">';
	foreach ( skt_menu( 'main' ) as $item ) {
		$html .= '<li><a class="skt-menu-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="skt-menu-small">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function skt_mode_button(): string {
	return '<button type="button" class="skt-iconbtn" data-skt-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">'
		. '<svg class="skt-modality-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		. '<svg class="skt-modality-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>';
}

function skt_menu_button(): string {
	return '<button type="button" class="skt-iconbtn skt-menubtn" aria-controls="skt-menu" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function skt_foot_columns(): string {
	$html = '';
	foreach ( skt_menu( 'foot' ) as $col ) {
		$html .= '<nav class="skt-basement-pillar" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'skt-footer' );
	return $html . ob_get_clean();
}

function skt_foot_legal(): string {
	return '<div class="skt-basement-rod"><span>© ' . esc_html( skt_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . skt_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function skt_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="skt-postlist"><h2 class="skt-partname">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
