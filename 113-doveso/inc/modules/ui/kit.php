<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'dvs_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( DVS_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'dvs_' . $id ]    = $boxes[ 'dvs_' . $id ];
				$out[ 'dvs_' . $id ][2] = $title;
				$out[ 'dvs_' . $id ][3] = 'dvs-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'dvs_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? dvs_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? dvs_t_weekday( dvs_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? dvs_t_code( $region ) : '',
			'{mien}' => '' !== $region ? dvs_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? dvs_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), DVS_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'dvs_predict_title',
	static fn( $title, $region, $date ) => strtr(
		DVS_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => dvs_t_code( $region ),
			'{mien}' => dvs_t_region( $region ),
			'{ngay}' => dvs_t_date( $date ),
			'{thu}'  => dvs_t_weekday( dvs_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function dvs_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['dvs_lead'] ?? '' );
	return '<header class="dvs-pageopen"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function dvs_layout( string $main ): string {
	return '<div class="dvs-layout"><div class="dvs-content">' . $main . dvs_chat_section() . dvs_page_intro() . '</div><div class="dvs-aisle">'
		. dvs_cached_fragment( 'sl', 'dvs_sidebar_left' ) . dvs_cached_fragment( 'sr', 'dvs_sidebar_right' ) . '</div></div>';
}

function dvs_wide( string $main ): string {
	return '<div class="dvs-large">' . $main . '</div>';
}

function dvs_brand_link( int $height ): string {
	return '<a class="dvs-emblem" href="' . esc_url( dvs_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . dvs_logo( $height ) . '</a>';
}

function dvs_main_nav(): string {
	$html = '<nav class="dvs-navwrap" aria-label="Menu chính"><ul class="dvs-route" id="dvs-route">';
	foreach ( dvs_menu( 'main' ) as $item ) {
		$html .= '<li><a class="dvs-route-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="dvs-route-under">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function dvs_mode_button(): string {
	return '<button type="button" class="dvs-iconbtn" data-dvs-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">'
		. '<svg class="dvs-manner-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		. '<svg class="dvs-manner-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>';
}

function dvs_menu_button(): string {
	return '<button type="button" class="dvs-iconbtn dvs-menubtn" aria-controls="dvs-route" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function dvs_foot_columns(): string {
	$html = '';
	foreach ( dvs_menu( 'foot' ) as $col ) {
		$html .= '<nav class="dvs-groundfloor-pillar" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'dvs-footer' );
	return $html . ob_get_clean();
}

function dvs_foot_legal(): string {
	return '<div class="dvs-groundfloor-plank"><span>© ' . esc_html( dvs_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . dvs_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function dvs_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="dvs-forecasts"><h2 class="dvs-blockhead">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
