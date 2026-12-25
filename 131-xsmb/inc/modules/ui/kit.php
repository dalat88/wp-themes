<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter(
	'smb_boxes',
	static function ( array $boxes ): array {
		$out = array();
		foreach ( SMB_SITE['boxes'] as $area => $list ) {
			foreach ( $list as $id => $title ) {
				$out[ 'smb_' . $id ]    = $boxes[ 'smb_' . $id ];
				$out[ 'smb_' . $id ][2] = $title;
				$out[ 'smb_' . $id ][3] = 'smb-' . $area;
			}
		}
		return $out + array_map( static fn( array $box ): array => array( 3 => '' ) + $box, $boxes );
	}
);

add_filter(
	'smb_copy',
	static function ( array $copy, string $type, array $a ): array {
		$region = (string) ( $a['region'] ?? '' );
		$date   = (string) ( $a['date'] ?? '' );
		$words  = array(
			'{ngay}' => '' !== $date ? smb_t_date( $date ) : '',
			'{thu}'  => '' !== $date ? smb_t_weekday( smb_date_weekday( $date ) ) : '',
			'{ma}'   => '' !== $region ? smb_t_code( $region ) : '',
			'{mien}' => '' !== $region ? smb_t_region( $region ) : '',
			'{gio}'  => '' !== $region ? smb_regions()[ $region ]['start'] : '',
		);
		return array_map( static fn( string $text ): string => strtr( $text, $words ), SMB_SITE['copy'][ $type ] ?? array() ) + $copy;
	},
	10,
	3
);

add_filter(
	'smb_predict_title',
	static fn( $title, $region, $date ) => strtr(
		SMB_SITE['copy']['predict']['title'],
		array(
			'{ma}'   => smb_t_code( $region ),
			'{mien}' => smb_t_region( $region ),
			'{ngay}' => smb_t_date( $date ),
			'{thu}'  => smb_t_weekday( smb_date_weekday( $date ) ),
		)
	),
	10,
	3
);

function smb_page_head( string $title, string $lead = '' ): string {
	$lead = '' !== $lead ? $lead : (string) ( $GLOBALS['smb_lead'] ?? '' );
	return '<header class="smb-pagetitle"><h1>' . esc_html( $title ) . '</h1>' . ( '' !== $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</header>';
}

function smb_layout( string $main ): string {
	return '<div class="smb-layout"><div class="smb-content">' . $main . smb_chat_section() . smb_page_intro() . '</div><div class="smb-margins">'
		. smb_cached_fragment( 'sl', 'smb_sidebar_left' ) . smb_cached_fragment( 'sr', 'smb_sidebar_right' ) . '</div></div>';
}

function smb_wide( string $main ): string {
	return '<div class="smb-large">' . $main . '</div>';
}

function smb_brand_link( int $height ): string {
	return '<a class="smb-symbol" href="' . esc_url( smb_url() ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' – Trang chủ">' . smb_logo( $height ) . '</a>';
}

function smb_main_nav(): string {
	$html = '<nav class="smb-navwrap" aria-label="Menu chính"><ul class="smb-pilot" id="smb-pilot">';
	foreach ( smb_menu( 'main' ) as $item ) {
		$html .= '<li><a class="smb-pilot-a" href="' . esc_url( $item['url'] ) . '"' . ( $item['here'] ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</a>';
		if ( $item['kids'] ) {
			$html .= '<ul class="smb-pilot-minor">';
			foreach ( $item['kids'] as $kid ) {
				$html .= '<li><a href="' . esc_url( $kid['url'] ) . '">' . esc_html( $kid['label'] ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		$html .= '</li>';
	}
	return $html . '</ul></nav>';
}

function smb_mode_button(): string {
	return '<button type="button" class="smb-iconbtn" data-smb-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">'
		. '<svg class="smb-kind-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		. '<svg class="smb-kind-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>';
}

function smb_menu_button(): string {
	return '<button type="button" class="smb-iconbtn smb-menubtn" aria-controls="smb-pilot" aria-expanded="false" aria-label="Mở menu">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

function smb_foot_columns(): string {
	$html = '';
	foreach ( smb_menu( 'foot' ) as $col ) {
		$html .= '<nav class="smb-lowerarea-vertical" aria-label="' . esc_attr( $col['label'] ) . '"><h2>' . esc_html( $col['label'] ) . '</h2><ul>';
		foreach ( $col['kids'] as $item ) {
			$html .= '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$html .= '</ul></nav>';
	}
	ob_start();
	dynamic_sidebar( 'smb-footer' );
	return $html . ob_get_clean();
}

function smb_foot_legal(): string {
	return '<div class="smb-lowerarea-rod"><span>© ' . esc_html( smb_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</span>' . smb_menu_links( 'legal' ) . '<span>Chơi có trách nhiệm · 18+</span></div>';
}

function smb_posts_block( string $title, int $count ): string {
	$ids = get_posts( array( 'numberposts' => $count, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<section class="smb-postlist"><h2 class="smb-sectionhead">' . esc_html( $title ) . '</h2><ul>';
	foreach ( $ids as $id ) {
		$html .= '<li><a href="' . esc_url( (string) get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) )
			. '<b>' . esc_html( get_the_title( $id ) ) . '</b><time datetime="' . esc_attr( (string) get_the_date( DATE_ATOM, $id ) ) . '">' . esc_html( (string) get_the_date( 'H:i d/m/Y', $id ) ) . '</time></a></li>';
	}
	return $html . '</ul></section>';
}
