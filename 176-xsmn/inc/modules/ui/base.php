<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		remove_action( 'generate_header', 'generate_construct_header' );
		remove_action( 'generate_footer', 'generate_construct_footer' );
		remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
		add_action( 'generate_header', 'smn_header' );
		add_action( 'generate_footer', 'smn_footer' );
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
add_filter( 'generate_show_title', static fn( $show ) => smn_route() ? false : $show );

add_filter(
	'smn_menu_section',
	static function ( $urls ) {
		$route = smn_route();
		if ( ! $route ) {
			return $urls;
		}
		switch ( $route['type'] ) {
			case 'region':
				return array( smn_url_region( $route['region'] ) );
			case 'province':
				$region = smn_province( $route['province'] )['region'] ?? '';
				return $region ? array( smn_url_region( $region ) ) : $urls;
			case 'vietlott':
				return array( smn_url_vietlott() );
			case 'stats':
				return array( smn_url_stats() );
			case 'check':
			case 'print':
				return array( smn_url( 'do-ve-so' ) );
			case 'dream':
				return array( smn_url( 'so-mo' ) );
			case 'schedule':
				return array( smn_url( 'lich-mo-thuong' ) );
			case 'book':
				return array( smn_url( 'so-ket-qua' ) );
		}
		return $urls;
	}
);

function smn_logo( int $height = 44 ): string {
	$own = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo', 0 ), 'full' );
	if ( $own && $own[2] ) {
		return '<img class="smn-crestmark-img" src="' . esc_url( $own[0] ) . '" width="' . (int) round( $height * $own[1] / $own[2] ) . '" height="' . $height . '" alt="' . esc_attr( SMN_SITE['brand'] ) . '" decoding="async">';
	}
	$size = wp_getimagesize( SMN_DIR . 'assets/img/logo.webp' ) ?: array( 4, 1 );
	return '<img class="smn-crestmark-img" src="' . esc_url( SMN_URI . 'assets/img/logo.webp' ) . '" width="' . (int) round( $height * $size[0] / $size[1] ) . '" height="' . $height . '" alt="' . esc_attr( SMN_SITE['brand'] ) . '" decoding="async">';
}

function smn_live_sig(): string {
	static $sig = null;
	if ( null !== $sig ) {
		return $sig;
	}
	$live  = smn_live();
	$parts = array( smn_today() );
	foreach ( smn_region_phases() as $r => $phase ) {
		$parts[] = $r . $phase[0];
	}
	foreach ( array( 'mb', 'mt', 'mn', 'mega645', 'power655' ) as $ch ) {
		$parts[] = $ch . ( $live[ $ch ]['d'] ?? '' ) . ( $live[ $ch ]['state'] ?? '' );
	}
	foreach ( smn_vl_latest() as $game => $v ) {
		$parts[] = smn_vl_is( $game, 'jackpot', 'digits' ) ? $game . $v['ky'] : '';
	}
	return $sig = substr( md5( implode( '|', $parts ) ), 0, 12 );
}

function smn_live_pending(): bool {
	$live = smn_live();
	$wd   = smn_date_weekday( smn_today() );
	foreach ( array_keys( smn_regions() ) as $r ) {
		if ( 'before' === smn_region_phase( $r ) || ! smn_schedule( $r, $wd ) ) {
			continue;
		}
		if ( ( $live[ $r ]['d'] ?? '' ) !== smn_today() || 'complete' !== ( $live[ $r ]['state'] ?? '' ) ) {
			return true;
		}
	}
	return false;
}

function smn_sidebar_left(): string {
	return '<aside class="smn-wing smn-wing-l" aria-label="Lịch quay và danh sách đài">' . smn_side_area( 'smn-left' ) . '</aside>';
}

function smn_pair_grid( array $items, string $class = '' ): string {
	$html = '<ul class="smn-partners' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $pair => $sub ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . esc_html( $sub ) . '</span></li>';
	}
	return $html . '</ul>';
}

function smn_sidebar_right(): string {
	return '<aside class="smn-wing smn-wing-class" aria-label="Tra cứu và thống kê nhanh">' . smn_side_area( 'smn-right' ) . '</aside>';
}

add_filter( 'smn_news_frame', static fn( $frame, $main ) => '<main id="main" class="smn-pagewrap" tabindex="-1">' . smn_layout( $main ) . '</main>', 10, 2 );
