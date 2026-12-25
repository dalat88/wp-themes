<?php
defined( 'ABSPATH' ) || exit;

function ckgd_rewrite_rules() {
	add_rewrite_rule( '^truc-tiep-bong-da/([^/]+)-([a-zA-Z0-9]+)/?$', 'index.php?ckgd_view=match&ckgd_code=$matches[2]', 'top' );
	add_rewrite_rule( '^truc-tiep/([^/]+)-(\d+)/?$', 'index.php?ckgd_view=match&ckgd_code=$matches[2]', 'top' );
	add_rewrite_rule( '^phong-live/([^/]+)-([a-zA-Z0-9]+)/?$', 'index.php?ckgd_view=match&ckgd_code=$matches[2]', 'top' );
	add_rewrite_rule( '^lich-thi-dau/(\d{4}-\d{2}-\d{2})/?$', 'index.php?pagename=lich-thi-dau&ckgd_date=$matches[1]', 'top' );
	add_rewrite_rule( '^ket-qua(?:-bong-da)?/(\d{4}-\d{2}-\d{2})/?$', 'index.php?pagename=ket-qua-bong-da&ckgd_date=$matches[1]', 'top' );
	add_rewrite_rule( '^ket-qua/?$', 'index.php?pagename=ket-qua-bong-da&ckgd_date=old', 'top' );
	add_rewrite_rule( '^bang-xep-hang/([^/]+)-(\d+)/?$', 'index.php?pagename=bang-xep-hang&ckgd_id=$matches[2]', 'top' );
	add_rewrite_rule( '^giai-dau/([^/]+)-(\d+)/?$', 'index.php?pagename=giai-dau&ckgd_id=$matches[2]', 'top' );
}
add_action( 'init', 'ckgd_rewrite_rules' );

add_filter( 'query_vars', function ( $v ) {
	return array_merge( $v, [ 'ckgd_view', 'ckgd_id', 'ckgd_date', 'ckgd_code' ] );
} );

add_action( 'after_switch_theme', function () {
	ckgd_rewrite_rules();
	flush_rewrite_rules();
} );
add_action( 'init', function () {
	if ( get_option( 'ckgd_rules_ver' ) !== CKGD_VER ) {
		flush_rewrite_rules();
		update_option( 'ckgd_rules_ver', CKGD_VER );
	}
}, 99 );

function ckgd_resolve_code( $code ) {
	if ( '' === $code ) {
		return null;
	}
	$links = ckgd_lv_links();
	$m = ctype_digit( $code ) && strlen( $code ) <= 9 ? ckgd_match( (int) $code ) : null;
	if ( ! $m ) {
		$fid = $links['ev'][ $code ] ?? 0;
		$m   = $fid ? ckgd_match( $fid ) : null;
		if ( ! $m ) {
			return ckgd_lv_event( $code );
		}
	}
	if ( $m ) {
		$m['eid']     = $links['fx'][ $m['id'] ] ?? '';
		$m['streams'] = ckgd_streams_for( $m );
		$ev = $m['eid'] ? ckgd_lv_event( $m['eid'] ) : null;
		if ( $ev ) {
			foreach ( [ 'corners', 'votes', 'views', 'coaches', 'odds', 'winner', 'banner', 'desc', 'lcode' ] as $k ) {
				if ( ! empty( $ev[ $k ] ) && array_filter( (array) $ev[ $k ] ) ) {
					$m[ $k ] = $ev[ $k ];
				}
			}
			$m['ev'] = $ev;
		}
	}
	return $m;
}

function ckgd_view() {
	$view = (string) get_query_var( 'ckgd_view' );
	if ( '' === $view && is_page() ) {
		$tpl = (string) get_page_template_slug( get_queried_object_id() );
		if ( preg_match( '#^templates/([a-z]+)\.php$#', $tpl, $mm ) ) {
			$view = $mm[1];
		}
	}
	if ( 'leagues' === $view && get_query_var( 'ckgd_id' ) ) {
		$view = 'league';
	}
	return $view;
}

