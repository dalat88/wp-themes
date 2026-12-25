<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once __DIR__ . '/class-xoso-master.php';
require_once dirname( __DIR__ ) . '/statistics/class-statistics-40.php';

final class Xoso_URLs {
	const VERSION = '2026-11-08.master.4-stats40';
	private static $routes;
	private static $aliases;
	private static $base;

	public static function merge_vietlott( $regional ) {
		static $merged;
		if ( isset( $merged ) ) {
			return $merged;
		}
		$days = array();
		$errors = 0;
		$is_stale = is_wp_error( $regional ) || ! empty( $regional['stale'] );
		if ( ! is_wp_error( $regional ) ) {
			foreach ( $regional['data']['items'] ?? array() as $item ) {
				$days[ $item['d'] ] = $item;
			}
		} else {
			++$errors;
		}
		foreach ( self::products() as $slug => $key ) {
			$source = generate_xoso_get_province_archive( $key );
			if ( is_wp_error( $source ) ) {
				++$errors;
				continue;
			}
			if ( ! empty( $source['stale'] ) ) {
				$is_stale = true;
			}
			foreach ( $source['data']['items'] ?? array() as $item ) {
				$date = $item['d'] ?? '';
				if ( ! self::valid_date( $date ) ) {
					continue;
				}
				if ( empty( $days[ $date ][ $key ] ) ) {
					$days[ $date ]['d'] = $date;
					$days[ $date ][ $key ] = $item;
				} elseif (
					empty( $days[ $date ][ $key ]['ky'] )
						&& ! empty( $item['ky'] )
						&& ( $days[ $date ][ $key ]['numbers'] ?? array() ) === ( $item['numbers'] ?? array() )
				) {
					$days[ $date ][ $key ]['ky'] = $item['ky'];
				}
			}
		}
		if ( ! $days ) {
			return is_wp_error( $regional )
				? $regional
				: new WP_Error( 'vietlott_unavailable', 'Chưa tải được kết quả Vietlott.' );
		}
		krsort( $days );
		$merged = is_wp_error( $regional )
			? array( 'data' => array( 'items' => array_values( $days ) ), 'stale' => true )
			: $regional;
		$merged['data']['items'] = array_values( $days );
		$merged['stale'] = $is_stale;
		if ( $errors ) {
			$merged['partial_failure'] = true;
		}
		return $merged;
	}

	public static function regions() {
		return array( 'xsmb', 'xsmn', 'xsmt' );
	}

	public static function weekdays() {
		return array( 'thu-2', 'thu-3', 'thu-4', 'thu-5', 'thu-6', 'thu-7', 'chu-nhat' );
	}

	public static function stations() {
		$out = array();
		foreach ( generate_xoso_provinces() as $region => $items ) {
			foreach ( $items as $source => $label ) {
				$slug = 'tp-ho-chi-minh' === $source ? 'tp-hcm' : $source;
				$out[ $slug ] = array(
					'source' => $source,
					'api' => array( 'tp-ho-chi-minh' => 'tp-hcm', 'da-lat' => 'lam-dong' )[ $source ] ?? $source,
					'region' => $region,
					'label' => $label
				);
			}
		}
		return $out;
	}

	public static function station_slug( $source ) {
		foreach ( self::stations() as $slug => $item ) {
			if ( $item['source'] === $source || $slug === $source ) {
				return $slug;
			}
		}
		return '';
	}

	public static function products() {
		return array( 'mega-645' => 'mega645', 'power-655' => 'power655' );
	}

	public static function product_schedule() {
		return array( 'mega-645' => array( 3, 5, 0 ), 'power-655' => array( 2, 4, 6 ) );
	}

	public static function product_slug( $key ) {
		return array_search( $key, self::products(), true ) ?: '';
	}

	public static function stats() {
		return array(
			'lo-gan' => 'lo-gan',
			'gan-giai-dac-biet' => 'gan-dac-biet',
			'tan-suat' => 'tan-suat-lo-to',
			'lo-to' => 'nhanh',
			'giai-dac-biet' => 'dac-biet',
			'dau-duoi' => 'dau-duoi-lo-to',
			'tong' => 'tong-dac-biet',
			'chan-le' => 'chan-le',
			'lo-kep' => 'lo-kep',
			'giai-nhat' => 'giai-nhat',
			'tan-suat-cap' => 'tan-suat-cap-lo-to',
			'dau-duoi-dac-biet' => 'dau-duoi-dac-biet',
			'lo-cam' => 'lo-cam',
			'lo-roi' => 'lo-roi',
			'lo-xien' => 'lo-xien'
		);
	}

	public static function ranges() {
		return array( '15-ky' => 15, '30-ky' => 30, '45-ky' => 45, '60-ky' => 60 );
	}

	public static function base() {
		if ( null === self::$base ) {
			self::$base = rtrim( (string) get_option( 'home' ), '/' );
		}
		return self::$base;
	}

	public static function url( $path = '', $query = array() ) {
		$path = Xoso_Master::path( trim( $path, '/' ) );
		$url = self::base() . '/' . ( $path ? $path . '/' : '' );
		return $query ? add_query_arg( $query, $url ) : $url;
	}

	public static function date_url( $scope, $date ) {
		$date = self::valid_date( $date );
		if ( ! $date ) {
			return '';
		}
		$part = substr( $date, 8, 2 ) . '-' . substr( $date, 5, 2 ) . '-' . substr( $date, 0, 4 );
		if ( ! $scope || 'tat-ca' === $scope || '3mien-kqxs' === $scope ) {
			return self::url( 'kqxs-' . $part );
		}
		if ( in_array( $scope, self::regions(), true ) || 'vietlott' === $scope ) {
			return self::url( $scope . '-' . $part );
		}
		if ( $slug = self::station_slug( $scope ) ) {
			return self::url( 'xs-' . $slug . '-' . $part );
		}
		if ( $slug = self::product_slug( $scope ) ) {
			return self::url( 'vietlott/' . $slug . '-' . $part );
		}
		return '';
	}

	public static function draw_url( $product, $item, $items ) {
		$slug = self::product_slug( $product ) ?: ( isset( self::products()[ $product ] ) ? $product : '' );
		$id = (string) ( $item['ky'] ?? '' );
		if ( ! $slug || ! preg_match( '/^[0-9]+$/D', $id ) ) {
			return '';
		}
		$dates = array();
		foreach ( $items as $draw ) {
			if ( (string) ( $draw['ky'] ?? '' ) === $id ) {
				$dates[ $draw['d'] ] = true;
			}
		}
		$tail = 'ky-' . $id;
		if ( count( $dates ) > 1 ) {
			$date = self::valid_date( $item['d'] ?? '' );
			if ( ! $date ) {
				return '';
			}
			$tail .= '-ngay-' . substr( $date, 8, 2 ) . '-' . substr( $date, 5, 2 ) . '-' . substr( $date, 0, 4 );
		}
		return self::url( 'vietlott/' . $slug . '/' . $tail );
	}

