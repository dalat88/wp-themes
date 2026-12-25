<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'smn_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( SMN_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'smn_' . $id ]    = $boxes[ 'smn_' . $id ];
				$out[ 'smn_' . $id ][2] = $title;
				$out[ 'smn_' . $id ][3] = 'smn-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'smn_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? smn_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? smn_t_weekday( smn_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? smn_t_code( $region ) : '',
			'{mien}' => '' !== $region ? smn_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? smn_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), SMN_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'smn_predict_title',
	static fn( $title, $region, $date ) => strtr(
		SMN_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => smn_t_code( $region ),
			'{mien}' => smn_t_region( $region ),
			'{ngay}' => smn_t_date( $date ),
			'{thu}'  => smn_t_weekday( smn_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function smn_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['smn_lead'] ?? '' );
	return '<header class="smn-pagebanner"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function smn_layout( string $main ): string {
	return '<div class="smn-layout"><div class="smn-primary">' . $main . smn_chat_section() . smn_page_intro() . '</div><div class="smn-bench">'
		. smn_cached_fragment( 'sl', 'smn_sidebar_left' ) . smn_cached_fragment( 'sr', 'smn_sidebar_right' ) . '</div></div>';
}

function smn_wide( string $main ): string {
	return '<div class="smn-fullrow">' . $main . '</div>';
}

function smn_brand_link( int $height ): string {
	return '<a class="smn-crestmark" href="' . esc_url( smn_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . smn_logo( $height ) . '</a>';
}

function smn_main_nav(): string {
	$html = '<nav class="smn-navwrap" aria-label="Menu chính"><ul class="smn-compass" id="smn-compass">';
	foreach ( smn_menu( 'main' ) as $item ) {
		$html .= '<li><a class="smn-compass-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="smn-compass-under">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function smn_mode_button(): string {
	return '<button type="button" class="smn-iconbtn" data-smn-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">'
		. '<svg class="smn-manner-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		. '<svg class="smn-manner-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>';
}

function smn_menu_button(): string {
	return '<button type="button" class="smn-iconbtn smn-menubtn" aria-controls="smn-compass" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function smn_foot_columns(): string {
	$html = '';
	foreach ( smn_menu( 'foot' ) as $col ) {
		$html .= '<nav class="smn-endpage-pillar" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'smn-footer' );
	return $html . ob_get_clean();
}

function smn_foot_legal(): string {
	return '<div class="smn-endpage-plank"><span>© ' . esc_html( smn_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . smn_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function smn_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="smn-freshposts"><h2 class="smn-chapter">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
