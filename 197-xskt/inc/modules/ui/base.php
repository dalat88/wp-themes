<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		remove_action( 'generate_header', 'generate_construct_header' );
		remove_action( 'generate_footer', 'generate_construct_footer' );
		remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
		add_action( 'generate_header', 'skt_header' );
		add_action( 'generate_footer', 'skt_footer' );
	},
	20
);

add_filter(
	'generate_option_defaults',
	static function ( $defaults ) {
		$defaults['nav_position_setting'] = '';
		return $defaults;
	}
);
add_filter( 'generate_show_title', static fn( $show ) => skt_route() ? false : $show );

add_filter(
	'skt_menu_section',
	static function ( $urls ) {
		$route = skt_route();
		if ( ! $route ) {
			return $urls;
		}
		switch ( $route['type'] ) {
			case 'region':
				return array( skt_url_region( $route['region'] ) );
			case 'province':
				$region = skt_province( $route['province'] )['region'] ?? '';
				return $region ? array( skt_url_region( $region ) ) : $urls;
			case 'vietlott':
				return array( skt_url_vietlott() );
			case 'stats':
				return array( skt_url_stats() );
			case 'check':
			case 'print':
				return array( skt_url( 'do-ve-so' ) );
			case 'dream':
				return array( skt_url( 'so-mo' ) );
			case 'schedule':
				return array( skt_url( 'lich-mo-thuong' ) );
			case 'book':
				return array( skt_url( 'so-ket-qua' ) );
		}
		return $urls;
	}
);

function skt_logo( int $height = 44 ): string {
	$own = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo', 0 ), 'full' );
	if ( $own && $own[2] ) {
		return '<img class="skt-crestmark-img" src="' . esc_url( $own[0] ) . '" width="' . (int) round( $height * $own[1] / $own[2] ) . '" height="' . $height . '" alt="' . esc_attr( SKT_SITE['brand'] ) . '" decoding="async">';
	}
	$size = wp_getimagesize( SKT_DIR . 'assets/img/logo.webp' ) ?: array( 4, 1 );
	return '<img class="skt-crestmark-img" src="' . esc_url( SKT_URI . 'assets/img/logo.webp' ) . '" width="' . (int) round( $height * $size[0] / $size[1] ) . '" height="' . $height . '" alt="' . esc_attr( SKT_SITE['brand'] ) . '" decoding="async">';
}

function skt_live_sig(): string {
	static $sig = null;
	if ( null !== $sig ) {
		return $sig;
	}
	$live  = skt_live();
	$parts = array( skt_today() );
	foreach ( skt_region_phases() as $r => $phase ) {
		$parts[] = $r . $phase[0];
	}
	foreach ( array( 'mb', 'mt', 'mn', 'mega645', 'power655' ) as $ch ) {
		$parts[] = $ch . ( $live[ $ch ]['d'] ?? '' ) . ( $live[ $ch ]['state'] ?? '' );
	}
	foreach ( skt_vl_latest() as $game => $v ) {
		$parts[] = skt_vl_is( $game, 'jackpot', 'digits' ) ? $game . $v['ky'] : '';
	}
	return $sig = substr( md5( implode( '|', $parts ) ), 0, 12 );
}

function skt_live_pending(): bool {
	$live = skt_live();
	$wd   = skt_date_weekday( skt_today() );
	foreach ( array_keys( skt_regions() ) as $r ) {
		if ( 'before' === skt_region_phase( $r ) || ! skt_schedule( $r, $wd ) ) {
			continue;
		}
		if ( ( $live[ $r ]['d'] ?? '' ) !== skt_today() || 'complete' !== ( $live[ $r ]['state'] ?? '' ) ) {
			return true;
		}
	}
	return false;
}

function skt_sidebar_left(): string {
	return '<aside class="skt-sidepart skt-sidepart-l" aria-label="Lịch quay và danh sách đài">' . skt_side_area( 'skt-left' ) . '</aside>';
}

function skt_pair_grid( array $items, string $class = '' ): string {
	$html = '<ul class="skt-dyads' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $pair => $sub ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . esc_html( $sub ) . '</span></li>';
	}
	return $html . '</ul>';
}

function skt_sidebar_right(): string {
	return '<aside class="skt-sidepart skt-sidepart-tier" aria-label="Tra cứu và thống kê nhanh">' . skt_side_area( 'skt-right' ) . '</aside>';
}

add_filter( 'skt_news_frame', static fn( $frame, $main ) => '<main id="main" class="skt-housing" tabindex="-1">' . skt_layout( $main ) . '</main>', 10, 2 );