	public static function valid_date( $date ) {
		if ( ! is_string( $date ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/D', $date ) ) {
			return '';
		}
		$obj = DateTimeImmutable::createFromFormat( '!Y-m-d', $date );
		return $obj && $obj->format( 'Y-m-d' ) === $date ? $date : '';
	}

	public static function selected_date() {
		$value = (string) get_query_var( 'xu_date' );
		if ( preg_match( '/^(\d{2})-(\d{2})-(\d{4})$/D', $value, $m ) ) {
			return self::valid_date( "$m[3]-$m[2]-$m[1]" );
		}
		return '';
	}

	private static function page( $path ) {
		$p = generate_xoso_pillar_page( $path );
		return $p ? (int) $p->ID : 0;
	}

	private static function add( $path, $query, $old = array() ) {
		$path = trim( $path, '/' );
		self::$routes[ $path ] = $query;
		foreach ( (array) $old as $alias ) {
			$alias = trim( $alias, '/' );
			if ( $alias !== $path ) {
				self::$aliases[ $alias ] = $path;
			}
		}
	}

	public static function registry() {
		if ( null !== self::$routes ) {
			return self::$routes;
		}
		self::$routes = self::$aliases = array();
		self::$aliases['kqxs'] = '';
		self::$aliases['ket-qua-xo-so-247'] = '';
		$region_pages = array();
		foreach ( generate_xoso_regions() as $region => $cfg ) {
			$id = self::page( $cfg['page_path'] );
			if ( ! $id ) {
				continue;
			}
			$region_pages[ $region ] = $id;
			self::add( $region, array( 'page_id' => $id, 'xoso_region' => $region ), array( $cfg['page_path'] ) );
			foreach ( self::weekdays() as $day ) {
				self::add(
					"$region/$day",
					array( 'page_id' => $id, 'xoso_region' => $region, 'xoso_weekday' => $day ),
					array( "$region/xo-so-$day" )
				);
			}
		}
		foreach ( generate_xoso_weekday_archive_configs() as $day => $cfg ) {
			$id = self::page( $cfg['page_path'] );
			if ( $id ) {
				self::add(
					"kqxs/$day",
					array( 'page_id' => $id, 'xoso_weekday_archive' => $day ),
					array( $cfg['page_path'] )
				);
			}
		}
		$codes = generate_xoso_province_codes();
		foreach ( self::stations() as $slug => $st ) {
			$q = array(
				'page_id' => $region_pages[ $st['region'] ] ?? null,
				'xoso_region' => $st['region'],
				'xoso_province' => $st['source'],
				'xoso_code' => $codes[ $st['source'] ],
				'xoso_view' => 'province'
			);
			self::add( 'xs-' . $slug, $q, array(
				$st['region'] . '/' . $codes[ $st['source'] ] . '-xo-so-' . $st['source']
			) );
			foreach ( array( 'du-doan', 'quay-thu' ) as $view ) {
				$v = $q;
				$v['xoso_view'] = $view;
				self::add( "$view/$slug", $v, array( $view . '-' . $codes[ $st['source'] ] ) );
			}
			self::$aliases[ 'lo-gan-' . $codes[ $st['source'] ] ] = 'thong-ke/lo-gan/' . $slug;
		}
		$v_id = self::page( 'vietlott' );
		self::add( 'vietlott', array( 'page_id' => $v_id ) );
		foreach ( self::products() as $slug => $key ) {
			$old = generate_xoso_vietlott_route_configs()[ $key ]['slug'] ?? $slug;
			self::add(
				'vietlott/' . $slug,
				array( 'page_id' => $v_id, 'xoso_vietlott_game' => $key ),
				array( 'vietlott/' . $old )
			);
		}
		foreach ( generate_xoso_vietlott_route_configs() as $key => $config ) {
			if ( generate_xoso_vietlott_listed( $key ) ) {
				self::add( 'vietlott/' . $config['slug'], array( 'page_id' => $v_id, 'xoso_vietlott_game' => $key ) );
			}
		}
		$book = self::page( 'so-ket-qua' );
		self::add( 'so-ket-qua', array( 'page_id' => $book ) );
		foreach ( self::regions() as $r ) {
			self::add(
				'so-ket-qua/' . $r,
				array( 'page_id' => $book, 'xoso_result_book' => $r ),
				array( "so-ket-qua/$r-30-ngay" )
			);
			foreach ( self::ranges() as $range => $count ) {
				self::add( "so-ket-qua/$r/$range", array(
					'page_id' => $book,
					'xoso_result_book' => $r,
					'xu_period' => $count
				) );
			}
		}
		foreach ( self::stations() as $slug => $st ) {
			self::add( 'so-ket-qua/' . $slug, array(
				'page_id' => $book,
				'xoso_result_book' => $st['region'],
				'xu_scope' => $slug
			) );
			foreach ( self::ranges() as $range => $count ) {
				self::add( "so-ket-qua/$slug/$range", array(
					'page_id' => $book,
					'xoso_result_book' => $st['region'],
					'xu_scope' => $slug,
					'xu_period' => $count
				) );
			}
		}
		$stats = self::page( 'thong-ke' );
		self::add( 'thong-ke', array( 'page_id' => $stats ) );
		foreach ( self::stats() as $slug => $key ) {
			if ( ! isset( generate_xoso_stats_types()[ $key ] ) ) {
				continue;
			}
			$old = generate_xoso_stats_types()[ $key ]['path'];
			self::add( 'thong-ke/' . $slug, array( 'page_id' => $stats, 'xoso_stats' => $key ), array( $old ) );
			foreach ( array_merge( self::regions(), array_keys( self::stations() ) ) as $scope ) {
				self::add( "thong-ke/$slug/$scope", array(
					'page_id' => $stats,
					'xoso_stats' => $key,
					'xu_scope' => $scope
				) );
			}
		}
		foreach ( self::products() as $slug => $key ) {
			self::add(
				'thong-ke/tan-suat/' . $slug,
				array( 'page_id' => $stats, 'xoso_stats' => $key ),
				array( generate_xoso_stats_types()[ $key ]['path'] )
			);
		}
		self::add( 'tra-cuu-so', array( 'page_id' => $stats, 'xoso_stats' => 'de-ve' ), array( 'thong-ke/de-ve' ) );
		foreach ( array_merge( self::regions(), array_keys( self::stations() ) ) as $scope ) {
			for ( $n = 0; $n < 100; ++$n ) {
				$number = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
				self::add( 'tra-cuu-so/' . $scope . '/' . $number, array(
					'page_id' => $stats,
					'xoso_stats' => 'de-ve',
					'xu_scope' => $scope,
					'xu_number' => $number
				) );
			}
		}

		foreach (
			array( 'xoso_trial' => generate_xoso_trial_routes(), 'xoso_cau_tool' => generate_xoso_cau_tool_types(), 'xoso_utility' => generate_xoso_utility_routes() ) as $var => $configs
		) {
			$back = $var === 'xoso_trial'
				? 'quay-thu'
				: ( $var === 'xoso_cau_tool' ? 'thong-ke-cau' : 'tien-ich-xo-so' );
			foreach ( $configs as $key => $cfg ) {
				$new = $cfg['path'];
				if ( $var === 'xoso_trial' ) {
					$new = 'quay-thu/' . $key;
				}
				if ( $var === 'xoso_utility' ) {
					$new = array(
						'calendar' => 'lich-mo-thuong',
						'checker' => 'do-ve-so',
						'print' => 'in-ve-do',
						'embed' => 'ma-nhung-xo-so',
						'index' => 'tien-ich-xo-so'
					)[ $key ];
				}
				self::add( $new, array( 'page_id' => self::page( $back ), $var => $key ), array( $cfg['path'] ) );
			}
		}
		foreach ( array_merge( array( 'vietlott' ), array_keys( self::products() ) ) as $scope ) {
			self::add( 'lich-mo-thuong/' . $scope, array(
				'page_id' => self::page( 'tien-ich-xo-so' ),
				'xoso_utility' => 'calendar',
				'xu_scope' => $scope
			) );
		}
		foreach ( self::products() as $slug => $key ) {
			self::add( 'quay-thu/' . $slug, array(
				'page_id' => self::page( 'quay-thu' ),
				'xoso_trial' => 'vietlott',
				'xu_scope' => $key
			) );
		}
		self::$aliases['quay-thu/vietlott'] = 'quay-thu/mega-645';
		foreach ( self::regions() as $r ) {
			self::add( 'lich-mo-thuong/' . $r, array(
				'page_id' => self::page( 'tien-ich-xo-so' ),
				'xoso_utility' => 'calendar',
				'xu_scope' => $r
			) );
		}
		foreach ( self::weekdays() as $d ) {
			self::add( 'lich-mo-thuong/' . $d, array(
				'page_id' => self::page( 'tien-ich-xo-so' ),
				'xoso_utility' => 'calendar',
				'xu_scope' => $d
			) );
		}
		foreach ( self::stations() as $slug => $st ) {
			self::add( 'lich-mo-thuong/' . $slug, array(
				'page_id' => self::page( 'tien-ich-xo-so' ),
				'xoso_utility' => 'calendar',
				'xu_scope' => $slug
			) );
			self::add( 'do-ve-so/' . $slug, array(
				'page_id' => self::page( 'tien-ich-xo-so' ),
				'xoso_utility' => 'checker',
				'xu_scope' => $slug
			) );
		}
		self::add( 'do-ve-so/xsmb', array(
			'page_id' => self::page( 'tien-ich-xo-so' ),
			'xoso_utility' => 'checker',
			'xu_scope' => 'xsmb'
		) );
		$dream = get_term_by( 'slug', 'so-mo', 'category' );
		if ( $dream ) {
			self::add( 'so-mo', array( 'cat' => $dream->term_id ) );
			self::add( 'so-mo/tra-cuu', array( 'cat' => $dream->term_id, 'xu_dream' => 'search' ) );
			self::add( 'so-mo/con-so', array( 'cat' => $dream->term_id, 'xu_dream' => 'numbers' ) );
			foreach ( generate_xoso_dream_categories() as $key => $label ) {
				if ( $key !== 'all' ) {
					self::add( 'so-mo/nhom/' . sanitize_title( $key ), array(
						'cat' => $dream->term_id,
						'xu_dream' => $key
					) );
				}
			}
			$numbers = array();
			foreach ( generate_xoso_dream_entries() as $entry ) {
				foreach ( $entry[4] ?? array() as $n ) {
					$numbers[ (string) $n ] = true;
				}
			}
			foreach ( array_keys( $numbers ) as $n ) {
				if ( preg_match( '/^\d{2}$/D', $n ) ) {
					self::add( 'so-mo/con-so/' . $n, array(
						'cat' => $dream->term_id,
						'xu_dream' => 'number',
						'xu_number' => $n
					) );
				}
			}
		}
		$news = get_term_by( 'slug', 'tin-xo-so', 'category' );
		if ( $news ) {
			self::add( 'tin-tuc', array( 'cat' => $news->term_id ), array( 'tin-xo-so' ) );
		}
		foreach ( get_terms( array( 'taxonomy' => array( 'category', 'post_tag' ), 'hide_empty' => false ) ) as $term ) {
			if ( $term->taxonomy === 'category' && in_array( $term->slug, array( 'so-mo', 'tin-xo-so' ), true ) ) {
				continue;
			}
			$path = ( $term->taxonomy === 'post_tag' ? 'kien-thuc' : 'tin-tuc' ) . '/chuyen-muc/' . $term->slug;
			self::add(
				$path,
				array( $term->taxonomy === 'post_tag' ? 'tag_id' : 'cat' => $term->term_id ),
				(
					$term->taxonomy === 'post_tag'
						? array( 'tag/' . $term->slug )
						: array( 'category/' . $term->slug, $term->slug )
				)
			);
			if ( $term->taxonomy === 'post_tag' && ! get_term_by( 'slug', $term->slug, 'category' ) ) {
				self::$aliases[ $term->slug ] = $path;
			}
		}
		foreach (
			get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1 ) ) as $post
		) {
			$path = self::post_path( $post );
			self::add( $path, array( 'p' => $post->ID ), array( 'du-doan/' . $post->post_name ) );
		}
		foreach ( get_users( array( 'has_published_posts' => true ) ) as $author ) {
			self::add(
				'tac-gia/' . $author->user_nicename,
				array( 'author' => $author->ID ),
				array( 'author/' . $author->user_nicename )
			);
		}
		self::add( 'tim-kiem', array( 's' => '' ) );
		self::add( 'dai-xs', array( 'page_id' => (int) get_option( 'page_on_front' ), 'xu_list' => 'all' ) );
		foreach ( self::regions() as $r ) {
			self::add( 'dai-xs/' . $r, array( 'page_id' => (int) get_option( 'page_on_front' ), 'xu_list' => $r ) );
		}
		foreach (
			get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1 ) ) as $page
		) {
			if ( (int) $page->ID === (int) get_option( 'page_on_front' ) ) {
				continue;
			}
			$path = self::normalize_path( get_page_uri( $page->ID ) );
			if ( ! isset( self::$routes[ $path ] ) ) {
				self::add( $path, array( 'page_id' => $page->ID ) );
			}
		}
		foreach ( (array) get_option( 'xoso_url_migration_aliases', array() ) as $old => $target ) {
			self::$aliases[ $old ] = $target;
		}
		foreach ( generate_xoso_legacy_redirects() as $old => $target ) {
			self::$aliases[ trim( $old, '/' ) ] = self::normalize_path( $target );
		}
		Xoso_Master::rebuild( self::$routes, self::$aliases );
		return self::$routes;
	}

	public static function post_path( $post ) {
		$bucket = get_post_meta( $post->ID, '_xoso_url_bucket', true );
		if ( ! in_array( $bucket, array( 'tin-tuc', 'kien-thuc', 'so-mo', 'du-doan' ), true ) ) {
			$slugs = wp_get_post_categories( $post->ID, array( 'fields' => 'slugs' ) );
			$bucket = (
				get_post_meta( $post->ID, '_generate_xoso_prediction_region', true )
					|| preg_match( '/^xs(?:mb|mn|mt)-[0-9]/', $post->post_name )
			)
				? 'du-doan'
				: (
					in_array( 'so-mo', $slugs, true )
						? 'so-mo'
						: ( in_array( 'tin-xo-so', $slugs, true ) ? 'tin-tuc' : 'kien-thuc' )
				);
		}
		if (
			$bucket === 'du-doan' && preg_match( '/^(xsmb|xsmn|xsmt)-(\d{4})-(\d{2})-(\d{2})$/D', $post->post_name, $m )
		) {
			return 'du-doan/' . $m[1] . '-' . $m[4] . '-' . $m[3] . '-' . $m[2];
		}
		return $bucket . '/' . $post->post_name;
	}

	public static function normalize_path( $path ) {
		$path = trim( (string) $path, '/' );
		self::registry();
		$seen = array();
		while ( isset( self::$aliases[ $path ] ) && ! isset( $seen[ $path ] ) ) {
			$seen[ $path ] = true;
			$path = self::$aliases[ $path ];
		}
		$path = Xoso_Master::path( $path );
		if ( strpos( $path, 'thong-ke' ) === 0 || strpos( $path, 'tra-cuu-so' ) === 0 ) {
			$seen = array();
			while ( isset( self::$aliases[ $path ] ) && ! isset( $seen[ $path ] ) ) {
				$seen[ $path ] = true;
				$path = self::$aliases[ $path ];
			}
		}
		if (
			preg_match( '/^vietlott-(\d{2})-(\d{2})-(\d{4})$/D', $path, $m )
				&& self::valid_date( $m[3] . '-' . $m[2] . '-' . $m[1] )
		) {
			return trim(
				wp_parse_url( Xoso_Master::dated( 'vietlott', $m[3] . '-' . $m[2] . '-' . $m[1] ), PHP_URL_PATH ),
				'/'
			);
		}
		return $path;
	}

	private static function resolve( $url, $link ) {
		static $busy = false;
		if ( $busy ) {
			return $url;
		}
		$busy = true;
		$found = $link();
		$busy = false;
		return is_string( $found ) && '' !== $found ? $found : $url;
	}

	public static function normalize( $url ) {
		if (
			! function_exists( 'generate_xoso_regions' )
				|| ! function_exists( 'generate_xoso_stats_types' )
				|| ! is_string( $url )
				|| ! $url
				|| $url[0] === '#'
		) {
			return $url;
		}
		$parts = wp_parse_url( $url );
		if ( ! $parts ) {
			return $url;
		}
		$host = wp_parse_url( self::base(), PHP_URL_HOST );
		if ( isset( $parts['host'] ) && strtolower( $parts['host'] ) !== strtolower( $host ) ) {
			return $url;
		}
		$path = trim( $parts['path'] ?? '', '/' );
		if ( in_array( $path, XP_AUTH_PATHS, true ) ) {
			return $url;
		}
		if ( preg_match( '#^search(?:/|$)#D', $path ) ) {
			return self::url( 'tim-kiem' );
		}
		if ( preg_match( '#(?:^|/)feed(?:/(?:rss2|rss|rdf|atom))?$#i', $path ) ) {
			return $url;
		}
		if ( preg_match(
			'#^(?:wp-admin|wp-json|wp-content|wp-includes|xoso-embed)(?:/|$)|\.(?:php|xml|txt|json|css|js|png|jpe?g|webp|svg|woff2?)$#i',
			$path
		) ) {
			return $url;
		}
		$query = array();
		if ( ! empty( $parts['query'] ) ) {
			parse_str( $parts['query'], $query );
		}
		foreach ( $query as $key => $value ) {
			if ( ! is_scalar( $value ) ) {
				unset( $query[ $key ] );
			}
		}
		if ( array_intersect(
			array( 'rest_route', 'preview', 'customize_changeset_uuid', 'feed' ),
			array_keys( $query )
		) ) {
			return $url;
		}
		foreach ( array( 'p', 'page_id' ) as $key ) {
			if ( isset( $query[ $key ] ) ) {
				$post = get_post( absint( $query[ $key ] ) );
				if ( $post && $post->post_status === 'publish' ) {
					return self::resolve( $url, fn() => get_permalink( $post ) );
				}
				return $url;
			}
		}
		if ( isset( $query['cat'] ) ) {
			$term = get_term( absint( $query['cat'] ), 'category' );
			if ( $term && ! is_wp_error( $term ) ) {
				return self::resolve( $url, fn() => get_term_link( $term ) );
			}
			return $url;
		}
		if ( isset( $query['author'] ) ) {
			$author = get_userdata( absint( $query['author'] ) );
			if ( $author ) {
				return self::resolve( $url, fn() => get_author_posts_url( $author->ID ) );
			}
			return $url;
		}
		if ( isset( $query['tag'] ) ) {
			$term = get_term_by( 'slug', (string) $query['tag'], 'post_tag' );
			if ( $term ) {
				return self::resolve( $url, fn() => get_term_link( $term ) );
			}
			return $url;
		}
		$query = array_intersect_key( $query, array_flip(
			array(
				'q', 'chu-cai', 'trang', 'so-ky', 'tu', 'den', 'xem', 'nam', 'ma_ky', 'mau', 'so', 'ngay', 'mien', 'ky',
				'xoso_day', 'xoso_place', 's'
			)
		) );
		if ( preg_match( '#^(.+)/page/([0-9]+)$#', $path, $m ) ) {
			$path = $m[1];
			$query['trang'] = (int) $m[2];
		}
		if ( preg_match( '#^ket-qua-xo-so-kqxs-(.+)-ngay-(\d{8})$#', $path, $m ) ) {
			$date = substr( $m[2], 0, 4 ) . '-' . substr( $m[2], 4, 2 ) . '-' . substr( $m[2], 6, 2 );
			$key = $m[1];
			$scope = '';
			if ( in_array( $key, array( 'mb-mien-bac', 'mn', 'mt' ), true ) ) {
				$scope = array( 'mb-mien-bac' => 'xsmb', 'mn' => 'xsmn', 'mt' => 'xsmt' )[ $key ];
			} elseif ( preg_match( '/^mb-(ha-noi|hai-phong|nam-dinh|quang-ninh|thai-binh|bac-ninh)$/D', $key ) ) {
				$scope = 'xsmb';
			} elseif ( strpos( $key, 'mb-' ) === 0 ) {
				return $url;
			} elseif ( preg_match( '/^(mn|mt)-(.+)$/', $key, $st ) ) {
				$scope = $st[2];
			}
			$new = self::date_url( $scope, $date );
			return $new ?: $url;
		}
		if ( preg_match( '#^ket-qua-xo-so-kqxs-3mien-kqxs-(hom-nay|hom-qua)$#', $path, $m ) ) {
			return self::date_url(
				'',
				generate_xoso_live_clock()->modify( $m[1] === 'hom-qua' ? '-1 day' : '+0 day' )->format( 'Y-m-d' )
			);
		}
		if ( isset( $query['xoso_day'] ) ) {
			$new = self::date_url( $query['xoso_place'] ?? '', (string) $query['xoso_day'] );
			if ( $new ) {
				return $new;
			}
		}
		if ( isset( $query['s'] ) ) {
			$path = 'tim-kiem';
			$query['q'] = $query['s'];
			unset( $query['s'] );
		}
		if ( isset( $query['trang'] ) && (string) $query['trang'] === '1' ) {
			unset( $query['trang'] );
		}
		$path = self::normalize_path( strtolower( $path ) );
		foreach ( array( 'ky' => 'so-ky', 'trang' => 'trang' ) as $old => $new ) {
			if ( isset( $query[ $old ] ) ) {
				$query[ $new ] = $query[ $old ];
				if ( $new !== $old ) {
					unset( $query[ $old ] );
				}
			}
		}
		return ( Xoso_Master::query_target( $path, $query ) ?: self::url( $path ) )
			. ( isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '' );
	}

	public static function setup() {
		add_action( 'parse_request', array( 'Xoso_Master', 'early_legacy' ), -1000 );
		add_action( 'init', array( __CLASS__, 'rewrites' ), 90 );
		add_filter( 'wp_redirect', array( __CLASS__, 'normalize' ), 999 );
		add_filter(
			'rest_post_dispatch',
			function ( $response, $server, $request ) {
				if ( strpos( $request->get_route(), '/xoso/v1/' ) !== 0 || ! ( $response instanceof WP_REST_Response ) ) {
					return $response;
				}
				$walk = function ( $value ) use ( &$walk ) {
					if ( is_array( $value ) ) {
						foreach ( $value as $key => $child ) {
							$value[ $key ] = $walk( $child );
						}
						return $value;
					}
					if ( ! is_string( $value ) ) {
						return $value;
					}
					return strpos( $value, '<' ) !== false
						? self::rewrite_html( $value )
						: ( preg_match( '#^https?://#', $value ) ? self::normalize( $value ) : $value );
				};
				$response->set_data( $walk( $response->get_data() ) );
				return $response;
			},
			999,
			3
		);
		add_action( 'init', array( __CLASS__, 'maybe_flush' ), 110 );
		add_filter(
			'redirect_canonical',
			function ( $url ) {
				return get_query_var( 'xu_route' )
					|| preg_match( '#^/(?:xs-|xsmb/|xsmn/|xsmt/|vietlott/|tra-cuu-so/)#', $_SERVER['REQUEST_URI'] ?? '' )
					? false
					: $url;
			},
			PHP_INT_MAX
		);
		add_filter(
			'template_include',
			function ( $template ) {
				return get_query_var( 'xu_list' ) ? get_stylesheet_directory() . '/templates/xoso-url-directory.php' : $template;
			},
			999
		);
		add_filter( 'query_vars', function ( $v ) {
			return array_merge( $v, array(
				'tag_id', 'xu_route', 'xu_date', 'xu_scope', 'xu_period', 'xu_draw', 'xu_dream', 'xu_number', 'xu_list',
				'xu_archive', 'xu_bucket', 'xu_directory', 'xu_editor'
			) );
		} );
		add_filter(
			'template_include',
			function ( $template ) {
				return get_query_var( 'xu_archive' ) || get_query_var( 'xu_directory' ) || get_query_var( 'xu_editor' )
					? get_stylesheet_directory() . '/templates/xoso-master.php'
					: $template;
			},
			1100
		);

		add_action( 'generate_before_footer', array( 'Xoso_Master', 'footer_links' ), 50 );
		add_action(
			'pre_get_posts',
			function ( $q ) {
				if ( $q->is_main_query() && ( is_category() || is_tag() || is_author() ) ) {
					$q->set( 'posts_per_page', 10 );
				}
				if ( $q->is_main_query() && $q->is_search() && trim( (string) $q->get( 's' ) ) === '' ) {
					$q->set( 'post__in', array( 0 ) );
				}
			},
			99
		);
		add_filter(
			'request',
			function ( $q ) {
				if ( ( $q['xu_route'] ?? '' ) === 'search' ) {
					$q['s'] = sanitize_text_field( generate_xoso_scalar_input( $_POST['q'] ?? $_POST['s'] ?? '' ) );
				}
				return $q;
			},
			99
		);
		foreach (
			array(
				'search_link', 'home_url', 'page_link', 'post_link', 'post_type_link', 'term_link', 'category_link',
				'author_link', 'get_pagenum_link'
			) as $filter
		) {
			add_filter( $filter, array( __CLASS__, 'normalize' ), 999 );
		}
		add_filter(
			'get_search_form',
			function ( $html ) {
				$html = preg_replace( '/name=[\"\']s[\"\']/', 'name="q"', $html );
				$html = preg_replace( '/method=[\"\']get[\"\']/i', 'method="post"', $html );
				return preg_replace( '/action=[\"\'][^\"\']*[\"\']/', 'action="' . esc_url( self::url( 'tim-kiem' ) ) . '"', $html );
			},
			999
		);
		add_filter(
			'term_link',
			function ( $url, $term ) {
				if ( $term->taxonomy === 'post_tag' ) {
					return self::url( 'kien-thuc/chuyen-muc/' . $term->slug );
				}
				if ( $term->taxonomy === 'category' ) {
					return self::url(
						$term->slug === 'so-mo'
							? 'so-mo'
							: ( $term->slug === 'tin-xo-so' ? 'tin-tuc' : 'tin-tuc/chuyen-muc/' . $term->slug )
					);
				}
				return self::normalize( $url );
			},
			1000,
			2
		);
		add_filter(
			'wp_insert_post_data',
			function ( $data, $postarr ) {
				if (
					( $data['post_type'] ?? '' ) === 'post'
						&& (
							in_array(
								$data['post_name'] ?? '',
								array( 'chuyen-muc', 'tra-cuu', 'nhom', 'con-so', 'luu-tru', 'xsmb', 'xsmn', 'xsmt' ),
								true
							)
								|| isset( self::stations()[ preg_replace( '/^xs-/', '', $data['post_name'] ?? '' ) ] )
									&& strpos( $data['post_name'] ?? '', 'xs-' ) === 0
						)
				) {
					$data['post_name'] = 'bai-' . $data['post_name'];
				}
				return $data;
			},
			10,
			2
		);
		add_filter( 'post_link', function ( $url, $post ) { return self::url( self::post_path( $post ) ); }, 1000, 2 );
		add_action(
			'save_post_post',
			function ( $id, $post ) {
				if ( ! get_post_meta( $id, '_xoso_url_bucket', true ) ) {
					update_post_meta( $id, '_xoso_url_bucket', explode( '/', self::post_path( $post ) )[0] );
				}
			},
			100,
			2
		);
		add_filter(
			'wp_nav_menu_objects',
			function ( $items ) {
				foreach ( $items as $i ) {
					$i->url = self::normalize( $i->url );
				}
				return $items;
			},
			999
		);
		add_filter( 'the_content', array( __CLASS__, 'rewrite_html' ), 999 );
		add_filter( 'widget_text', array( __CLASS__, 'rewrite_html' ), 999 );
		add_filter( 'widget_block_content', array( __CLASS__, 'rewrite_html' ), 999 );
		add_action( 'template_redirect', array( __CLASS__, 'dispatch' ), -100 );
		foreach ( array( 'pre_get_document_title', 'rank_math/frontend/title', 'wpseo_title' ) as $hook ) {
			add_filter( $hook, function ( $title ) { return self::route_title() ?: $title; }, 999 );
		}
		foreach (
			array(
				'rank_math/frontend/canonical',
				'wpseo_canonical',
				'get_canonical_url',
				'rank_math/opengraph/facebook/og_url',
				'rank_math/opengraph/twitter/twitter_url'
			) as $filter
		) {
			add_filter( $filter, array( __CLASS__, 'canonical' ), 999 );
		}
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'rewrite_tree' ), 999 );
		add_filter( 'rank_math/frontend/breadcrumb/items', array( __CLASS__, 'rewrite_tree' ), 999 );
		add_filter( 'rank_math/frontend/breadcrumb/items', array( __CLASS__, 'stats_breadcrumbs' ), 1000 );
		add_filter( 'rank_math/sitemap/entry', array( __CLASS__, 'rewrite_tree' ), 999 );
		add_filter(
			'rank_math/sitemap/index',
			function ( $xml ) {
				return $xml . '<sitemap><loc>' . esc_xml( self::base() . '/xoso-canonical.xml' ) . '</loc></sitemap>';
			},
			999
		);
		add_filter(
			'robots_txt',
			function ( $output ) {
				return defined( 'RANK_MATH_VERSION' ) ? $output : rtrim( (string) $output ) . "\nSitemap: " . esc_url_raw( self::base() . '/xoso-canonical.xml' ) . "\n";
			},
			20
		);
		add_filter(
			'wp_robots',
			function ( $robots ) {
				if ( get_query_var( 'xu_date' ) || get_query_var( 'xu_draw' ) ) {
					$robots['noindex'] = true;
					unset( $robots['index'] );
				}
				return $robots;
			},
			999
		);
		add_filter(
			'rank_math/frontend/robots',
			function ( $robots ) {
				if ( (string) get_option( 'blog_public' ) === '0' || get_query_var( 'xu_date' ) || get_query_var( 'xu_draw' ) ) {
					$robots['index'] = 'noindex';
				}
				return $robots;
			},
			999
		);
		add_action(
			'wp_enqueue_scripts',
			function () {
				$scopes = array( 'mien-bac' => 'xsmb', 'mien-nam' => 'xsmn', 'mien-trung' => 'xsmt' );
				foreach ( self::stations() as $slug => $st ) {
					$scopes[ $st['source'] ] = $slug;
				}
				$stats = array();
				foreach ( self::stats() as $slug => $key ) {
					if ( isset( generate_xoso_stats_types()[ $key ] ) ) {
						$stats[ $key ] = self::url( 'thong-ke/' . $slug . '-__SCOPE__' );
					}
				}
				$stats['de-ve'] = self::url( 'tra-cuu-so/__RESULT_SCOPE__-__NUMBER__' );
				foreach ( self::products() as $slug => $key ) {
					$stats[ $key ] = self::url( 'thong-ke/tan-suat-' . $slug );
				}
				wp_localize_script( 'xp-stats', 'xpPublicUrl', array(
					'scopes' => $scopes,
					'stats' => $stats,
					'book' => self::url( 'so-ket-qua/__RESULT_SCOPE__-__RANGE__' ),
					'resultScopes' => array_map(
						static function ( $s ) { return preg_replace( '/^xs-/', '', Xoso_Master::result_scope( $s ) ); },
						$scopes
					),
					'statScopes' => array_map( array( 'Xoso_Master', 'stat_scope' ), $scopes )
				) );
			},
			999
		);
		add_action(
			'wp_head',
			function () {
				if (
					(
						get_query_var( 'xu_date' )
							|| get_query_var( 'xu_draw' )
							|| is_author()
							|| is_search()
							|| (
								is_tag()
									&& class_exists( 'RankMath\\Paper\\Paper' )
									&& in_array( 'noindex', \RankMath\Paper\Paper::get()->get_robots(), true )
							)
					)
						&& class_exists( '\\RankMath\\Paper\\Paper' )
				) {
					echo '<link rel="canonical" href="' . esc_url( self::canonical() ) . '" />';
				}
			},
			99
		);
		add_action(
			'after_setup_theme',
			function () {
				remove_action( 'generate_after_loop', 'generate_do_post_navigation' );
				remove_action( 'template_redirect', 'generate_xoso_redirect_noncanonical_public_url', 0 );
				remove_action( 'template_redirect', 'generate_xoso_redirect_region_page_query', 20 );
				remove_filter( 'rank_math/sitemap/index', 'generate_xoso_rank_math_sitemap_index', 20 );
			},
			100
		);
		add_action(
			'template_redirect',
			function () {
				if ( ! is_admin() && ! wp_doing_ajax() && ! defined( 'REST_REQUEST' ) ) {
					ob_start( array( __CLASS__, 'rewrite_html' ) );
				}
			},
			99
		);
	}

	public static function stats_breadcrumbs( $items = array() ) {
		if ( get_query_var( 'xs40_kind' ) ) {
			return Xoso_Statistics40::breadcrumbs( $items );
		}
		$type = get_query_var( 'xoso_stats' );
		$scope = get_query_var( 'xu_scope' );
		$slug = array_search( $type, self::stats(), true );
		if ( ! $slug || ! $scope ) {
			return $items;
		}
		$label = preg_replace( '/^(?:Thống kê |Tần suất )/u', '', generate_xoso_stats_types()[ $type ]['label'] );
		if ( $slug === 'lo-gan' ) {
			$label = 'Lô gan';
		}
		return array(
			array( 'Trang chủ', self::url() ),
			array( 'Thống kê', self::url( 'thong-ke' ) ),
			array( $label, self::url( 'thong-ke/' . $slug ) ),
			array(
				Xoso_Master::label( Xoso_Master::result_scope( $scope ) ),
				self::url( 'thong-ke/' . $slug . '-' . Xoso_Master::stat_scope( $scope ) )
			)
		);
	}

	public static function rewrite_tree( $value ) {
		if ( is_array( $value ) ) {
			$was_list = $value === array_values( $value );
			foreach ( $value as $k => $v ) {
				if ( is_array( $v ) && in_array( 'SearchAction', (array) ( $v['@type'] ?? array() ), true ) ) {
					unset( $value[ $k ] );
					continue;
				}
				if (
					( get_query_var( 'xu_route' ) || is_front_page() )
						&& ! is_singular( 'post' )
						&& is_array( $v )
						&& array_intersect( (array) ( $v['@type'] ?? array() ), array(
							'Article',
							'BlogPosting',
							'NewsArticle'
						) )
				) {
					unset( $value[ $k ] );
					continue;
				}
				$value[ $k ] = self::rewrite_tree( $v );
				if ( $k === 'potentialAction' && empty( $value[ $k ] ) ) {
					unset( $value[ $k ] );
				}
			}
			$types = (array) ( $value['@type'] ?? array() );
			if ( is_front_page() && in_array( 'WebPage', $types, true ) ) {
				$value['@type'] = 'CollectionPage';
			}
			if (
				get_query_var( 'xu_route' )
					&& array_intersect( $types, array( 'WebPage', 'CollectionPage', 'SearchResultsPage' ) )
			) {
				$value['url'] = self::canonical();
				$value['@id'] = self::canonical() . '#webpage';
				if ( self::route_title() ) {
					$value['name'] = self::route_title();
				}
			}
			if (
				get_query_var( 'xu_route' )
					&& in_array( 'BreadcrumbList', $types, true )
					&& ! empty( $value['itemListElement'] )
			) {
				$crumbs = self::stats_breadcrumbs();
				if ( $crumbs ) {
					$value['itemListElement'] = array();
					foreach ( $crumbs as $i => $crumb ) {
						$value['itemListElement'][] = array(
							'@type' => 'ListItem',
							'position' => $i + 1,
							'name' => $crumb[0],
							'item' => $crumb[1]
						);
					}
				}
				$last = count( $value['itemListElement'] ) - 1;
				if (
					isset( $value['itemListElement'][ $last ]['item'] )
						&& is_array( $value['itemListElement'][ $last ]['item'] )
				) {
					$value['itemListElement'][ $last ]['item']['@id'] = self::canonical();
				} elseif ( isset( $value['itemListElement'][ $last ]['item'] ) ) {
					$value['itemListElement'][ $last ]['item'] = self::canonical();
				}
			}
			return $was_list ? array_values( $value ) : $value;
		}
		return is_string( $value ) && preg_match( '#^(https?://|/)#', $value ) ? self::normalize( $value ) : $value;
	}

	public static function rewrite_html( $html ) {
		if ( ! is_string( $html ) ) {
			return Xoso_Statistics40::rewrite_links( $html );
		}
		$html = preg_replace_callback(
			'~<script\b[^>]*type=[\"\']application/ld\+json[\"\'][^>]*>(.*?)</script>~is',
			function ( $m ) {
				$data = json_decode( $m[1], true );
				if ( ! is_array( $data ) ) {
					return $m[0];
				}
				return str_replace(
					$m[1],
					wp_json_encode( self::rewrite_tree( $data ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ),
					$m[0]
				);
			},
			$html
		);
		$html = preg_replace_callback(
			'~<script\b[^>]*application/json[^>]*>.*?</script>(*SKIP)(*FAIL)|(?P<quote>["\'])(?P<url>(?:https?://[^\s"\'<>]+|/(?!/)[^\s"\'<>]*))(?P=quote)~s',
			function ( $m ) {
				$url = html_entity_decode( $m['url'], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
				if ( strpos( $url, chr( 92 ) ) !== false ) {
					return $m[0];
				}
				$new = self::normalize( $url );
				return $m['quote'] . ( $new === $url ? $m['url'] : esc_url_raw( $new ) ) . $m['quote'];
			},
			$html
		);
		return Xoso_Statistics40::rewrite_links( $html );
	}

	public static function rewrites() {
		$rules = array();
		foreach ( self::registry() as $path => $q ) {
			if ( $path === '' ) {
				continue;
			}
			$q['xu_route'] = $path === 'tim-kiem' ? 'search' : $path;
			$rules[ '^' . preg_quote( $path, '#' ) . '/?$' ] = 'index.php?' . http_build_query( $q, '', '&' );
		}
		$front = (int) get_option( 'page_on_front' );
		$rules['^kqxs-(\d{2}-\d{2}-\d{4})/?$'] = 'index.php?page_id=' . $front
			. '&xu_route=kqxs-date&xu_date=$matches[1]';
		foreach ( self::regions() as $r ) {
			$rules[ '^' . $r . '-(\d{2}-\d{2}-\d{4})/?$' ] = 'index.php?page_id='
				. self::page( generate_xoso_regions()[ $r ]['page_path'] ) . '&xoso_region=' . $r
				. '&xu_route=region-date&xu_date=$matches[1]';
		}
		foreach ( self::stations() as $slug => $st ) {
			$q = self::$routes[ 'xs-' . $slug ];
			$q['xu_route'] = 'station-date';
			$rules[ '^xs-' . preg_quote( $slug, '#' ) . '-(\d{2}-\d{2}-\d{4})/?$' ] = 'index.php?'
				. http_build_query( $q ) . '&xu_date=$matches[1]';
		}
		$rules['^vietlott-(\d{2}-\d{2}-\d{4})/?$'] = 'index.php?page_id=' . self::page( 'vietlott' )
			. '&xu_route=vietlott-date&xu_date=$matches[1]';
		foreach ( self::products() as $slug => $key ) {
			$q = 'index.php?page_id=' . self::page( 'vietlott' ) . '&xoso_vietlott_game=' . $key;
			$rules[ '^vietlott/' . $slug . '-(\d{2}-\d{2}-\d{4})/?$' ] = $q
				. '&xu_route=product-date&xu_date=$matches[1]';
			$rules[ '^vietlott/' . $slug . '/ky-([0-9]+(?:-ngay-[0-9]{2}-[0-9]{2}-[0-9]{4})?)/?$' ] = $q
				. '&xu_route=product-draw&xu_draw=$matches[1]';
		}
		foreach ( generate_xoso_vietlott_route_configs() as $key => $config ) {
			if ( generate_xoso_vietlott_listed( $key ) ) {
				$rules[ '^vietlott/' . preg_quote( $config['slug'], '#' ) . '/ky-([0-9]{3,8})/?$' ] = 'index.php?page_id='
					. self::page( 'vietlott' ) . '&xoso_vietlott_game=' . $key . '&xu_route=product-draw&xu_draw=$matches[1]';
			}
		}
		$rules = Xoso_Master::rules( $front ) + $rules;
		$rules['^du-doan/(xsmb|xsmn|xsmt)-([0-9]{2})-([0-9]{2})-([0-9]{4})/?$'] = 'index.php?post_type=post&name=$matches[1]-$matches[4]-$matches[3]-$matches[2]&xu_route=forecast-article';
		$rules['^tin-tuc/chuyen-muc/([a-z0-9-]+)/?$'] = 'index.php?category_name=$matches[1]&xu_route=category';
		$rules['^kien-thuc/chuyen-muc/([a-z0-9-]+)/?$'] = 'index.php?tag=$matches[1]&xu_route=tag';
		$rules['^(tin-tuc|kien-thuc|so-mo|du-doan)/([a-z0-9-]+)/?$'] = 'index.php?post_type=post&name=$matches[2]&xu_route=editorial';
		$rules['^tac-gia/([a-z0-9-]+)/?$'] = 'index.php?author_name=$matches[1]&xu_route=author';
		$rules['^tim-kiem/?$'] = 'index.php?xu_route=search';
		$rules['^dai-xs/?$'] = 'index.php?page_id=' . $front . '&xu_route=stations&xu_list=all';
		foreach ( self::regions() as $r ) {
			$rules[ '^dai-xs/' . $r . '/?$' ] = 'index.php?page_id=' . $front . '&xu_route=stations&xu_list=' . $r;
		}
		add_filter( 'rewrite_rules_array', function ( $old ) use ( $rules ) { return $rules + $old; }, 999 );
	}

	public static function maybe_flush() {
		$signature = hash(
			'sha256',
			self::VERSION
				. serialize( array(
					self::regions(),
					self::stations(),
					self::products(),
					generate_xoso_vietlott_route_configs(),
					self::stats(),
					self::ranges()
				) )
		);
		if ( get_option( 'xoso_url_schema_signature' ) === $signature ) {
			return;
		}
		$lock = 'xoso_url_rewrite_lock';
		$time = (int) get_option( $lock, 0 );
		if ( $time && $time < time() - 300 ) {
			delete_option( $lock );
		}
		if ( ! add_option( $lock, time(), '', false ) ) {
			return;
		}
		try {
			flush_rewrite_rules( false );
			update_option( 'xoso_url_schema_signature', $signature, false );
			delete_transient( 'generate_xoso_live_home_fragment' );
		} finally {
			delete_option( $lock );
		}
	}

	public static function route_title() {
		$master = Xoso_Master::title();
		if ( $master ) {
			return $master;
		}
		$draw = (string) get_query_var( 'xu_draw' );
		$game = (string) get_query_var( 'xoso_vietlott_game' );
		if ( '' !== $draw && isset( generate_xoso_vietlott_route_configs()[ $game ] ) ) {
			return 'Kết quả ' . generate_xoso_vietlott_route_configs()[ $game ]['label'] . ' kỳ ' . strtok( $draw, '-' );
		}
		$date = self::selected_date();
		$scope = get_query_var( 'xu_scope' );
		if ( ! $scope && get_query_var( 'xoso_result_book' ) ) {
			$scope = get_query_var( 'xoso_result_book' );
		}
		$station = get_query_var( 'xoso_province' );
		$game = get_query_var( 'xoso_vietlott_game' );
		$region = get_query_var( 'xoso_region' );
		$labels = array( 'xsmb' => 'miền Bắc', 'xsmn' => 'miền Nam', 'xsmt' => 'miền Trung' );
		if ( $date ) {
			$name = '3 miền';
			if ( $station ) {
				foreach ( self::stations() as $st ) {
					if ( $st['source'] === $station ) {
						$name = $st['label'];
						break;
					}
				}
			} elseif ( $game ) {
				$name = generate_xoso_vietlott_route_configs()[ $game ]['label'] ?? 'Vietlott';
			} elseif ( $region ) {
				$name = $labels[ $region ] ?? '3 miền';
			} elseif ( get_queried_object_id() === self::page( 'vietlott' ) ) {
				$name = 'Vietlott';
			}
			return 'Kết quả xổ số ' . $name . ' ngày ' . generate_xoso_live_date( $date );
		}
		if ( get_query_var( 'xu_list' ) ) {
			return 'Danh sách đài xổ số'
				. ( isset( $labels[ get_query_var( 'xu_list' ) ] ) ? ' ' . $labels[ get_query_var( 'xu_list' ) ] : '' );
		}
		if ( $scope ) {
			$name = self::stations()[ $scope ]['label'] ?? ( $labels[ $scope ] ?? '' );
			$type = get_query_var( 'xoso_stats' );
			if ( $type && $name ) {
				$title = generate_xoso_stats_types()[ $type ]['label'] ?? 'Thống kê';
				if ( $type === 'de-ve' ) {
					$title = 'Tra cứu hai số cuối ' . get_query_var( 'xu_number' );
				}
				return $title . ' ' . $name;
			}
			if ( get_query_var( 'xoso_result_book' ) && $name ) {
				return 'Sổ kết quả ' . $name . ' ' . ( get_query_var( 'xu_period' ) ?: 30 ) . ' kỳ';
			}
		}
		return '';
	}

	public static function canonical( $old = '' ) {
		if ( is_404() ) {
			return $old;
		}
		$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
		if ( get_query_var( 'xu_route' ) ) {
			$q = array();
			return self::url( $path, $q );
		}
		return self::normalize( $old );
	}

	public static function fail( $status, $message ) {
		status_header( $status );
		nocache_headers();
		if ( $status === 404 ) {
			global $wp_query;
			$wp_query->set_404();
			return;
		}
		wp_die( esc_html( $message ), 'Dữ liệu đang cập nhật', array( 'response' => $status ) );
	}

	public static function dispatch() {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		$raw = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
		if ( preg_match( '#/(?:feed|feed/(?:rss2|rss|rdf|atom))/?$#i', $raw ) ) {
			return;
		}
		if ( Xoso_Master::invalid_date_path( $raw ) ) {
			self::fail( 404, 'Ngày không hợp lệ' );
			return;
		}
		if ( $raw === '/xoso-routes.xml' ) {
			wp_safe_redirect( self::base() . '/xoso-canonical.xml', 301 );
			exit;
		}
		if ( $raw === '/xoso-canonical.xml' ) {
			self::sitemap();
			exit;
		}
		if ( strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) === 'POST' && isset( $_POST['xoso_day'] ) ) {
			$date = self::valid_date( generate_xoso_scalar_input( $_POST['xoso_day'] ) );
			$place = generate_xoso_scalar_input( $_POST['xoso_place'] ?? '' );
			$target = $date ? self::date_url( $place, $date ) : '';
			if ( ! $target ) {
				self::fail( 404, 'Ngày hoặc đài không hợp lệ' );
				return;
			}
			wp_safe_redirect( $target, 303 );
			exit;
		}
		if ( isset( $_GET['xoso_day'] ) ) {
			$old_date = self::valid_date( generate_xoso_scalar_input( $_GET['xoso_day'] ) );
			$old_scope = generate_xoso_scalar_input( $_GET['xoso_place'] ?? '' );
			$valid_scope = $old_scope === ''
				|| in_array( $old_scope, self::regions(), true )
				|| self::station_slug( $old_scope );
			if ( ! $old_date || ! $valid_scope ) {
				self::fail( 404, 'Ngày hoặc đài không hợp lệ' );
				return;
			}
		}
		if ( preg_match(
			'#^/ket-qua-xo-so-kqxs-mb-(ha-noi|hai-phong|nam-dinh|quang-ninh|thai-binh|bac-ninh)-ngay-(\d{8})/?$#i',
			$raw,
			$legacy
		) ) {
			$date = substr( $legacy[2], 0, 4 ) . '-' . substr( $legacy[2], 4, 2 ) . '-' . substr( $legacy[2], 6, 2 );
			$archive = generate_xoso_get_region_archive( 'xsmb' );
			if ( is_wp_error( $archive ) ) {
				self::fail( 503, 'Chưa xác minh được kỳ quay' );
				return;
			}
			$matching = false;
			foreach ( $archive['data']['items'] ?? array() as $item ) {
				if ( ( $item['d'] ?? '' ) === $date && ( $item['draw_i'] ?? '' ) === strtolower( $legacy[1] ) ) {
					$matching = true;
					break;
				}
			}
			if ( ! $matching ) {
				self::fail( 404, 'Đài không khớp ngày quay' );
				return;
			}
		}
		if ( preg_match( '#/page/([0-9]+)/?$#', $raw, $old_page ) && (int) $old_page[1] !== 1 ) {
			status_header( 410 );
			wp_die(
				'Phân trang số cũ đã được thay bằng kho năm/tháng.',
				'URL phân trang cũ',
				array( 'response' => 410 )
			);
		}
		$technical = preg_match(
			'#^/(?:wp-admin|wp-json|wp-content|wp-includes|xoso-embed)(?:/|$)|\.(?:php|xml|txt|json|css|js|png|jpe?g|webp|svg|woff2?)$#i',
			$raw
		);
		if (
			! $technical
				&& ! empty( $_GET )
				&& ! array_intersect(
					array(
						'rest_route', 'preview', 'customize_changeset_uuid', 'feed', 'p', 'page_id', 'cat', 'author',
						'tag', 'xoso_day'
					),
					array_keys( $_GET )
				)
		) {
			$target = Xoso_Master::query_target( self::normalize_path( strtolower( trim( $raw, '/' ) ) ), $_GET );
			if ( ! $target ) {
				status_header( 410 );
				nocache_headers();
				wp_die(
					'Địa chỉ bộ lọc hoặc phân trang cũ đã ngừng sử dụng. Vui lòng tra đúng ngày trong <a href="'
						. esc_url( self::url( 'so-ket-qua' ) )
						. '">kho năm/tháng</a>; tìm kiếm và bộ lọc vẫn dùng được qua biểu mẫu.',
					'URL cũ đã ngừng sử dụng',
					array( 'response' => 410 )
				);
			}
		}
		$canonical = self::normalize(
			self::base() . $raw
				. (
					isset( $_SERVER['QUERY_STRING'] ) && $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : ''
				)
		);
		if (
			in_array( strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ), array( 'GET', 'HEAD' ), true )
				&& $canonical !== self::base() . $raw
					. (
						isset( $_SERVER['QUERY_STRING'] ) && $_SERVER['QUERY_STRING']
							? '?' . $_SERVER['QUERY_STRING']
							: ''
					)
		) {
			if ( strpos( $canonical, self::base() . '/' ) === 0 ) {
				wp_safe_redirect( $canonical, 301, 'Xoso unified URL' );
				exit;
			}
		}
		if ( ! Xoso_Master::validate() ) {
			return;
		}
		if ( ! get_query_var( 'xu_route' ) ) {
			if ( $raw === '/' && strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) === 'HEAD' ) {
				if ( class_exists( '\\RankMath\\Paper\\Paper' ) ) {
					header(
						'X-Robots-Tag: '
							. implode( ', ', array_filter( \RankMath\Paper\Paper::get()->get_robots(), 'is_string' ) )
					);
				}
				header( 'Link: <' . self::url() . '>; rel="canonical"' );
				status_header( 200 );
				exit;
			}
			return;
		}
		if ( is_singular( 'post' ) ) {
			$actual = get_permalink( get_queried_object_id() );
			if ( $actual !== self::base() . $raw ) {
				wp_safe_redirect( $actual, 301 );
				exit;
			}
		}
		if (
			isset( $_GET['trang'] )
				&& ( ! is_scalar( $_GET['trang'] ) || ! preg_match( '/^[1-9][0-9]*$/D', (string) $_GET['trang'] ) )
		) {
			self::fail( 404, 'Số trang không hợp lệ' );
			return;
		}
		if ( (int) get_query_var( 'paged' ) > 1 ) {
			$r = get_query_var( 'xoso_region' );
			$p = get_query_var( 'xoso_province' );
			$day = get_query_var( 'xoso_weekday_archive' );
			$game = get_query_var( 'xoso_vietlott_game' );
			if ( $p ) {
				$archive = generate_xoso_get_province_archive( $p );
				$per = 3;
			} elseif ( $day ) {
				$archive = generate_xoso_get_weekday_archive( $day );
				$per = 1;
			} elseif ( $r ) {
				$archive = generate_xoso_get_region_archive( $r );
				$per = $r === 'xsmb' ? 1 : 3;
			} elseif ( $game || get_queried_object_id() === self::page( 'vietlott' ) ) {
				$archive = generate_xoso_get_region_archive( 'vietlott' );
				$per = 7;
			} else {
				$archive = null;
				$per = 1;
			}
			if ( is_wp_error( $archive ) ) {
				self::fail( 503, 'Chưa tải được kho kết quả' );
				return;
			}
			if ( is_array( $archive ) ) {
				$items = $archive['data']['items'] ?? array();
				$weekday = get_query_var( 'xoso_weekday' );
				if ( $weekday ) {
					$n = generate_xoso_region_weekday_number( $weekday );
					$items = array_values( array_filter(
						$items,
						function ( $i ) use ( $n ) { return (int) date( 'N', strtotime( $i['d'] ) ) === $n; }
					) );
				}
				if ( $game ) {
					$items = array_values( array_filter(
						$items,
						function ( $i ) use ( $game ) { return ! empty( $i[ $game ] ); }
					) );
				}
				if ( (int) get_query_var( 'paged' ) > max( 1, (int) ceil( count( $items ) / $per ) ) ) {
					self::fail( 404, 'Trang không tồn tại' );
					return;
				}
			} elseif ( ! is_category() && ! is_tag() && ! is_author() && ! is_search() ) {
				self::fail( 404, 'Trang không tồn tại' );
				return;
			}
		}

		foreach ( array( 'tu', 'den', 'ngay' ) as $key ) {
			if ( isset( $_GET[ $key ] ) && ! self::valid_date( generate_xoso_scalar_input( $_GET[ $key ] ) ) ) {
				self::fail( 404, 'Ngày lọc không hợp lệ' );
				return;
			}
		}
		if ( isset( $_GET['tu'], $_GET['den'] ) && $_GET['tu'] > $_GET['den'] ) {
			self::fail( 404, 'Khoảng ngày không hợp lệ' );
			return;
		}
		if (
			strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) === 'POST'
				&& ! get_query_var( 'xs40_kind' )
				&& ( get_query_var( 'xoso_result_book' ) || get_query_var( 'xoso_stats' ) )
		) {
			$posted_scope = sanitize_key( generate_xoso_scalar_input( $_POST['tinh'] ?? '' ) );
			$public_scope = array( 'mien-bac' => 'xsmb', 'mien-nam' => 'xsmn', 'mien-trung' => 'xsmt' )[ $posted_scope ]
				?? self::station_slug( $posted_scope );
			if ( ! $public_scope && $posted_scope ) {
				self::fail( 404, 'Phạm vi lọc không hợp lệ' );
				return;
			}
			if ( ! $public_scope ) {
				$public_scope = (string) get_query_var( 'xu_scope' ) ?: 'xsmb';
			}
			if ( get_query_var( 'xoso_result_book' ) ) {
				$count = absint( generate_xoso_scalar_input( $_POST['ky'] ?? 30 ) );
				if ( ! in_array( $count, self::ranges(), true ) ) {
					self::fail( 404, 'Số kỳ không hợp lệ' );
					return;
				}
				$target = self::url( 'so-ket-qua/' . Xoso_Master::result_scope( $public_scope ) . '/' . $count . '-ky' );
			} else {
				$type = sanitize_key( generate_xoso_scalar_input( $_POST['loai'] ?? get_query_var( 'xoso_stats' ) ) );
				$slug = array_search( $type, self::stats(), true );
				$product = self::product_slug( $type );
				$number = generate_xoso_scalar_input( $_POST['so'] ?? get_query_var( 'xu_number' ) ?: '00' );
				if ( $type === 'de-ve' && preg_match( '/^[0-9]{2}$/D', $number ) ) {
					$path = 'tra-cuu-so/' . Xoso_Master::result_scope( $public_scope ) . '-' . $number;
				} elseif ( $product ) {
					$path = 'thong-ke-tan-suat/' . $product;
				} elseif ( $slug ) {
					$path = 'thong-ke-' . $slug . '/' . Xoso_Master::stat_scope( $public_scope );
				} else {
					self::fail( 404, 'Loại thống kê không hợp lệ' );
					return;
				}
				$target = self::url( $path );
			}
			if ( $target !== self::base() . $raw ) {
				wp_safe_redirect( $target, 307, 'Xoso POST scope' );
				exit;
			}
		}
		$scope = (string) get_query_var( 'xu_scope' );
		$st = self::stations()[ $scope ] ?? null;
		if ( get_query_var( 'xu_period' ) && ! isset( $_POST['ky'] ) ) {
			$_POST['ky'] = get_query_var( 'xu_period' );
		}
		if (
			get_query_var( 'xu_number' ) !== ''
				&& get_query_var( 'xu_number' ) !== false
				&& get_query_var( 'xu_number' ) !== null
				&& ! isset( $_POST['so'] )
		) {
			$_POST['so'] = get_query_var( 'xu_number' );
		}
		if ( $scope && ! isset( $_POST['tinh'] ) ) {
			$_POST['tinh'] = $st
				? $st['source']
				: ( array( 'xsmb' => 'mien-bac', 'xsmn' => 'mien-nam', 'xsmt' => 'mien-trung' )[ $scope ] ?? $scope );
		}
		foreach (
			array( 'so-ky' => 'ky', 'so' => 'so', 'tu' => 'tu', 'den' => 'den', 'nam' => 'nam' ) as $key => $target
		) {
			if ( isset( $_GET[ $key ] ) && is_scalar( $_GET[ $key ] ) ) {
				$_POST[ $target ] = sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
			}
		}
		if ( get_query_var( 'xu_route' ) === 'search' ) {
			return;
		}
		if ( get_query_var( 'xu_date' ) ) {
			$date = self::selected_date();
			if ( ! $date ) {
				self::fail( 404, 'Ngày không hợp lệ' );
				return;
			}
			$region = get_query_var( 'xoso_region' );
			$province = get_query_var( 'xoso_province' );
			$game = get_query_var( 'xoso_vietlott_game' );
			if ( $province ) {
				$result = generate_xoso_get_province_archive( $province );
			} elseif ( $game ) {
				$result = generate_xoso_get_region_archive( 'vietlott' );
				if ( ! is_wp_error( $result ) ) {
					$flattened = array();
					foreach ( $result['data']['items'] as $day ) {
						if ( ! empty( $day[ $game ] ) ) {
							$flattened[] = $day[ $game ];
						}
					}
					$result['data']['items'] = $flattened;
				}
			} elseif ( $region ) {
				$result = generate_xoso_get_region_archive( $region );
			} elseif ( get_queried_object_id() === self::page( 'vietlott' ) ) {
				$result = generate_xoso_get_region_archive( 'vietlott' );
			} else {
				$merged = array();
				$errors = 0;
				foreach ( self::regions() as $r ) {
					$part = generate_xoso_get_region_archive( $r );
					if ( is_wp_error( $part ) ) {
						$errors++;
						continue;
					}
					foreach ( $part['data']['items'] ?? array() as $item ) {
						$merged[] = $item;
					}
				}
				$result = $merged
					? array( 'data' => array( 'items' => $merged ) )
					: new WP_Error( 'source_unavailable' );
				if ( $errors && is_array( $result ) ) {
					$result['partial_failure'] = true;
				}
			}
			if ( is_wp_error( $result ) ) {
				self::fail( 503, 'Nguồn dữ liệu tạm gián đoạn. Vui lòng thử lại.' );
				return;
			}
			$found = false;
			foreach ( $result['data']['items'] ?? array() as $item ) {
				if ( ( $item['d'] ?? '' ) === $date ) {
					$found = true;
					break;
				}
			}
			if ( ! $found ) {
				$waiting = false;
				if ( $date === generate_xoso_live_clock()->format( 'Y-m-d' ) && ! $game ) {
					$waiting = true;
					if ( $province ) {
						$r = $region
							?: ( ( generate_xoso_provinces()['xsmn'][ $province ] ?? false ) ? 'xsmn' : 'xsmt' );
						$schedule = generate_xoso_today_province_schedule(
							generate_xoso_live_clock()->setTime( 12, 0 )
						);
						$waiting = in_array( $province, $schedule[ $r ] ?? array(), true );
					}
				}
				if ( ! $waiting ) {
					self::fail( ! empty( $result['partial_failure'] ) ? 503 : 404, 'Không có kỳ quay cho ngày này' );
					return;
				}
			}
			if ( ! $game && ! $region && ! $province && get_queried_object_id() === self::page( 'vietlott' ) ) {
				foreach ( $result['data']['items'] as $day ) {
					if ( ( $day['d'] ?? '' ) !== $date ) {
						continue;
					}
					$games = array();
					foreach ( self::products() as $slug => $key ) {
						if ( ! empty( $day[ $key ] ) ) {
							$games[ $key ] = $day[ $key ];
						}
					}
					if ( count( $games ) === 1 ) {
						$key = array_key_first( $games );
						$draws = array();
						foreach ( $result['data']['items'] as $row ) {
							if ( ! empty( $row[ $key ] ) ) {
								$draws[] = $row[ $key ];
							}
						}
						$target = ! empty( $games[ $key ]['ky'] )
							? self::draw_url( $key, $games[ $key ], $draws )
							: self::date_url( $key, $date );
						wp_safe_redirect( $target, 301 );
						exit;
					}
				}
			}
			if ( $game ) {
				$same = array_values( array_filter(
					$result['data']['items'],
					function ( $i ) use ( $date ) { return ( $i['d'] ?? '' ) === $date; }
				) );
				if ( count( $same ) === 1 && ! empty( $same[0]['ky'] ) ) {
					wp_safe_redirect( self::draw_url( $game, $same[0], $result['data']['items'] ), 301 );
					exit;
				}
			}
		}
		$listed = generate_xoso_vietlott_listed( get_query_var( 'xoso_vietlott_game' ) );
		if ( $listed && get_query_var( 'xu_draw' ) ) {
			if ( ! generate_xoso_vietlott_draw( get_query_var( 'xoso_vietlott_game' ), (string) get_query_var( 'xu_draw' ) ) ) {
				self::fail( 404, 'Mã kỳ không tồn tại' );
				return;
			}
		} elseif ( get_query_var( 'xu_draw' ) ) {
			$game = get_query_var( 'xoso_vietlott_game' );
			$result = generate_xoso_get_province_archive( $game );
			if ( is_wp_error( $result ) ) {
				self::fail( 503, 'Nguồn dữ liệu tạm gián đoạn.' );
				return;
			}
			$has_ids = false;
			foreach ( $result['data']['items'] as $item ) {
				if ( ! empty( $item['ky'] ) ) {
					$has_ids = true;
					break;
				}
			}
			if ( ! $has_ids ) {
				self::fail( 503, 'Nguồn hiện chưa cung cấp mã kỳ để xác minh.' );
				return;
			}
			$raw_draw = (string) get_query_var( 'xu_draw' );
			if ( ! preg_match( '/^([0-9]+)(?:-ngay-(\d{2})-(\d{2})-(\d{4}))?$/D', $raw_draw, $parts ) ) {
				self::fail( 404, 'Mã kỳ không hợp lệ' );
				return;
			}
			$draw_id = $parts[1];
			$draw_date = isset( $parts[4] ) ? self::valid_date( $parts[4] . '-' . $parts[3] . '-' . $parts[2] ) : '';
			if ( isset( $parts[4] ) && ! $draw_date ) {
				self::fail( 404, 'Ngày kỳ quay không hợp lệ' );
				return;
			}
			$matching = array_values( array_filter(
				$result['data']['items'],
				function ( $item ) use ( $draw_id, $draw_date ) {
					return (string) ( $item['ky'] ?? '' ) === $draw_id && ( ! $draw_date || $item['d'] === $draw_date );
				}
			) );
			if ( count( $matching ) !== 1 ) {
				self::fail( 404, 'Mã kỳ không tồn tại hoặc chưa đủ định danh' );
				return;
			}
			$target = self::draw_url( $game, $matching[0], $result['data']['items'] );
			if ( $target !== self::base() . $raw ) {
				wp_safe_redirect( $target, 301 );
				exit;
			}
			set_query_var( 'xu_draw_id', $draw_id );
			set_query_var( 'xu_draw_date', $draw_date );
		}
		if ( get_query_var( 'xoso_stats' ) && ! get_query_var( 'xs40_kind' ) ) {
			$data = generate_xoso_stats_archive( get_query_var( 'xoso_stats' ), generate_xoso_scalar_input(
				$_POST['tinh'] ?? 'mien-bac'
			) );
			if ( is_wp_error( $data ) ) {
				self::fail( 503, 'Nguồn thống kê tạm gián đoạn. Vui lòng thử lại.' );
				return;
			}
		} elseif ( get_query_var( 'xoso_result_book' ) ) {
			$book_scope = generate_xoso_scalar_input(
				$_POST['tinh']
					?? array_key_first( generate_xoso_result_book_options( get_query_var( 'xoso_result_book' ) ) )
			);
			$data = generate_xoso_get_province_archive( $book_scope );
			if ( is_wp_error( $data ) ) {
				self::fail( 503, 'Kho kết quả tạm gián đoạn. Vui lòng thử lại.' );
				return;
			}
		}
		if ( strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) === 'HEAD' && ! is_404() ) {
			status_header( 200 );
			header( 'Link: <' . self::canonical() . '>; rel="canonical"' );
			if ( class_exists( '\\RankMath\\Paper\\Paper' ) ) {
				$robots = \RankMath\Paper\Paper::get()->get_robots();
				header( 'X-Robots-Tag: ' . implode( ', ', array_filter( $robots, 'is_string' ) ) );
			} else {
				header(
					'X-Robots-Tag: '
						. (
							get_query_var( 'xu_date' ) || get_query_var( 'xu_draw' )
								? 'noindex, follow'
								: 'index, follow'
						)
				);
			}
			exit;
		}
	}

	public static function sitemap() {
		status_header( 200 );
		header( 'Content-Type: application/xml; charset=UTF-8' );
		header( 'Cache-Control: public, max-age=300, s-maxage=3600', true );
		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		foreach ( Xoso_Master::inventory( false ) as $entry ) {
			if ( ! empty( $entry['noindex'] ) ) {
				continue;
			}
			echo '<url><loc>' . esc_xml( $entry['url'] ) . '</loc></url>';
		}
		echo '</urlset>';
	}
}
Xoso_URLs::setup();
