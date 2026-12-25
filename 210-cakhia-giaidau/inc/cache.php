<?php
defined( 'ABSPATH' ) || exit;

defined( 'CKGD_PAGE_CACHE_MIN' ) || define( 'CKGD_PAGE_CACHE_MIN', 600 );

function ckgd_page_ttl_map() {
	return apply_filters( 'ckgd_page_ttl_map', [
		'home'      => 30,
		'live'      => 30,
		'match'     => 30,
		'schedule'  => 120,
		'results'   => 120,
		'video'     => 300,
		'standings' => 600,
		'leagues'   => 600,
		'league'    => 600,
		'page'      => 600,
	] );
}

function ckgd_page_route() {
	if ( is_search() || is_feed() || is_robots() || is_trackback() ) {
		return '';
	}
	$view = function_exists( 'ckgd_view' ) ? ckgd_view() : '';
	if ( '' !== $view ) {
		return $view;
	}
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_singular() || is_category() || is_tag() || is_home() ) {
		return 'page';
	}
	return '';
}

function ckgd_cache_no_file_cache() {
	defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
	add_filter( 'do_rocket_generate_caching_files', '__return_false' );
	add_filter( 'cache_enabler_bypass_cache', '__return_true' );
	add_filter( 'litespeed_const_DONOTCACHEPAGE', '__return_false' );
}

function ckgd_cache_send_public( $ttl ) {
	$ttl = max( 1, (int) $ttl );
	if ( defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_control_set_cacheable', 'ckgd page ttl' );
		do_action( 'litespeed_control_set_ttl', $ttl );
	}
	if ( $ttl < CKGD_PAGE_CACHE_MIN ) {
		ckgd_cache_no_file_cache();
	}
	if ( headers_sent() ) {
		return;
	}
	header_remove( 'Pragma' );
	header_remove( 'Expires' );
	header( 'Cache-Control: public, max-age=' . min( $ttl, 60 ) . ', s-maxage=' . $ttl );
	header( 'X-Accel-Expires: ' . $ttl );
	header( 'CDN-Cache-Control: max-age=' . $ttl );
	header( 'X-LiteSpeed-Cache-Control: public,max-age=' . $ttl );
}

function ckgd_cache_send_nocache( $reason = 'ckgd nocache' ) {
	if ( defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_control_set_nocache', $reason );
	}
	defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
	add_filter( 'do_rocket_generate_caching_files', '__return_false' );
	add_filter( 'cache_enabler_bypass_cache', '__return_true' );
	if ( headers_sent() ) {
		return;
	}
	nocache_headers();
	header( 'X-Accel-Expires: 0' );
	header( 'CDN-Cache-Control: no-store' );
	header( 'X-LiteSpeed-Cache-Control: no-cache' );
}

function ckgd_cache_private_request() {
	return is_user_logged_in() || is_preview() || is_customize_preview() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? 'GET', [ 'GET', 'HEAD' ], true )
		|| ( is_singular() && post_password_required() );
}

function ckgd_cache_decide() {
	$code = (int) http_response_code();
	if ( ckgd_cache_private_request() ) {
		ckgd_cache_send_nocache( 'ckgd private' );
		return;
	}
	if ( is_404() || $code >= 300 ) {
		ckgd_cache_send_nocache( 'ckgd status ' . $code );
		return;
	}
	$route = ckgd_page_route();
	$map   = ckgd_page_ttl_map();
	if ( '' === $route || ! isset( $map[ $route ] ) ) {
		return;
	}
	if ( ! empty( $GLOBALS['ckgd_api_down'] ) ) {
		$GLOBALS['ckgd_page_ttl'] = 0;
		ckgd_cache_send_nocache( 'ckgd api down' );
		return;
	}
	$ttl = (int) $map[ $route ];
	if ( ! empty( $GLOBALS['ckgd_refresh_q'] ) ) {
		$ttl = min( $ttl, 15 );
	}
	$GLOBALS['ckgd_page_ttl'] = $ttl;
	ckgd_cache_send_public( $ttl );
}
add_action( 'template_redirect', 'ckgd_cache_decide', PHP_INT_MAX );

add_filter( 'template_include', function ( $tpl ) {
	$ttl = $GLOBALS['ckgd_page_ttl'] ?? 0;
	if ( $ttl && ! empty( $GLOBALS['ckgd_api_down'] ) ) {
		$GLOBALS['ckgd_page_ttl'] = 0;
		ckgd_cache_send_nocache( 'ckgd api down' );
	} elseif ( $ttl > 15 && ! empty( $GLOBALS['ckgd_refresh_q'] ) ) {
		$GLOBALS['ckgd_page_ttl'] = 15;
		ckgd_cache_send_public( 15 );
	}
	return $tpl;
}, PHP_INT_MAX );

add_action( 'shutdown', function () {
	if ( ! empty( $GLOBALS['ckgd_page_ttl'] ) && ! empty( $GLOBALS['ckgd_api_down'] ) && defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_control_set_nocache', 'ckgd api down' );
	}
}, 0 );

add_filter( 'wp_redirect', function ( $location ) {
	if ( $location && ! is_admin() && ! wp_doing_ajax() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		ckgd_cache_send_nocache( 'ckgd redirect' );
	}
	return $location;
}, 99 );

