<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'kqx_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( KQX_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'kqx_' . $id ]    = $boxes[ 'kqx_' . $id ];
				$out[ 'kqx_' . $id ][2] = $title;
				$out[ 'kqx_' . $id ][3] = 'kqx-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'kqx_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? kqx_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? kqx_t_weekday( kqx_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? kqx_t_code( $region ) : '',
			'{mien}' => '' !== $region ? kqx_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? kqx_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), KQX_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'kqx_predict_title',
	static fn( $title, $region, $date ) => strtr(
		KQX_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => kqx_t_code( $region ),
			'{mien}' => kqx_t_region( $region ),
			'{ngay}' => kqx_t_date( $date ),
			'{thu}'  => kqx_t_weekday( kqx_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function kqx_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['kqx_lead'] ?? '' );
	return '<header class="kqx-topline"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function kqx_layout( string $main ): string {
	return '<div class="kqx-layout"><div class="kqx-primary">' . $main . kqx_chat_section() . kqx_page_intro() . '</div><div class="kqx-lateral">'
		. kqx_cached_fragment( 'sl', 'kqx_sidebar_left' ) . kqx_cached_fragment( 'sr', 'kqx_sidebar_right' ) . '</div></div>';
}

function kqx_wide( string $main ): string {
	return '<div class="kqx-fullrow">' . $main . '</div>';
}

function kqx_brand_link( int $height ): string {
	return '<a class="kqx-logotype" href="' . esc_url( kqx_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . kqx_logo( $height ) . '</a>';
}

function kqx_main_nav(): string {
	$html = '<nav class="kqx-navwrap" aria-label="Menu chính"><ul class="kqx-course" id="kqx-course">';
	foreach ( kqx_menu( 'main' ) as $item ) {
		$html .= '<li><a class="kqx-course-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="kqx-course-small">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function kqx_mode_button(): string {
	return '<button type="button" class="kqx-iconbtn" data-kqx-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">'
		. '<svg class="kqx-style-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		. '<svg class="kqx-style-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>';
}

function kqx_menu_button(): string {
	return '<button type="button" class="kqx-iconbtn kqx-menubtn" aria-controls="kqx-course" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function kqx_foot_columns(): string {
	$html = '';
	foreach ( kqx_menu( 'foot' ) as $col ) {
		$html .= '<nav class="kqx-lowerarea-column" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'kqx-footer' );
	return $html . ob_get_clean();
}

function kqx_foot_legal(): string {
	return '<div class="kqx-lowerarea-plank"><span>© ' . esc_html( kqx_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . kqx_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function kqx_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="kqx-freshposts"><h2 class="kqx-titlebar">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
