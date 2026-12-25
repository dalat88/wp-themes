<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const TKX_RULES_VERSION = '8';

function tkx_url( string $path = '' ): string {
	$path = trim( $path, '/' );
	return home_url( '' === $path ? '/' : '/' . $path . '/' );
}

function tkx_url_region( string $region, string $extra = '' ): string {
	$slug = tkx_regions()[ $region ]['slug'] ?? 'mien-bac';
	return tkx_url( 'xo-so-' . $slug . ( '' !== $extra ? '/' . $extra : '' ) );
}

function tkx_url_region_date( string $region, string $date ): string {
	return tkx_url_with_date( tkx_url_region( $region ), $date );
}

function tkx_url_region_weekday( string $region, string $weekday ): string {
	return tkx_url_region( $region, strtolower( tkx_regions()[ $region ]['short'] ?? 'xsmb' ) . '-' . ( tkx_weekdays()[ $weekday ]['slug'] ?? 'thu-2' ) );
}

function tkx_url_trial( string $region ): string {
	return add_query_arg( 'mien', $region, tkx_url( 'quay-thu-xo-so' ) );
}

function tkx_date_pending( string $region, string $date ): bool {
	return $date > tkx_today() || ( $date === tkx_today() && 'before' === tkx_region_phase( $region ) );
}

function tkx_redirect_trial( string $region ): void {
	wp_safe_redirect( tkx_url_trial( $region ), 302, 'Xoso' );
	exit;
}

function tkx_url_with_date( string $base, string $date ): string {
	return '' !== $date ? $base . '?ngay=' . tkx_date_slug( $date ) : $base;
}

function tkx_url_date( string $date ): string {
	return tkx_url_with_date( tkx_url( 'so-ket-qua' ), $date );
}

function tkx_url_province( string $slug, string $date = '' ): string {
	return tkx_url_with_date( tkx_url( 'xo-so-' . $slug ), $date );
}

function tkx_query_date(): ?string {
	if ( ! isset( $_GET['ngay'] ) ) {
		return null;
	}
	$d = tkx_date_from_slug( sanitize_title( wp_unslash( (string) $_GET['ngay'] ) ) );
	return '' !== $d && $d >= tkx_min_date() && $d <= tkx_date_shift( tkx_today(), 366 ) ? $d : '';
}

function tkx_url_vietlott( string $game = '', string $date = '' ): string {
	$path = 'vietlott';
	if ( '' !== $game ) {
		$path .= '/' . ( tkx_vl_games()[ $game ]['slug'] ?? $game );
	}
	return tkx_url_with_date( tkx_url( $path ), '' !== $game ? $date : '' );
}

function tkx_url_vietlott_ky( string $game, string $ky ): string {
	return tkx_url( 'vietlott/' . ( tkx_vl_games()[ $game ]['slug'] ?? $game ) . '/ky-' . $ky );
}

function tkx_url_stats( string $type = '', string $target = '' ): string {
	if ( '' === $type ) {
		return tkx_url( 'thong-ke' );
	}
	$slug = isset( tkx_regions()[ $target ] ) ? tkx_regions()[ $target ]['slug'] : $target;
	return tkx_url( 'thong-ke/' . $type . '-' . $slug );
}

add_filter(
	'query_vars',
	static function ( array $vars ): array {
		return array_merge( $vars, array( 'tkx', 'tkx_a', 'tkx_b' ) );
	}
);

