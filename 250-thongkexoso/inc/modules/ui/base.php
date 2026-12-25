<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		remove_action( 'generate_header', 'generate_construct_header' );
		remove_action( 'generate_footer', 'generate_construct_footer' );
		remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
		add_action( 'generate_header', 'tkx_header' );
		add_action( 'generate_footer', 'tkx_footer' );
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
add_filter( 'generate_show_title', static fn( $show ) => tkx_route() ? false : $show );

add_filter(
	'tkx_menu_section',
	static function ( $urls ) {
		$route = tkx_route();
		if ( ! $route ) {
			return $urls;
		}
		switch ( $route['type'] ) {
			case 'region':
				return array( tkx_url_region( $route['region'] ) );
			case 'province':
				$region = tkx_province( $route['province'] )['region'] ?? '';
				return $region ? array( tkx_url_region( $region ) ) : $urls;
			case 'vietlott':
				return array( tkx_url_vietlott() );
			case 'stats':
				return array( tkx_url_stats() );
			case 'check':
			case 'print':
				return array( tkx_url( 'do-ve-so' ) );
			case 'dream':
				return array( tkx_url( 'so-mo' ) );
			case 'schedule':
				return array( tkx_url( 'lich-mo-thuong' ) );
			case 'book':
				return array( tkx_url( 'so-ket-qua' ) );
		}
		return $urls;
	}
);

function tkx_logo( int $height = 44 ): string {
	$own = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo', 0 ), 'full' );
	if ( $own && $own[2] ) {
		return '<img class="tkx-crestmark-img" src="' . esc_url( $own[0] ) . '" width="' . (int) round( $height * $own[1] / $own[2] ) . '" height="' . $height . '" alt="' . esc_attr( TKX_SITE['brand'] ) . '" decoding="async">';
	}
	$size = wp_getimagesize( TKX_DIR . 'assets/img/logo.webp' ) ?: array( 4, 1 );
	return '<img class="tkx-crestmark-img" src="' . esc_url( TKX_URI . 'assets/img/logo.webp' ) . '" width="' . (int) round( $height * $size[0] / $size[1] ) . '" height="' . $height . '" alt="' . esc_attr( TKX_SITE['brand'] ) . '" decoding="async">';
}

function tkx_live_sig(): string {
	static $sig = null;
	if ( null !== $sig ) {
		return $sig;
	}
	$live  = tkx_live();
	$parts = array( tkx_today() );
	foreach ( tkx_region_phases() as $r => $phase ) {
		$parts[] = $r . $phase[0];
	}
	foreach ( array( 'mb', 'mt', 'mn', 'mega645', 'power655' ) as $ch ) {
		$parts[] = $ch . ( $live[ $ch ]['d'] ?? '' ) . ( $live[ $ch ]['state'] ?? '' );
	}
	foreach ( tkx_vl_latest() as $game => $v ) {
		$parts[] = tkx_vl_is( $game, 'jackpot', 'digits' ) ? $game . $v['ky'] : '';
	}
	return $sig = substr( md5( implode( '|', $parts ) ), 0, 12 );
}

function tkx_live_pending(): bool {
	$live = tkx_live();
	$wd   = tkx_date_weekday( tkx_today() );
	foreach ( array_keys( tkx_regions() ) as $r ) {
		if ( 'before' === tkx_region_phase( $r ) || ! tkx_schedule( $r, $wd ) ) {
			continue;
		}
		if ( ( $live[ $r ]['d'] ?? '' ) !== tkx_today() || 'complete' !== ( $live[ $r ]['state'] ?? '' ) ) {
			return true;
		}
	}
	return false;
}

function tkx_sidebar_left(): string {
	return '<aside class="tkx-beside tkx-beside-l" aria-label="Lịch quay và danh sách đài">' . tkx_side_area( 'tkx-left' ) . '</aside>';
}

function tkx_pair_grid( array $items, string $class = '' ): string {
	$html = '<ul class="tkx-twosomes' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $pair => $sub ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . esc_html( $sub ) . '</span></li>';
	}
	return $html . '</ul>';
}

function tkx_sidebar_right(): string {
	return '<aside class="tkx-beside tkx-beside-degree" aria-label="Tra cứu và thống kê nhanh">' . tkx_side_area( 'tkx-right' ) . '</aside>';
}

add_filter( 'tkx_news_frame', static fn( $frame, $main ) => '<main id="main" class="tkx-outer" tabindex="-1">' . tkx_layout( $main ) . '</main>', 10, 2 );
