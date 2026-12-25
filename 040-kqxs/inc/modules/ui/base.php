<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		remove_action( 'generate_header', 'generate_construct_header' );
		remove_action( 'generate_footer', 'generate_construct_footer' );
		remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
		add_action( 'generate_header', 'kqx_header' );
		add_action( 'generate_footer', 'kqx_footer' );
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
add_filter( 'generate_show_title', static fn( $show ) => kqx_route() ? false : $show );

add_filter(
	'kqx_menu_section',
	static function ( $urls ) {
		$route = kqx_route();
		if ( ! $route ) {
			return $urls;
		}
		switch ( $route['type'] ) {
			case 'region':
				return array( kqx_url_region( $route['region'] ) );
			case 'province':
				$region = kqx_province( $route['province'] )['region'] ?? '';
				return $region ? array( kqx_url_region( $region ) ) : $urls;
			case 'vietlott':
				return array( kqx_url_vietlott() );
			case 'stats':
				return array( kqx_url_stats() );
			case 'check':
			case 'print':
				return array( kqx_url( 'do-ve-so' ) );
			case 'dream':
				return array( kqx_url( 'so-mo' ) );
			case 'schedule':
				return array( kqx_url( 'lich-mo-thuong' ) );
			case 'book':
				return array( kqx_url( 'so-ket-qua' ) );
		}
		return $urls;
	}
);

function kqx_logo( int $height = 44 ): string {
	$own = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo', 0 ), 'full' );
	if ( $own && $own[2] ) {
		return '<img class="kqx-logotype-img" src="' . esc_url( $own[0] ) . '" width="' . (int) round( $height * $own[1] / $own[2] ) . '" height="' . $height . '" alt="' . esc_attr( KQX_SITE['brand'] ) . '" decoding="async">';
	}
	$size = wp_getimagesize( KQX_DIR . 'assets/img/logo.webp' ) ?: array( 4, 1 );
	return '<img class="kqx-logotype-img" src="' . esc_url( KQX_URI . 'assets/img/logo.webp' ) . '" width="' . (int) round( $height * $size[0] / $size[1] ) . '" height="' . $height . '" alt="' . esc_attr( KQX_SITE['brand'] ) . '" decoding="async">';
}

function kqx_live_sig(): string {
	static $sig = null;
	if ( null !== $sig ) {
		return $sig;
	}
	$live  = kqx_live();
	$parts = array( kqx_today() );
	foreach ( kqx_region_phases() as $r => $phase ) {
		$parts[] = $r . $phase[0];
	}
	foreach ( array( 'mb', 'mt', 'mn', 'mega645', 'power655' ) as $ch ) {
		$parts[] = $ch . ( $live[ $ch ]['d'] ?? '' ) . ( $live[ $ch ]['state'] ?? '' );
	}
	foreach ( kqx_vl_latest() as $game => $v ) {
		$parts[] = kqx_vl_is( $game, 'jackpot', 'digits' ) ? $game . $v['ky'] : '';
	}
	return $sig = substr( md5( implode( '|', $parts ) ), 0, 12 );
}

function kqx_live_pending(): bool {
	$live = kqx_live();
	$wd   = kqx_date_weekday( kqx_today() );
	foreach ( array_keys( kqx_regions() ) as $r ) {
		if ( 'before' === kqx_region_phase( $r ) || ! kqx_schedule( $r, $wd ) ) {
			continue;
		}
		if ( ( $live[ $r ]['d'] ?? '' ) !== kqx_today() || 'complete' !== ( $live[ $r ]['state'] ?? '' ) ) {
			return true;
		}
	}
	return false;
}

function kqx_sidebar_left(): string {
	return '<aside class="kqx-edge kqx-edge-l" aria-label="Lịch quay và danh sách đài">' . kqx_side_area( 'kqx-left' ) . '</aside>';
}

function kqx_pair_grid( array $items, string $class = '' ): string {
	$html = '<ul class="kqx-matches' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $pair => $sub ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . esc_html( $sub ) . '</span></li>';
	}
	return $html . '</ul>';
}

function kqx_sidebar_right(): string {
	return '<aside class="kqx-edge kqx-edge-level" aria-label="Tra cứu và thống kê nhanh">' . kqx_side_area( 'kqx-right' ) . '</aside>';
}

add_filter( 'kqx_news_frame', static fn( $frame, $main ) => '<main id="main" class="kqx-pagewrap" tabindex="-1">' . kqx_layout( $main ) . '</main>', 10, 2 );