function tkx_add_rewrite_rules(): void {
	$rules = array(
		'^xo-so-(mien-bac|mien-trung|mien-nam)(?:/([a-z0-9-]+))?/?$' => 'index.php?tkx=region&tkx_a=$matches[1]&tkx_b=$matches[2]',
		'^xo-so-ngay-(\d{2}-\d{2}-\d{4})/?$'                       => 'index.php?tkx=date&tkx_a=$matches[1]',
		'^xo-so-([a-z-]+)(?:/([a-z0-9-]+))?/?$'                    => 'index.php?tkx=province&tkx_a=$matches[1]&tkx_b=$matches[2]',
		'^vietlott(?:/([a-z0-9-]+))?(?:/([a-z0-9-]+))?/?$'         => 'index.php?tkx=vietlott&tkx_a=$matches[1]&tkx_b=$matches[2]',
		'^thong-ke(?:/([a-z0-9-]+))?/?$'                           => 'index.php?tkx=stats&tkx_a=$matches[1]',
		'^do-ve-so/?$'                                             => 'index.php?tkx=check',
		'^lich-mo-thuong/?$'                                       => 'index.php?tkx=schedule',
		'^in-ve-so/?$'                                             => 'index.php?tkx=print',
		'^so-mo/?$'                                                => 'index.php?tkx=dream',
		'^so-ket-qua/?$'                                           => 'index.php?tkx=book',
		'^truc-tiep-xo-so/?$'                                      => 'index.php?tkx=live',
		'^quay-thu-xo-so/?$'                                       => 'index.php?tkx=trial',
		'^(kq)?x[s]([a-z]{2,4})/?$'                               => 'index.php?tkx=alias&tkx_a=$matches[2]',
	);
	foreach ( $rules as $regex => $query ) {
		add_rewrite_rule( $regex, $query, 'top' );
	}
}
add_action( 'init', 'tkx_add_rewrite_rules' );

add_action(
	'init',
	static function (): void {
		if ( tkx_is_active() && get_option( 'tkx_rules_version' ) !== TKX_RULES_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'tkx_rules_version', TKX_RULES_VERSION, true );
		}
	},
	99
);
add_action( 'after_switch_theme', static fn() => delete_option( 'tkx_rules_version' ) );

function tkx_route(): ?array {
	return $GLOBALS['tkx_route'] ?? null;
}

function tkx_parse_segment( string $seg ): ?array {
	if ( '' === $seg ) {
		return array( 'kind' => 'none', 'value' => '' );
	}
	if ( 0 === strpos( $seg, 'ngay-' ) ) {
		$date = tkx_date_from_slug( substr( $seg, 5 ) );
		return '' !== $date && $date >= tkx_min_date() && $date <= tkx_date_shift( tkx_today(), 366 ) ? array( 'kind' => 'date', 'value' => $date ) : null;
	}
	if ( preg_match( '/^x[s](mb|mt|mn)-(.+)$/', $seg, $m ) ) {
		$wd = tkx_weekday_from_slug( $m[2] );
		return '' !== $wd ? array( 'kind' => 'weekday', 'value' => $wd, 'code' => $m[1] ) : null;
	}
	if ( preg_match( '/^trang-(\d{1,4})$/', $seg, $m ) && (int) $m[1] >= 2 ) {
		return array( 'kind' => 'page', 'value' => (int) $m[1] );
	}
	$wd = tkx_weekday_from_slug( $seg );
	return '' !== $wd ? array( 'kind' => 'weekday', 'value' => $wd ) : null;
}

