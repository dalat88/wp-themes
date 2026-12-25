<?php
defined( 'ABSPATH' ) || exit;

function generate_xoso_rest_cache_headers( $response, $server, $request ) {
	if ( ! $response instanceof WP_REST_Response || ! $request instanceof WP_REST_Request || WP_REST_Server::READABLE !== $request->get_method() ) {
		return $response;
	}
	$route = $request->get_route();
	if ( 0 !== strpos( $route, '/xoso/v1/' ) ) {
		return $response;
	}

	$is_live     = false;
	$live_region = '';
	if ( '/xoso/v1/live' === $route ) {
		$is_live = generate_xoso_is_live_window();
	} elseif ( in_array( $route, array( '/xoso/v1/region', '/xoso/v1/province', '/xoso/v1/print-ticket' ), true ) ) {
		$live_region = generate_xoso_scalar_input( $request->get_param( 'region' ) );
		$is_live     = generate_xoso_region_is_live_cache_window( $live_region );
	} elseif ( '/xoso/v1/weekday' === $route ) {
		$today   = generate_xoso_live_weekday( generate_xoso_live_clock()->format( 'Y-m-d' ) );
		$is_live = ( $today['slug'] ?? '' ) === sanitize_key( generate_xoso_scalar_input( $request->get_param( 'weekday_all' ) ) ) && generate_xoso_is_live_window();
	} elseif ( '/xoso/v1/checker' === $route ) {
		$is_live = generate_xoso_is_live_window();
	}

	if ( $is_live ) {
		$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
		$response->header( 'Pragma', 'no-cache' );
		return $response;
	}
	if ( $response->get_status() < 200 || $response->get_status() >= 300 ) {
		$response->header( 'Cache-Control', 'no-store, max-age=0' );
		return $response;
	}

	$browser_ttl = '/xoso/v1/live' === $route ? 60 : 120;
	$edge_ttl    = '/xoso/v1/live' === $route ? 120 : 600;
	$until_live  = generate_xoso_seconds_until_live_window( $live_region );
	$browser_ttl = min( $browser_ttl, $until_live );
	$edge_ttl    = min( $edge_ttl, $until_live );
	$response->header( 'Cache-Control', 'public, max-age=' . $browser_ttl . ', s-maxage=' . $edge_ttl . ', stale-while-revalidate=60, stale-if-error=86400' );
	$encoded = wp_json_encode( $response->get_data(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	if ( is_string( $encoded ) ) {
		$etag = '"' . md5( $route . "\n" . $encoded ) . '"';
		$response->header( 'ETag', $etag );
		$client_etag = trim( (string) $request->get_header( 'if-none-match' ) );
		if ( $client_etag && in_array( $client_etag, array( $etag, 'W/' . $etag ), true ) ) {
			$response->set_status( 304 );
			$response->set_data( null );
		}
	}
	return $response;
}
add_filter( 'rest_post_dispatch', 'generate_xoso_rest_cache_headers', 20, 3 );

function generate_xoso_request_has_result_data() {
	if ( is_front_page() ) {
		return true;
	}
	$vars = array( 'xoso_region', 'xoso_weekday', 'xoso_weekday_archive', 'xoso_view', 'xoso_province', 'xoso_vietlott_game', 'xoso_stats', 'xoso_result_book' );
	foreach ( $vars as $var ) {
		if ( get_query_var( $var ) ) {
			return true;
		}
	}
	if ( function_exists( 'generate_xoso_current_region_archive_key' ) && generate_xoso_current_region_archive_key() ) {
		return true;
	}
	if ( function_exists( 'generate_xoso_current_utility' ) && in_array( generate_xoso_current_utility(), array( 'print', 'checker', 'embed' ), true ) ) {
		return true;
	}
	return false;
}

function generate_xoso_public_response_headers() {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=15552000' );
	}

	$method = strtoupper( (string) ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) );
	$uri    = (string) ( $_SERVER['REQUEST_URI'] ?? '' );
	if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) || is_user_logged_in() || is_admin() || generate_xoso_is_rest_request() || is_feed() || is_search() || is_404() || is_preview() || get_query_var( 'sitemap' ) || preg_match( '#/(?:robots\.txt|[^/?]+sitemap[^/?]*\.xml)(?:\?|$)#i', $uri ) ) {
		return;
	}

	$has_result_data = generate_xoso_request_has_result_data();
	if ( generate_xoso_is_live_window() && $has_result_data ) {
		nocache_headers();
		header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0', true );
		return;
	}
	if ( $has_result_data ) {
		$until_live  = generate_xoso_seconds_until_live_window();
		$browser_ttl = min( 60, $until_live );
		$edge_ttl    = min( 600, $until_live );
		header( 'Cache-Control: public, max-age=' . $browser_ttl . ', s-maxage=' . $edge_ttl, true );
		return;
	}
	header( 'Cache-Control: public, max-age=60, s-maxage=600, stale-while-revalidate=120, stale-if-error=86400', true );
}
add_action( 'send_headers', 'generate_xoso_public_response_headers', 20 );

