<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		remove_action( 'generate_header', 'generate_construct_header' );
		remove_action( 'generate_footer', 'generate_construct_footer' );
		remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
		add_action( 'generate_header', 'xs_header' );
		add_action( 'generate_footer', 'xs_footer' );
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
add_filter( 'generate_show_title', static fn( $show ) => xs_route() ? false : $show );

add_filter(
	'xs_menu_section',
	static function ( $urls ) {
		$route = xs_route();
		if ( ! $route ) {
			return $urls;
		}
		switch ( $route['type'] ) {
			case 'region':
				return array( xs_url_region( $route['region'] ) );
			case 'province':
				$region = xs_province( $route['province'] )['region'] ?? '';
				return $region ? array( xs_url_region( $region ) ) : $urls;
			case 'vietlott':
				return array( xs_url_vietlott() );
			case 'stats':
				return array( xs_url_stats() );
			case 'check':
			case 'print':
				return array( xs_url( 'do-ve-so' ) );
			case 'dream':
				return array( xs_url( 'so-mo' ) );
			case 'schedule':
				return array( xs_url( 'lich-mo-thuong' ) );
			case 'book':
				return array( xs_url( 'so-ket-qua' ) );
		}
		return $urls;
	}
);

function xs_logo( int $height = 44 ): string {
	$own = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo', 0 ), 'full' );
	if ( $own && $own[2] ) {
		return '<img class="xs-logo-img" src="' . esc_url( $own[0] ) . '" width="' . (int) round( $height * $own[1] / $own[2] ) . '" height="' . $height . '" alt="' . esc_attr( XS_SITE['brand'] ) . '" decoding="async">';
	}
	$size = wp_getimagesize( XS_DIR . 'assets/img/logo.webp' ) ?: array( 4, 1 );
	return '<img class="xs-logo-img" src="' . esc_url( XS_URI . 'assets/img/logo.webp' ) . '" width="' . (int) round( $height * $size[0] / $size[1] ) . '" height="' . $height . '" alt="' . esc_attr( XS_SITE['brand'] ) . '" decoding="async">';
}

function xs_live_sig(): string {
	static $sig = null;
	if ( null !== $sig ) {
		return $sig;
	}
	$live  = xs_live();
	$parts = array( xs_today() );
	foreach ( xs_region_phases() as $r => $phase ) {
		$parts[] = $r . $phase[0];
	}
	foreach ( array( 'mb', 'mt', 'mn', 'mega645', 'power655' ) as $ch ) {
		$parts[] = $ch . ( $live[ $ch ]['d'] ?? '' ) . ( $live[ $ch ]['state'] ?? '' );
	}
	foreach ( xs_vl_latest() as $game => $v ) {
		$parts[] = xs_vl_is( $game, 'jackpot', 'digits' ) ? $game . $v['ky'] : '';
	}
	return $sig = substr( md5( implode( '|', $parts ) ), 0, 12 );
}

function xs_live_pending(): bool {
	$live = xs_live();
	$wd   = xs_date_weekday( xs_today() );
	foreach ( array_keys( xs_regions() ) as $r ) {
		if ( 'before' === xs_region_phase( $r ) || ! xs_schedule( $r, $wd ) ) {
			continue;
		}
		if ( ( $live[ $r ]['d'] ?? '' ) !== xs_today() || 'complete' !== ( $live[ $r ]['state'] ?? '' ) ) {
			return true;
		}
	}
	return false;
}

function xs_sidebar_left(): string {
	return '<aside class="xs-side xs-side-l" aria-label="Lịch quay và danh sách đài">' . xs_side_area( 'xs-left' ) . '</aside>';
}

function xs_pair_grid( array $items, string $class = '' ): string {
	$html = '<ul class="xs-pairs' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $pair => $sub ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . esc_html( $sub ) . '</span></li>';
	}
	return $html . '</ul>';
}

function xs_sidebar_right(): string {
	return '<aside class="xs-side xs-side-r" aria-label="Tra cứu và thống kê nhanh">' . xs_side_area( 'xs-right' ) . '</aside>';
}

add_filter( 'xs_news_frame', static fn( $frame, $main ) => '<main id="main" class="xs-site" tabindex="-1">' . xs_layout( $main ) . '</main>', 10, 2 );