add_action(
	'parse_request',
	static function ( WP $wp ): void {
		$type = (string) ( $wp->query_vars['tkx'] ?? '' );
		if ( '' === $type ) {
			return;
		}
		$a     = sanitize_title( (string) ( $wp->query_vars['tkx_a'] ?? '' ) );
		$b     = sanitize_title( (string) ( $wp->query_vars['tkx_b'] ?? '' ) );
		$route = null;

		switch ( $type ) {
			case 'region':
				$seg = tkx_parse_segment( $b );
				if ( $seg ) {
					$route = array(
						'type'   => 'region',
						'region' => tkx_region_from_slug( $a ),
					);
					$region = $route['region'];
					$q      = tkx_query_date();
					if ( 'date' === $seg['kind'] ) {
						tkx_redirect( tkx_url_region_date( $region, $seg['value'] ) );
					} elseif ( null !== $q && 'none' === $seg['kind'] ) {
						if ( '' === $q ) {
							tkx_redirect( tkx_url_region( $region ) );
						}
						if ( tkx_date_pending( $region, $q ) ) {
							tkx_redirect_trial( $region );
						}
						$route['date'] = $q;
					} elseif ( 'weekday' === $seg['kind'] ) {
						if ( ( $seg['code'] ?? '' ) !== $region ) {
							tkx_redirect( tkx_url_region_weekday( $region, $seg['value'] ) );
						}
						$route['weekday'] = $seg['value'];
					} elseif ( 'page' === $seg['kind'] ) {
						tkx_redirect( tkx_url_region( $region ) );
					}
				}
				break;

			case 'date':
				$date = tkx_date_from_slug( $a );
				if ( '' !== $date ) {
					tkx_redirect( tkx_url_date( $date ) );
				}
				break;

			case 'province':
				$slug = tkx_province_alias( $a );
				$seg  = tkx_parse_segment( $b );
				if ( '' !== $slug && $slug !== $a ) {
					tkx_redirect( tkx_url_province( $slug, 'date' === ( $seg['kind'] ?? '' ) ? $seg['value'] : '' ) );
				}
				if ( tkx_province( $a ) && $seg && 'weekday' !== $seg['kind'] ) {
					$route = array(
						'type'     => 'province',
						'province' => $a,
					);
					$q = tkx_query_date();
					if ( 'date' === $seg['kind'] ) {
						tkx_redirect( tkx_url_province( $a, $seg['value'] ) );
					} elseif ( 'page' === $seg['kind'] ) {
						tkx_redirect( tkx_url_province( $a ) );
					} elseif ( null !== $q ) {
						if ( '' === $q ) {
							tkx_redirect( tkx_url_province( $a ) );
						}
						$p = tkx_province( $a );
						if ( tkx_date_pending( $p['region'], $q ) && in_array( tkx_date_weekday( $q ), $p['days'], true ) ) {
							tkx_redirect_trial( $p['region'] );
						}
						$route['date'] = $q;
					}
				} elseif ( ! tkx_province( $a ) ) {
					$page = get_page_by_path( 'xo-so-' . $a . ( '' !== $b ? '/' . $b : '' ) );
					if ( $page ) {
						$wp->query_vars = array( 'page_id' => $page->ID );
						return;
					}
				}
				break;

			case 'vietlott':
				$game = '' === $a ? '' : tkx_vl_from_slug( $a );
				if ( '' !== $game && tkx_vl_games()[ $game ]['slug'] !== $a ) {
					tkx_redirect( preg_match( '/^ky-(\d{3,8})$/', $b, $m ) ? tkx_url_vietlott_ky( $game, $m[1] ) : tkx_url_vietlott( $game ) );
				}
				if ( '' !== $game && preg_match( '/^ky-(\d{3,8})$/', $b, $m ) && tkx_vl_draw( $game, $m[1] )[0] ) {
					$route = array(
						'type' => 'vietlott',
						'game' => $game,
						'ky'   => $m[1],
					);
					break;
				}
				$seg = tkx_parse_segment( $b );
				if ( ( '' === $a || '' !== $game ) && $seg && in_array( $seg['kind'], array( 'none', 'date', 'page' ), true ) && ( '' !== $game || 'none' === $seg['kind'] ) ) {
					$route = array(
						'type' => 'vietlott',
						'game' => $game,
					);
					$q = '' !== $game ? tkx_query_date() : null;
					if ( 'date' === $seg['kind'] ) {
						tkx_redirect( tkx_url_vietlott( $game, $seg['value'] ) );
					} elseif ( 'page' === $seg['kind'] ) {
						tkx_redirect( tkx_url_vietlott( $game ) );
					} elseif ( null !== $q ) {
						if ( '' === $q || $q > tkx_today() ) {
							tkx_redirect( tkx_url_vietlott( $game ) );
						}
						$route['date'] = $q;
					}
				}
				break;

			case 'stats':
				$stat = tkx_parse_stats_slug( $a );
				if ( $stat ) {
					$route = array( 'type' => 'stats' ) + $stat;
				}
				break;

			case 'check':
			case 'schedule':
			case 'print':
			case 'dream':
			case 'trial':
				$route = array( 'type' => $type );
				break;

			case 'book':
				$q = tkx_query_date();
				if ( null === $q ) {
					$route = array( 'type' => 'book' );
					break;
				}
				if ( '' === $q ) {
					tkx_redirect( tkx_url( 'so-ket-qua' ) );
				}
				if ( $q > tkx_today() || ( tkx_today() === $q && 'before' === tkx_region_phase( 'mn' ) ) ) {
					tkx_redirect_trial( tkx_region_order()[0] );
				}
				$route = array(
					'type' => 'date',
					'date' => $q,
				);
				break;

			case 'live':
				tkx_redirect( tkx_url() );
				break;

			case 'alias':
				$target = tkx_alias_target( $a );
				if ( '' !== $target ) {
					tkx_redirect( $target );
				}
				break;
		}

		if ( $route ) {
			$GLOBALS['tkx_route'] = $route;
			$wp->query_vars = array( 'tkx' => $type );
		} else {
			$GLOBALS['tkx_route'] = array( 'type' => '404' );
			$wp->query_vars      = array( 'tkx' => '404' );
		}
	}
);

