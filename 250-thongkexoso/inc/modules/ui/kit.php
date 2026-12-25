<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'tkx_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( TKX_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'tkx_' . $id ]    = $boxes[ 'tkx_' . $id ];
				$out[ 'tkx_' . $id ][2] = $title;
				$out[ 'tkx_' . $id ][3] = 'tkx-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'tkx_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? tkx_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? tkx_t_weekday( tkx_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? tkx_t_code( $region ) : '',
			'{mien}' => '' !== $region ? tkx_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? tkx_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), TKX_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'tkx_predict_title',
	static fn( $title, $region, $date ) => strtr(
		TKX_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => tkx_t_code( $region ),
			'{mien}' => tkx_t_region( $region ),
			'{ngay}' => tkx_t_date( $date ),
			'{thu}'  => tkx_t_weekday( tkx_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function tkx_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['tkx_lead'] ?? '' );
	return '<header class="tkx-pageopen"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function tkx_layout( string $main ): string {
	return '<div class="tkx-layout"><div class="tkx-middle">' . $main . tkx_chat_section() . tkx_page_intro() . '</div><div class="tkx-margins">'
		. tkx_cached_fragment( 'sl', 'tkx_sidebar_left' ) . tkx_cached_fragment( 'sr', 'tkx_sidebar_right' ) . '</div></div>';
}

function tkx_wide( string $main ): string {
	return '<div class="tkx-expanse">' . $main . '</div>';
}

function tkx_brand_link( int $height ): string {
	return '<a class="tkx-crestmark" href="' . esc_url( tkx_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . tkx_logo( $height ) . '</a>';
}

function tkx_main_nav(): string {
	$html = '<nav class="tkx-navwrap" aria-label="Menu chính"><ul class="tkx-course" id="tkx-course">';
	foreach ( tkx_menu( 'main' ) as $item ) {
		$html .= '<li><a class="tkx-course-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="tkx-course-small">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function tkx_mode_button(): string {
	return '<button type="button" class="tkx-iconbtn" data-tkx-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">'
		. '<svg class="tkx-method-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		. '<svg class="tkx-method-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>';
}

function tkx_menu_button(): string {
	return '<button type="button" class="tkx-iconbtn tkx-menubtn" aria-controls="tkx-course" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function tkx_foot_columns(): string {
	$html = '';
	foreach ( tkx_menu( 'foot' ) as $col ) {
		$html .= '<nav class="tkx-endpage-pillar" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'tkx-footer' );
	return $html . ob_get_clean();
}

function tkx_foot_legal(): string {
	return '<div class="tkx-endpage-track"><span>© ' . esc_html( tkx_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . tkx_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function tkx_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="tkx-freshposts"><h2 class="tkx-blockhead">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