function ckgd_rest_ttl( $route, $req ) {
	if ( 0 === strpos( $route, '/ckgd/v1/day' ) ) {
		$d     = (string) $req->get_param( 'date' );
		$today = wp_date( 'Y-m-d' );
		return $d && $d < $today ? 3600 : ( $d === $today || ! $d ? 30 : 300 );
	}
	$map = apply_filters( 'ckgd_rest_ttl_map', [
		'/ckgd/v1/streams' => 20,
		'/ckgd/v1/match/'  => 20,
		'/ckgd/v1/predict' => 300,
	] );
	foreach ( $map as $prefix => $ttl ) {
		if ( 0 === strpos( $route, $prefix ) ) {
			return (int) $ttl;
		}
	}
	return 0;
}

add_filter( 'rest_post_dispatch', function ( $res, $server, $req ) {
	if ( ! ( $res instanceof WP_REST_Response ) || 'GET' !== $req->get_method() || 0 !== strpos( (string) $req->get_route(), '/ckgd/v1/' ) ) {
		return $res;
	}
	$ttl = ckgd_rest_ttl( (string) $req->get_route(), $req );
	if ( ! $ttl ) {
		return $res;
	}
	if ( 200 !== $res->get_status() || ! empty( $GLOBALS['ckgd_api_down'] ) ) {
		$res->header( 'Cache-Control', 'no-cache, must-revalidate, max-age=0' );
		$res->header( 'X-Accel-Expires', '0' );
		$res->header( 'CDN-Cache-Control', 'no-store' );
		return $res;
	}
	if ( ! empty( $GLOBALS['ckgd_refresh_q'] ) ) {
		$ttl = min( $ttl, 10 );
	}
	$res->header( 'Cache-Control', 'public, max-age=' . min( $ttl, 60 ) . ', s-maxage=' . $ttl );
	$res->header( 'X-Accel-Expires', (string) $ttl );
	$res->header( 'CDN-Cache-Control', 'max-age=' . $ttl );
	$res->header( 'X-LiteSpeed-Cache-Control', 'public,max-age=' . $ttl );
	if ( defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_control_set_ttl', $ttl );
	}
	return $res;
}, 99, 3 );

function ckgd_purge_page_cache() {
	$done = [];
	if ( defined( 'LSCWP_V' ) || has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all' );
		$done[] = 'LiteSpeed';
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$done[] = 'WP Rocket';
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
		$done[] = 'W3 Total Cache';
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
		$done[] = 'WP Super Cache';
	}
	if ( has_action( 'wpfc_clear_all_cache' ) ) {
		do_action( 'wpfc_clear_all_cache' );
		$done[] = 'WP Fastest Cache';
	}
	if ( has_action( 'cache_enabler_clear_complete_cache' ) ) {
		do_action( 'cache_enabler_clear_complete_cache' );
		$done[] = 'Cache Enabler';
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
		$done[] = 'SiteGround';
	}
	if ( has_action( 'breeze_clear_all_cache' ) ) {
		do_action( 'breeze_clear_all_cache' );
		$done[] = 'Breeze';
	}
	if ( has_action( 'wphb_clear_page_cache' ) ) {
		do_action( 'wphb_clear_page_cache' );
		$done[] = 'Hummingbird';
	}
	if ( has_action( 'rt_nginx_helper_purge_all' ) ) {
		do_action( 'rt_nginx_helper_purge_all' );
		$done[] = 'Nginx Helper';
	}
	do_action( 'ckgd_purge_page_cache', $done );
	return $done;
}

function ckgd_cache_sig() {
	$sig = CKGD_VER;
	foreach ( [ '/style.css', '/assets/css/app.css', '/assets/js/app.js' ] as $f ) {
		$sig .= '|' . (int) @filemtime( CKGD_DIR . $f );
	}
	return $sig;
}

function ckgd_cache_legacy() {
	global $wpdb;
	$up = wp_upload_dir( null, false );
	foreach ( [ WP_CONTENT_DIR . '/cache/ckgd', $up['basedir'] . '/ckgd-cache', untrailingslashit( get_temp_dir() ) . '/ckgd-cache-' . substr( md5( ABSPATH ), 0, 8 ) ] as $dir ) {
		if ( ! is_dir( $dir ) ) {
			continue;
		}
		foreach ( (array) glob( $dir . '/*' ) as $f ) {
			is_file( $f ) && @unlink( $f );
		}
		@rmdir( $dir );
	}
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name REGEXP '^ckgd_c[il]_[0-9a-f]{32}' OR option_name = 'ckgd_api_errors'" );
	wp_cache_delete( 'notoptions', 'options' );
	wp_cache_delete( 'alloptions', 'options' );
}

add_action( 'init', function () {
	$sig = ckgd_cache_sig();
	if ( get_option( 'ckgd_cache_sig' ) === $sig ) {
		return;
	}
	update_option( 'ckgd_cache_sig', $sig, true );
	ckgd_cache_legacy();
	ckgd_purge_page_cache();
}, 999 );

add_action( 'after_switch_theme', function () {
	update_option( 'ckgd_cache_sig', ckgd_cache_sig(), true );
	ckgd_cache_legacy();
	ckgd_purge_page_cache();
} );
add_action( 'customize_save_after', 'ckgd_purge_page_cache' );