function tkx_province_alias( string $slug ): string {
	$aliases = array(
		'ho-chi-minh'     => 'tp-hcm',
		'tp-ho-chi-minh'  => 'tp-hcm',
		'hcm'             => 'tp-hcm',
		'tphcm'           => 'tp-hcm',
		'sai-gon'         => 'tp-hcm',
		'hue'             => 'thua-thien-hue',
		'tt-hue'          => 'thua-thien-hue',
		'ba-ria-vung-tau' => 'vung-tau',
		'dac-lac'         => 'dak-lak',
		'daklak'          => 'dak-lak',
		'dac-nong'        => 'dak-nong',
		'thu-do'          => 'ha-noi',
		'hanoi'           => 'ha-noi',
		'khanh-hoa-nha-trang' => 'khanh-hoa',
	);
	return $aliases[ $slug ] ?? ( tkx_province( $slug ) ? $slug : '' );
}

function tkx_alias_target( string $code ): string {
	$regions = array(
		'mb' => 'mb',
		'mt' => 'mt',
		'mn' => 'mn',
	);
	if ( isset( $regions[ $code ] ) ) {
		return tkx_url_region( $regions[ $code ] );
	}
	$slug = tkx_province_from_code( 'TKX' . $code );
	return '' !== $slug ? tkx_url_province( $slug ) : '';
}

function tkx_parse_stats_slug( string $slug ): ?array {
	if ( '' === $slug ) {
		return array(
			'stat'   => 'hub',
			'target' => '',
		);
	}
	foreach ( array_keys( tkx_stat_types() ) as $type ) {
		if ( 0 === strpos( $slug, $type . '-' ) ) {
			$rest   = substr( $slug, strlen( $type ) + 1 );
			$region = tkx_region_from_slug( $rest );
			if ( '' !== $region ) {
				return array(
					'stat'   => $type,
					'target' => $region,
				);
			}
			if ( tkx_province( $rest ) ) {
				return array(
					'stat'   => $type,
					'target' => $rest,
				);
			}
		}
	}
	return null;
}

