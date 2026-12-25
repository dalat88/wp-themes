<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		remove_action( 'generate_header', 'generate_construct_header' );
		remove_action( 'generate_footer', 'generate_construct_footer' );
		remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
		add_action( 'generate_header', 'dvs_header' );
		add_action( 'generate_footer', 'dvs_footer' );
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
add_filter( 'generate_show_title', static fn( $show ) => dvs_route() ? false : $show );

add_filter(
	'dvs_menu_section',
	static function ( $urls ) {
		$route = dvs_route();
		if ( ! $route ) {
			return $urls;
		}
		switch ( $route['type'] ) {
			case 'region':
				return array( dvs_url_region( $route['region'] ) );
			case 'province':
				$region = dvs_province( $route['province'] )['region'] ?? '';
				return $region ? array( dvs_url_region( $region ) ) : $urls;
			case 'vietlott':
				return array( dvs_url_vietlott() );
			case 'stats':
				return array( dvs_url_stats() );
			case 'check':
			case 'print':
				return array( dvs_url( 'do-ve-so' ) );
			case 'dream':
				return array( dvs_url( 'so-mo' ) );
			case 'schedule':
				return array( dvs_url( 'lich-mo-thuong' ) );
			case 'book':
				return array( dvs_url( 'so-ket-qua' ) );
		}
		return $urls;
	}
);

function dvs_logo( int $height = 44 ): string {
	$own = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo', 0 ), 'full' );
	if ( $own && $own[2] ) {
		return '<img class="dvs-emblem-img" src="' . esc_url( $own[0] ) . '" width="' . (int) round( $height * $own[1] / $own[2] ) . '" height="' . $height . '" alt="' . esc_attr( DVS_SITE['brand'] ) . '" decoding="async">';
	}
	$size = wp_getimagesize( DVS_DIR . 'assets/img/logo.webp' ) ?: array( 4, 1 );
	return '<img class="dvs-emblem-img" src="' . esc_url( DVS_URI . 'assets/img/logo.webp' ) . '" width="' . (int) round( $height * $size[0] / $size[1] ) . '" height="' . $height . '" alt="' . esc_attr( DVS_SITE['brand'] ) . '" decoding="async">';
}

function dvs_live_sig(): string {
	static $sig = null;
	if ( null !== $sig ) {
		return $sig;
	}
	$live  = dvs_live();
	$parts = array( dvs_today() );
	foreach ( dvs_region_phases() as $r => $phase ) {
		$parts[] = $r . $phase[0];
	}
	foreach ( array( 'mb', 'mt', 'mn', 'mega645', 'power655' ) as $ch ) {
		$parts[] = $ch . ( $live[ $ch ]['d'] ?? '' ) . ( $live[ $ch ]['state'] ?? '' );
	}
	foreach ( dvs_vl_latest() as $game => $v ) {
		$parts[] = dvs_vl_is( $game, 'jackpot', 'digits' ) ? $game . $v['ky'] : '';
	}
	return $sig = substr( md5( implode( '|', $parts ) ), 0, 12 );
}

function dvs_live_pending(): bool {
	$live = dvs_live();
	$wd   = dvs_date_weekday( dvs_today() );
	foreach ( array_keys( dvs_regions() ) as $r ) {
		if ( 'before' === dvs_region_phase( $r ) || ! dvs_schedule( $r, $wd ) ) {
			continue;
		}
		if ( ( $live[ $r ]['d'] ?? '' ) !== dvs_today() || 'complete' !== ( $live[ $r ]['state'] ?? '' ) ) {
			return true;
		}
	}
	return false;
}

function dvs_sidebar_left(): string {
	return '<aside class="dvs-flank dvs-flank-l" aria-label="Lịch quay và danh sách đài">' . dvs_side_area( 'dvs-left' ) . '</aside>';
}

function dvs_pair_grid( array $items, string $class = '' ): string {
	$html = '<ul class="dvs-partners' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
	foreach ( $items as $pair => $sub ) {
		$html .= '<li><b>' . esc_html( sprintf( '%02d', $pair ) ) . '</b><span>' . esc_html( $sub ) . '</span></li>';
	}
	return $html . '</ul>';
}

function dvs_sidebar_right(): string {
	return '<aside class="dvs-flank dvs-flank-degree" aria-label="Tra cứu và thống kê nhanh">' . dvs_side_area( 'dvs-right' ) . '</aside>';
}

add_filter( 'dvs_news_frame', static fn( $frame, $main ) => '<main id="main" class="dvs-frameset" tabindex="-1">' . dvs_layout( $main ) . '</main>', 10, 2 );