function ckgd_ctx() {
	static $ctx = null;
	if ( null !== $ctx ) {
		return $ctx;
	}
	$view = ckgd_view();
	$id   = (int) get_query_var( 'ckgd_id' );
	$ctx  = [ 'view' => $view, 'id' => $id ];
	if ( 'match' === $view ) {
		$ctx['match'] = ckgd_resolve_code( (string) get_query_var( 'ckgd_code' ) );
	} elseif ( in_array( $view, [ 'league', 'standings' ], true ) && $id ) {
		$ctx['league'] = ckgd_league( $id );
	}
	return $ctx;
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_feed() || is_robots() ) {
		return;
	}
	$view  = ckgd_view();
	$id    = (int) get_query_var( 'ckgd_id' );
	$paths = [ 'hot.json', 'live.json', 'video/livestream.json', 'video/all.json', 'leagues.json', 'standings/map.json' ];
	$top   = array_map( function ( $l ) { return 'standings/' . $l . '.json'; }, [ 39, 140, 135, 78, 61 ] );
	$days  = [];
	if ( in_array( $view, [ 'schedule', 'results' ], true ) && get_query_var( 'ckgd_date' ) ) {
		return;
	}
	if ( '' === $view && is_front_page() ) {
		$paths[] = ckgd_fx_path( wp_date( 'Y-m-d' ) );
		if ( in_array( CKGD_STORE, ['cakhia-giaidau-prime','cakhia-giaidau-bxh','cakhia-giaidau-giaidau','cakhia-giaidau-doidau'], true ) ) $paths = array_merge( $paths, $top );
		if ( 'cakhia-giaidau-video' === CKGD_STORE ) $paths = array_merge( $paths, [ 'video/live.json', 'video/news.json', 'video/playlists.json' ] );
	} elseif ( 'video' === $view ) {
		$paths = array_merge( $paths, [ 'video/live.json', 'video/news.json', 'video/playlists.json' ] );
	} elseif ( 'schedule' === $view ) {
		$days = ckgd_date_range( 0, 7 );
	} elseif ( 'results' === $view ) {
		$paths = array_merge( $paths, $top );
		$days  = ckgd_date_range( -7, 0 );
	} elseif ( 'match' === $view ) {
		$paths = array_merge( $paths, $top, [ 'video/live.json' ] );
		$days  = ckgd_date_range( -14, 10 );
	} elseif ( 'league' === $view ) {
		$paths[] = 'standings/' . $id . '.json';
		$days    = ckgd_date_range( -7, 7 );
	} elseif ( 'standings' === $view ) {
		$paths[] = 'standings/' . ( $id ?: 39 ) . '.json';
	}
	ckgd_prefetch( array_merge( $paths, array_map( 'ckgd_fx_path', $days ) ) );
}, 1 );

add_action( 'template_redirect', function () {
	$ctx = ckgd_ctx();
	if ( ! $ctx['view'] ) {
		return;
	}
	global $wp_query;
	$wp_query->is_404  = false;
	$wp_query->is_home = false;
	$missing = ( 'match' === $ctx['view'] && empty( $ctx['match'] ) ) || ( 'league' === $ctx['view'] && empty( $ctx['league'] ) ) || ( 'standings' === $ctx['view'] && ! empty( $ctx['id'] ) && empty( $ctx['league'] ) );
	if ( $missing ) {
		$wp_query->set_404();
		if ( ! empty( $GLOBALS['ckgd_api_down'] ) ) {
			status_header( 503 );
			header( 'Retry-After: 120' );
			nocache_headers();
		} else {
			status_header( 404 );
		}
		return;
	}
	if ( in_array( $ctx['view'], [ 'schedule', 'results' ], true ) && get_query_var( 'ckgd_date' ) ) {
		$d    = get_query_var( 'ckgd_date' );
		$base = home_url( 'schedule' === $ctx['view'] ? 'lich-thi-dau/' : 'ket-qua-bong-da/' );
		wp_redirect( $base . ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? '#' . $d : '' ), 301 );
		exit;
	}
	if ( 'match' === $ctx['view'] ) {
		$canon = ckgd_url_match( $ctx['match'] );
		$req   = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		if ( untrailingslashit( $req ) !== untrailingslashit( (string) wp_parse_url( $canon, PHP_URL_PATH ) ) ) {
			wp_safe_redirect( $canon, 301 );
			exit;
		}
	}
	status_header( 200 );
} );

add_filter( 'redirect_canonical', function ( $url ) {
	return get_query_var( 'ckgd_view' ) || get_query_var( 'ckgd_id' ) || get_query_var( 'ckgd_date' ) ? false : $url;
} );

add_filter( 'template_include', function ( $tpl ) {
	$ctx = ckgd_ctx();
	if ( ! $ctx['view'] || is_404() ) {
		return $tpl;
	}
	$file = CKGD_DIR . '/templates/' . $ctx['view'] . '.php';
	return file_exists( $file ) ? $file : $tpl;
} );


add_action( 'init', function () {
	if ( '/ckgd-sitemap.xml' === strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), '?' ) ) {
		wp_safe_redirect( home_url( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ? 'sitemap_index.xml' : 'wp-sitemap.xml' ), 301 );
		exit;
	}
}, 1 );