function tkx_stat_types(): array {
	return array(
		'lo-gan'        => array(
			'name' => 'Lô gan',
			'tab'  => 'Lô gan',
			'seo'  => 'Thống kê lô gan',
			'desc' => 'Các cặp số lâu chưa về nhất, kỷ lục gan và ngày về gần nhất.',
		),
		'tan-suat-loto' => array(
			'name' => 'Tần suất lô tô',
			'tab'  => 'Tần suất',
			'seo'  => 'Thống kê tần suất lô tô',
			'desc' => 'Số lần về của từng cặp số 00–99 trong 10 đến 200 kỳ gần nhất.',
			'n'    => array( 10, 30, 60, 100, 200 ),
		),
		'giai-dac-biet' => array(
			'name' => 'Bảng đặc biệt',
			'tab'  => 'Đặc biệt',
			'seo'  => 'Bảng giải đặc biệt theo tháng',
			'desc' => 'Giải đặc biệt theo từng ngày trong tháng, kèm đầu, đuôi và tổng.',
		),
		'dau-duoi'      => array(
			'name' => 'Đầu đuôi',
			'tab'  => 'Đầu đuôi',
			'seo'  => 'Thống kê đầu đuôi lô tô',
			'desc' => 'Số lần về của từng đầu và đuôi lô tô trong các kỳ gần nhất.',
			'n'    => array( 10, 30, 60, 100 ),
		),
		'lo-roi'        => array(
			'name' => 'Lô rơi',
			'tab'  => 'Lô rơi',
			'seo'  => 'Thống kê lô rơi',
			'desc' => 'Các cặp số về lại ngay kỳ sau, số cặp rơi mỗi kỳ và cặp rơi nhiều nhất.',
			'n'    => array( 10, 30, 60, 100 ),
		),
		'tong'          => array(
			'name' => 'Thống kê tổng',
			'tab'  => 'Tổng',
			'seo'  => 'Thống kê tổng lô tô và giải đặc biệt',
			'desc' => 'Tổng hai chữ số cuối (0–9) của lô tô và giải đặc biệt từng kỳ.',
			'n'    => array( 10, 30, 60, 100 ),
		),
		'chan-le'       => array(
			'name' => 'Chẵn lẻ tài xỉu',
			'tab'  => 'Chẵn lẻ',
			'seo'  => 'Thống kê chẵn lẻ, tài xỉu',
			'desc' => 'Tỷ lệ chẵn lẻ, tài (50–99) xỉu (00–49) của lô tô và giải đặc biệt.',
			'n'    => array( 10, 30, 60, 100 ),
		),
	);
}

function tkx_stat_targets(): array {
	return array_merge( array_keys( tkx_regions() ), array_keys( array_filter( tkx_provinces(), static fn( $p ) => 'mb' !== $p['region'] ) ) );
}

function tkx_redirect( string $url ): void {
	wp_safe_redirect( $url, 301, 'Xoso' );
	exit;
}

add_action(
	'wp',
	static function (): void {
		$route = tkx_route();
		if ( ! $route && is_front_page() && tkx_option( 'home' ) ) {
			$GLOBALS['tkx_route'] = array( 'type' => 'home' );
			return;
		}
		if ( ! $route ) {
			return;
		}
		global $wp_query;
		if ( '404' === $route['type'] ) {
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
			return;
		}
		$wp_query->posts      = array();
		$wp_query->post       = null;
		$wp_query->post_count = 0;
		$GLOBALS['post']      = null;
		remove_action( 'generate_after_header', 'generate_featured_page_header', 10 );
		remove_action( 'generate_before_content', 'generate_featured_page_header_inside_single', 10 );
		$wp_query->is_404     = false;
		$wp_query->is_home    = false;
		$wp_query->is_page    = false;
		$wp_query->is_singular = false;
		status_header( 200 );

		if ( ! is_user_logged_in() && ! in_array( $route['type'], array( 'check', 'print' ), true ) ) {
			header( 'Cache-Control: public, max-age=' . ( tkx_any_live_window() ? 10 : 120 ) );
		}
	}
);

add_filter( 'redirect_canonical', static fn( $url ) => tkx_route() ? false : $url );

add_filter(
	'template_include',
	static function ( string $template ): string {
		$route = tkx_route();
		if ( ( $route && '404' !== $route['type'] ) || is_404() ) {
			return TKX_DIR . 'templates/page.php';
		}
		return $template;
	},
	99
);

add_filter( 'generate_sidebar_layout', static fn() => 'no-sidebar' );

add_filter(
	'body_class',
	static function ( array $classes ): array {
		$route = tkx_route() ?? ( is_404() ? array( 'type' => '404' ) : null );
		if ( $route ) {
			$classes[] = 'tkx-folio';
			$classes[] = 'tkx-folio-' . $route['type'];
		} elseif ( is_home() || is_archive() || is_search() || is_singular( 'post' ) ) {
			$classes[] = 'tkx-folio';
			$classes[] = 'tkx-folio-news';
		}
		return $classes;
	}
);
