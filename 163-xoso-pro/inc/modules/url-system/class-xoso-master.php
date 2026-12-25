<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Xoso_Master {
	public static function legacy_page( $path, $query = array() ) {
		$page = null;
		$path = trim( $path, '/' );
		foreach ( array( 'trang', 'page', 'paged' ) as $key ) {
			if ( isset( $query[ $key ] ) ) {
				if ( ! is_scalar( $query[ $key ] ) || ! preg_match( '/^[1-9][0-9]*$/D', (string) $query[ $key ] ) ) {
					return array( 'status' => 404, 'target' => '' );
				}
				if ( $page !== null && $page !== (int) $query[ $key ] ) {
					return array( 'status' => 404, 'target' => '' );
				}
				$page = (int) $query[ $key ];
			}
		}
		if ( preg_match( '#^(?:(.+)/)?page/([0-9]+)$#D', $path, $m ) ) {
			$path = trim( $m[1] ?? '', '/' );
			$page = (int) $m[2];
		}
		if ( $page === null ) {
			return null;
		}
		if ( array_diff( array_keys( $query ), array( 'trang', 'page', 'paged' ) ) ) {
			return array( 'status' => 410, 'target' => '' );
		}
		if ( $page < 1 ) {
			return array( 'status' => 404, 'target' => '' );
		}
		$path = Xoso_URLs::normalize_path( $path );
		if ( $page === 1 ) {
			return $path === '' || isset( Xoso_URLs::registry()[ $path ] )
				? array( 'status' => 301, 'target' => Xoso_URLs::url( $path ) )
				: array( 'status' => 410, 'target' => '' );
		}
		$scope = '';
		$per = 3;
		$items = null;
		if ( in_array( $path, array( 'xsmb', 'xsmn', 'xsmt', 'vietlott' ), true ) ) {
			$scope = $path;
			$data = generate_xoso_get_region_archive( $scope );
			if ( is_wp_error( $data ) ) {
				return array( 'status' => 503, 'target' => '' );
			}
			$items = $data['raw_items'] ?? $data['data']['items'];
			$per = $scope === 'xsmb' ? 1 : ( $scope === 'vietlott' ? 7 : 3 );
		} elseif ( preg_match( '#^xs-(.+)$#D', $path, $m ) && isset( Xoso_URLs::stations()[ $m[1] ] ) ) {
			$scope = $path;
			$data = generate_xoso_get_province_archive( Xoso_URLs::stations()[ $m[1] ]['source'] );
			if ( is_wp_error( $data ) ) {
				return array( 'status' => 503, 'target' => '' );
			}
			$items = $data['raw_items'] ?? $data['data']['items'];
		} elseif ( preg_match( '#^vietlott/(.+)$#D', $path, $m ) && isset( Xoso_URLs::products()[ $m[1] ] ) ) {
			$scope = $m[1];
			$game = Xoso_URLs::products()[ $scope ];
			$data = generate_xoso_get_region_archive( 'vietlott' );
			if ( is_wp_error( $data ) ) {
				return array( 'status' => 503, 'target' => '' );
			}
			$items = array_values( array_filter(
				$data['data']['items'],
				static function ( $i ) use ( $game ) { return ! empty( $i[ $game ] ); }
			) );
			$per = 7;
		} elseif ( preg_match( '#^(xsmb|xsmn|xsmt|kqxs)-(thu[2-7]|chu-nhat)$#D', $path, $m ) ) {
			$scope = $m[1];
			$weekday = str_replace( 'thu', 'thu-', $m[2] );
			if ( $scope === 'kqxs' ) {
				$data = generate_xoso_get_weekday_archive( $weekday );
				if ( is_wp_error( $data ) ) {
					return array( 'status' => 503, 'target' => '' );
				}
				$items = $data['raw_items'] ?? $data['data']['items'];
				$per = 1;
			} else {
				$data = generate_xoso_get_region_archive( $scope );
				if ( is_wp_error( $data ) ) {
					return array( 'status' => 503, 'target' => '' );
				}
				$items = $data['raw_items'] ?? $data['data']['items'];
				$number = generate_xoso_region_weekday_number( $weekday );
				$items = array_values( array_filter(
					$items,
					static function ( $i ) use ( $number ) {
						return (int) date( 'N', strtotime( $i['d'] ) ) === $number;
					}
				) );
				$per = $scope === 'xsmb' ? 1 : 3;
			}
		}
		if ( $items === null ) {
			return array( 'status' => 410, 'target' => '' );
		}
		if ( $page > ceil( count( $items ) / $per ) ) {
			return array( 'status' => 404, 'target' => '' );
		}
		$slice = array_slice( $items, ( $page - 1 ) * $per, $per );
		if ( ! $slice ) {
			return array( 'status' => 404, 'target' => '' );
		}
		if ( count( $slice ) !== 1 ) {
			return array( 'status' => 410, 'target' => '' );
		}
		$item = $slice[0];
		$numbers = self::numbers( $item );
		foreach ( $item['regions'] ?? array() as $part ) {
			if ( is_array( $part ) ) {
				$numbers = array_merge( $numbers, self::numbers( $part ) );
			}
		}
		if ( ! $numbers ) {
			return array( 'status' => 404, 'target' => '' );
		}
		return array( 'status' => 301, 'target' => self::dated( $scope, $item['d'] ) );
	}

	public static function native_archive( $raw ) {
		$path = trim( $raw, '/' );
		if ( preg_match( '#^search(?:/.*)?$#D', $path ) ) {
			return array( 'status' => 410, 'target' => '' );
		}
		if ( ! preg_match( '#^([0-9]{4})(?:/([0-9]{1,2})(?:/([0-9]{1,2}))?)?$#D', $path, $m ) ) {
			return null;
		}
		$year = $m[1];
		$month = isset( $m[2] ) ? $year . '-' . str_pad( $m[2], 2, '0', STR_PAD_LEFT ) : '';
		if ( $month && ! Xoso_URLs::valid_date( $month . '-01' ) ) {
			return array( 'status' => 404, 'target' => '' );
		}
		if ( isset( $m[3] ) && ! Xoso_URLs::valid_date( $month . '-' . str_pad( $m[3], 2, '0', STR_PAD_LEFT ) ) ) {
			return array( 'status' => 404, 'target' => '' );
		}
		$posts = array_filter( self::editor_posts( $month ), static function ( $post ) use ( $year, $month, $m ) {
			if ( strpos( $post->post_date, $year . '-' ) !== 0 ) {
				return false;
			}
			return ! isset( $m[3] ) || strpos( $post->post_date, $month . '-' . str_pad( $m[3], 2, '0', STR_PAD_LEFT ) ) === 0;
		} );
		if ( ! $posts ) {
			return array( 'status' => 404, 'target' => '' );
		}
		if ( ! $month || isset( $m[3] ) ) {
			return array( 'status' => 410, 'target' => '' );
		}
		$buckets = array();
		foreach ( $posts as $post ) {
			$buckets[ strpos( Xoso_URLs::post_path( $post ), 'kien-thuc/' ) === 0 ? 'kien-thuc' : 'tin-tuc' ] = true;
		}
		if ( count( $buckets ) !== 1 ) {
			return array( 'status' => 410, 'target' => '' );
		}
		return array(
			'status' => 301,
			'target' => Xoso_URLs::url( array_key_first( $buckets ) . '/luu-tru/' . $month )
		);
	}

	public static function invalid_date_path( $raw ) {
		$path = trim( $raw, '/' );
		if ( preg_match(
			'#^(?:(?:kqxs|xsmb|xsmn|xsmt|xs-[a-z-]+|vietlott|vietlott/[a-z0-9-]+|du-doan/(?:xsmb|xsmn|xsmt|xs-[a-z-]+))(?:/ngay-|-)|vietlott/[a-z0-9-]+/ky-[0-9]+-ngay-)([0-9]{2})-([0-9]{2})-([0-9]{4})$#D',
			$path,
			$m
		) ) {
			return ! Xoso_URLs::valid_date( $m[3] . '-' . $m[2] . '-' . $m[1] );
		}
		if ( preg_match( '#^ket-qua-xo-so-kqxs-[a-z0-9-]+-ngay-([0-9]{4})([0-9]{2})([0-9]{2})$#D', $path, $m ) ) {
			return ! Xoso_URLs::valid_date( $m[1] . '-' . $m[2] . '-' . $m[3] );
		}
		return false;
	}

	public static function early_legacy() {
		if (
			is_admin() || ! in_array( strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ), array( 'GET', 'HEAD' ), true )
		) {
			return;
		}
		$raw = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
		if ( preg_match(
			'#^/(?:wp-admin|wp-json|wp-content|wp-includes|xoso-embed)(?:/|$)|\.(?:php|xml|txt|json|css|js|png|jpe?g|webp|svg|ico|woff2?)$#i',
			$raw
		) ) {
			return;
		}
		if ( array_intersect(
			array( 'rest_route', 'preview', 'customize_changeset_uuid', 'feed' ),
			array_keys( $_GET )
		) ) {
			return;
		}
		if ( preg_match( '#/(?:feed|feed/(?:rss2|rss|rdf|atom))/?$#i', $raw ) ) {
			return;
		}
		if ( preg_match( '#^/so-ket-qua/[^/]+-[0-9]+-ngay/?$#D', $raw ) ) {
			status_header( 404 );
			nocache_headers();
			wp_die(
				'Mốc ngày lịch chưa được hỗ trợ; không tương đương với số kỳ quay.',
				'Mốc không được hỗ trợ',
				array( 'response' => 404 )
			);
		}
		$old_page = self::legacy_page( $raw, $_GET );
		if ( $old_page ) {
			if ( $old_page['status'] === 301 ) {
				wp_safe_redirect( $old_page['target'], 301, 'Xoso legacy page content' );
				exit;
			}
			status_header( $old_page['status'] );
			nocache_headers();
			wp_die(
				'Trang cũ không có một kỳ tương đương hoặc dữ liệu chưa xác minh. Dùng <a href="'
					. esc_url( Xoso_URLs::url( 'so-ket-qua' ) ) . '">kho năm/tháng</a>.',
				'Phân trang cũ',
				array( 'response' => $old_page['status'] )
			);
		}
		$native = self::native_archive( $raw );
		if ( $native ) {
			if ( $native['status'] === 301 ) {
				wp_safe_redirect( $native['target'], 301, 'Xoso master month' );
				exit;
			}
			status_header( $native['status'] );
			nocache_headers();
			wp_die(
				'Địa chỉ tìm kiếm hoặc kho thời gian cũ đã ngừng sử dụng. Dùng <a href="'
					. esc_url( Xoso_URLs::url( 'tim-kiem' ) )
					. '">biểu mẫu tìm kiếm</a> hoặc các kho tháng trong website.',
				'URL cũ',
				array( 'response' => $native['status'] )
			);
		}
		if ( self::invalid_date_path( $raw ) ) {
			return;
		}
		if ( preg_match( '#/ket-qua-xo-so-kqxs-mb-(?!mien-bac)#i', $raw ) ) {
			return;
		}
		$retired = preg_match( '#/page/([0-9]+)/?$#', $raw, $m ) && (int) $m[1] !== 1;
		$query = array_filter(
			$_GET,
			fn ( $k ) => ! preg_match(
				'/^(?:utm_|fb|gad_|_ga|_gl|(?:g|dc|ms|tt|z)clid$|[gw]braid$|zarsrc$|ref$)/i',
				(string) $k
			),
			ARRAY_FILTER_USE_KEY
		);
		if (
			$query
				&& ! array_intersect(
					array( 'p', 'page_id', 'cat', 'author', 'tag', 'xoso_day' ),
					array_keys( $query )
				)
		) {
			$retired = $retired
				|| ! self::query_target( Xoso_URLs::normalize_path( strtolower( trim( $raw, '/' ) ) ), $query );
		}
		if ( $retired ) {
			status_header( 410 );
			nocache_headers();
			wp_die(
				'Địa chỉ phân trang hoặc bộ lọc cũ đã ngừng sử dụng. Tra cứu đúng ngày trong <a href="'
					. esc_url( Xoso_URLs::url( 'so-ket-qua' ) ) . '">kho năm/tháng</a>.',
				'URL cũ đã ngừng sử dụng',
				array( 'response' => 410 )
			);
		}
		if ( isset( $_GET['xoso_day'] ) ) {
			$date = Xoso_URLs::valid_date( generate_xoso_scalar_input( $_GET['xoso_day'] ) );
			$scope = generate_xoso_scalar_input( $_GET['xoso_place'] ?? '' );
			if (
				! $date
					|| (
						$scope !== ''
							&& ! in_array( $scope, Xoso_URLs::regions(), true )
							&& ! Xoso_URLs::station_slug( $scope )
					)
			) {
				return;
			}
		}
		$current = Xoso_URLs::base() . $raw
			. ( ! empty( $_SERVER['QUERY_STRING'] ) ? '?' . $_SERVER['QUERY_STRING'] : '' );
		$target = Xoso_URLs::normalize( $current );
		if ( $target !== $current && strpos( $target, Xoso_URLs::base() . '/' ) === 0 ) {
			wp_safe_redirect( $target, 301, 'Xoso master legacy' );
			exit;
		}
	}

	private static function noindex( $kind, $query ) {
		if (
			(string) get_option( 'blog_public' ) === '0'
				|| in_array( $kind, array( 'date-results', 'waiting-results', 'author', 'search' ), true )
		) {
			return true;
		}
		$key = generate_xoso_resolve_current_virtual_route_key( $query );
		if ( $key ) {
			return ! generate_xoso_virtual_route_is_indexable( $key );
		}
		$robots = array();
		$defaults = get_option( 'rank-math-options-titles', array() );
		$setting = '';
		if ( ! empty( $query['p'] ) || ! empty( $query['page_id'] ) ) {
			$id = $query['p'] ?? $query['page_id'];
			$robots = get_post_meta( $id, 'rank_math_robots', true );
			$setting = 'pt_' . get_post_type( $id );
		} elseif ( ! empty( $query['cat'] ) || ! empty( $query['tag_id'] ) ) {
			$id = $query['cat'] ?? $query['tag_id'];
			$robots = get_term_meta( $id, 'rank_math_robots', true );
			$setting = isset( $query['cat'] ) ? 'tax_category' : 'tax_post_tag';
			$term = get_term( $id );
			if (
				! $robots
					&& isset( $query['cat'] )
					&& $term instanceof WP_Term
					&& in_array( $term->slug, generate_xoso_editorial_category_slugs(), true )
			) {
				return false;
			}
		}
		if ( ! $robots && isset( $query['tag_id'] ) ) {
			$robots = $defaults['tax_post_tag_robots'] ?? array( 'noindex' );
		}
		if ( ! $robots && $setting && ! empty( $defaults[ $setting . '_custom_robots' ] ) ) {
			$robots = $defaults[ $setting . '_robots' ] ?? array();
		}
		return is_array( $robots ) && in_array( 'noindex', $robots, true );
	}

	public static function stat_scope( $scope ) {
		return array( 'xsmb' => 'mien-bac', 'xsmn' => 'mien-nam', 'xsmt' => 'mien-trung' )[ $scope ] ?? $scope;
	}

	public static function result_scope( $scope ) {
		if (
			in_array( $scope, Xoso_URLs::regions(), true )
				|| in_array( $scope, array( 'kqxs', 'vietlott' ), true )
				|| isset( Xoso_URLs::products()[ $scope ] )
		) {
			return $scope;
		}
		$slug = Xoso_URLs::station_slug( preg_replace( '/^xs-/', '', $scope ) );
		return $slug ? 'xs-' . $slug : '';
	}

	public static function weekday( $key ) {
		return str_replace( 'thu-', 'thu', $key );
	}

	public static function groups() {
		return array(
			'animals' => 'dong-vat',
			'people' => 'con-nguoi',
			'money' => 'tien-bac',
			'events' => 'su-viec',
			'nature' => 'thien-nhien',
			'home' => 'do-vat',
			'body' => 'co-the-suc-khoe',
			'food' => 'do-an',
			'spiritual' => 'tam-linh',
			'travel' => 'di-chuyen'
		);
	}

	public static function path( $path ) {
		$path = trim( $path, '/' );
		$mapped = Xoso_Statistics40::path_alias( $path );
		if ( $mapped !== $path ) {
			return $mapped;
		}
		if ( Xoso_Statistics40::canonical_path( $path ) ) {
			return $path;
		}
		if ( $path === 'page/1' ) {
			return '';
		}
		if ( preg_match( '#^[0-9]{4}/[0-9]{1,2}$#D', $path ) ) {
			$native = self::native_archive( $path );
			if ( $native && $native['status'] === 301 ) {
				return trim( wp_parse_url( $native['target'], PHP_URL_PATH ), '/' );
			}
		}
		if ( preg_match( '#^(xsmb|xsmn|xsmt|kqxs)/(thu-[2-7]|chu-nhat)$#D', $path, $m ) ) {
			return $m[1] . '-' . self::weekday( $m[2] );
		}
		if ( preg_match( '#^(.+)/ngay-(\d{2}-\d{2}-\d{4})$#D', $path, $m ) ) {
			$prefix = $m[1];
			$allowed = in_array( $prefix, array( 'kqxs', 'xsmb', 'xsmn', 'xsmt', 'vietlott' ), true );
			if ( preg_match( '#^xs-(.+)$#D', $prefix, $st ) ) {
				$allowed = isset( Xoso_URLs::stations()[ $st[1] ] );
			}
			if ( preg_match( '#^vietlott/(.+)$#D', $prefix, $game ) ) {
				$allowed = isset( Xoso_URLs::products()[ $game[1] ] );
			}
			if ( preg_match( '#^du-doan/(xsmb|xsmn|xsmt)$#D', $prefix ) ) {
				$allowed = true;
			}
			return $allowed ? $prefix . '-' . $m[2] : $path;
		}
		if ( strpos( $path, 'thong-ke/' ) === 0 || strpos( $path, 'thong-ke-' ) === 0 ) {
			foreach ( Xoso_URLs::stats() as $type => $key ) {
				if ( ! isset( generate_xoso_stats_types()[ $key ] ) ) {
					continue;
				}
				foreach ( array( 'thong-ke/' . $type, 'thong-ke-' . $type ) as $prefix ) {
					if ( $path === $prefix ) {
						return 'thong-ke/' . $type;
					}
					foreach (
						array_merge(
							Xoso_URLs::regions(),
							array( 'mien-bac', 'mien-nam', 'mien-trung' ),
							array_keys( Xoso_URLs::stations() ),
							array_keys( Xoso_URLs::products() )
						) as $scope
					) {
						$old = $prefix . '/' . $scope;
						if ( $path === $old ) {
							return 'thong-ke/' . $type . '-' . self::stat_scope( $scope );
						}
						foreach ( array( 30, 60 ) as $n ) {
							if ( $path === $old . '/' . $n . '-ky' ) {
								$cfg = generate_xoso_stats_types()[ $key ];
								if (
									( $cfg['filter'] ?? '' ) !== 'draws'
										|| ! in_array(
											$n,
											$cfg['periods'] ?? array( 10, 30, 60, 90, 120, 180, 365 ),
											true
										)
								) {
									return $path;
								}
								return 'thong-ke/' . $type . '-' . self::stat_scope( $scope )
									. ( $n === (int) ( $cfg['default_period'] ?? 30 ) ? '' : '-' . $n . '-ky' );
							}
						}
					}
				}
			}
		}
		if ( preg_match( '#^tra-cuu-so/([^/]+)/(\d{2})$#D', $path, $m ) && self::result_scope( $m[1] ) ) {
			return 'tra-cuu-so/' . self::result_scope( $m[1] ) . '-' . $m[2];
		}
		if ( preg_match( '#^(quay-thu|do-ve-so|du-doan|lich-mo-thuong)/([^/]+)$#D', $path, $m ) ) {
			if ( isset( Xoso_URLs::stations()[ $m[2] ] ) ) {
				return $m[1] . '/xs-' . $m[2];
			}
			if ( $m[1] === 'lich-mo-thuong' && in_array( $m[2], Xoso_URLs::weekdays(), true ) ) {
				return $m[1] . '/' . self::weekday( $m[2] );
			}
		}
		if ( strpos( $path, 'so-ket-qua/' ) === 0 ) {
			foreach ( self::scopes() as $scope ) {
				$bare = preg_replace( '/^xs-/', '', $scope );
				foreach ( array_unique( array( $scope, $bare ) ) as $token ) {
					if ( $path === 'so-ket-qua/' . $token ) {
						return 'so-ket-qua/' . $bare;
					}
					if ( preg_match(
						'#^so-ket-qua/' . preg_quote( $token, '#' ) . '/(\d{4}(?:-\d{2})?|(?:15|30|45|60)-ky)$#D',
						$path,
						$m
					) ) {
						if ( in_array( $scope, array( 'xsmn', 'xsmt' ), true ) && substr( $m[1], -3 ) === '-ky' ) {
							return $path;
						}
						return 'so-ket-qua/' . $bare . '-' . $m[1];
					}
				}
			}
		}
		if ( preg_match( '#^du-doan/(xsmb|xsmn|xsmt)/ngay-(\d{2}-\d{2}-\d{4})$#D', $path, $m ) ) {
			return 'du-doan/' . $m[1] . '-' . $m[2];
		}
		if ( preg_match( '#^thong-ke-cau/(.+)$#D', $path, $m ) ) {
			return 'thong-ke-cau-' . preg_replace( '/^cau-/', '', $m[1] );
		}
		if ( preg_match( '#^so-mo/nhom/(.+)$#D', $path, $m ) ) {
			return 'so-mo/nhom/' . ( self::groups()[ $m[1] ] ?? $m[1] );
		}
		return $path;
	}

	public static function rebuild( &$routes, &$aliases ) {
		unset( $aliases['so-ket-qua'], $aliases['thong-ke'] );
		foreach ( array_merge( Xoso_URLs::regions(), array_keys( Xoso_URLs::stations() ) ) as $scope ) {
			unset( $aliases[ 'so-ket-qua/' . $scope ] );
			foreach ( Xoso_URLs::ranges() as $range => $n ) {
				unset( $aliases[ 'so-ket-qua/' . $scope . '/' . $range ] );
			}
		}
		foreach ( Xoso_URLs::stats() as $slug => $key ) {
			unset( $aliases[ 'thong-ke/' . $slug ] );
		}
		$old_routes = $routes;
		$routes = array();
		foreach ( $old_routes as $old => $query ) {
			$new = self::path( $old );
			if ( ! isset( $routes[ $new ] ) || count( $query ) > count( $routes[ $new ] ) ) {
				$routes[ $new ] = $query;
			}
			if ( $new !== $old ) {
				$aliases[ $old ] = $new;
			}
		}
		foreach ( $aliases as $old => $target ) {
			$aliases[ $old ] = self::path( $target );
		}
		$book = generate_xoso_pillar_page( 'so-ket-qua' )?->ID;
		$stats = generate_xoso_pillar_page( 'thong-ke' )?->ID;
		$routes['so-ket-qua'] = array( 'page_id' => $book, 'xu_archive' => 'all' );
		foreach ( self::scopes() as $scope ) {
			$path = self::path( 'so-ket-qua/' . $scope );
			$routes[ $path ] = array( 'page_id' => $book, 'xu_archive' => $scope );
			unset( $aliases[ $path ] );
		}
		$routes['tra-cuu-so'] = array( 'page_id' => $stats, 'xu_directory' => 'numbers' );
		foreach ( array( 'xsmn', 'xsmt' ) as $region ) {
			foreach ( Xoso_URLs::ranges() as $range => $n ) {
				$path = self::path( 'so-ket-qua/' . $region . '/' . $range );
				unset( $routes[ $path ] );
			}
		}
		$routes['thong-ke'] = array( 'page_id' => $stats, 'xu_directory' => 'stats' );
		foreach ( Xoso_URLs::stats() as $slug => $type ) {
			if ( ! isset( generate_xoso_stats_types()[ $type ] ) ) {
				continue;
			}
			$path = 'thong-ke/' . $slug;
			$routes[ $path ] = array( 'page_id' => $stats, 'xu_directory' => 'stats-' . $slug );
			unset( $aliases[ $path ] );
			$config = generate_xoso_stats_types()[ $type ] ?? array();
			foreach ( array_merge( Xoso_URLs::regions(), array_keys( Xoso_URLs::stations() ) ) as $scope ) {
				foreach ( array( 30, 60 ) as $n ) {
					if (
						( $config['filter'] ?? '' ) === 'draws'
							&& in_array( $n, $config['periods'] ?? array( 10, 30, 60, 90, 120, 180, 365 ), true )
							&& $n !== (int) ( $config['default_period'] ?? 30 )
					) {
						$routes[ $path . '-' . self::stat_scope( $scope ) . '-' . $n . '-ky' ] = array(
							'page_id' => $stats,
							'xoso_stats' => $type,
							'xu_scope' => $scope,
							'xu_period' => $n
						);
					}
				}
			}
		}
		if ( isset( $routes['so-mo']['cat'] ) ) {
			$routes['so-mo/nhom'] = array( 'cat' => $routes['so-mo']['cat'], 'xu_directory' => 'dream-groups' );
		}
		$term = get_term_by( 'slug', 'du-doan', 'category' );
		if ( $term ) {
			$routes['du-doan'] = array( 'cat' => $term->term_id, 'xu_directory' => 'forecast' );
			unset( $aliases['du-doan'] );
			foreach ( Xoso_URLs::regions() as $region ) {
				$routes[ 'du-doan/' . $region ] = array(
					'cat' => $term->term_id,
					'xu_directory' => 'forecast',
					'xu_scope' => $region
				);
			}
		}
		foreach ( $routes as $path => $q ) {
			if ( ( $q['p'] ?? false ) && strpos( $path, 'du-doan/' ) === 0 ) {
				$aliases[ 'du-doan/' . get_post_field( 'post_name', $q['p'] ) ] = $path;
			}
		}
		foreach ( array_keys( $aliases ) as $old ) {
			if ( preg_match( '#^so-ket-qua/[^/]+-30-ngay$#D', $old ) ) {
				unset( $aliases[ $old ] );
			}
		}
		$aliases['category/du-doan'] = 'du-doan';
		$aliases['home'] = '';
		unset( $routes['dai-xs/xsmb'] );
		$aliases['dai-xs/xsmb'] = 'xsmb';
		Xoso_Statistics40::rebuild( $routes, $aliases );
		foreach ( array_keys( $routes ) as $path ) {
			unset( $aliases[ $path ] );
		}
	}

	public static function weekday_fill( $region, $primary ) {
		$key = 'generate_xoso_weekday_fill_' . $region;
		$cached = get_transient( $key );
		$primary_hash = md5( wp_json_encode( array_column( $primary, 'd' ) ) );
		if ( is_array( $cached ) && isset( $cached['items'] ) && ( $cached['primary_hash'] ?? '' ) === $primary_hash ) {
			return $cached;
		}
		$known = array_fill_keys( array_column( $primary, 'd' ), true );
		$items = array();
		$partial = false;
		$stale = false;
		$code = array( 'xsmb' => 'mb', 'xsmn' => 'mn', 'xsmt' => 'mt' )[ $region ];
		foreach ( Xoso_URLs::weekdays() as $weekday ) {
			$source = generate_xoso_get_weekday_archive( $weekday );
			if ( is_wp_error( $source ) ) {
				$partial = true;
				continue;
			}
			$stale = $stale || ! empty( $source['stale'] );
			foreach ( $source['raw_items'] ?? $source['data']['items'] ?? array() as $day ) {
				$date = $day['d'] ?? '';
				$item = $day['regions'][ $code ] ?? null;
				if (
					isset( $known[ $date ] )
						|| ! is_array( $item )
						|| ! self::numbers( $item )
						|| ! Xoso_URLs::valid_date( $date )
						|| ( ! empty( $item['d'] ) && $item['d'] !== $date )
				) {
					continue;
				}
				if ( empty( $item['d'] ) ) {
					$item['d'] = $date;
				}
				$items[ $date ] = $item;
			}
		}
		xp_api_forget( 'weekday/' );
		$cached = array(
			'items' => array_values( $items ),
			'partial_failure' => $partial,
			'stale' => $stale,
			'primary_hash' => $primary_hash
		);
		set_transient( $key, $cached, $partial ? MINUTE_IN_SECONDS : 15 * MINUTE_IN_SECONDS );
		return $cached;
	}

	public static function waiting_scopes() {
		$scopes = array( 'kqxs', 'xsmb', 'xsmn', 'xsmt' );
		foreach ( generate_xoso_today_province_schedule( generate_xoso_live_clock()->setTime( 12, 0 ) ) as $stations ) {
			foreach ( $stations as $station ) {
				$scopes[] = self::result_scope( $station );
			}
		}
		return array_values( array_unique( $scopes ) );
	}

	public static function scopes() {
		return array_merge(
			array( 'kqxs', 'xsmb', 'xsmn', 'xsmt', 'vietlott' ),
			array_map( static function ( $s ) { return 'xs-' . $s; }, array_keys( Xoso_URLs::stations() ) ),
			array_keys( Xoso_URLs::products() )
		);
	}

	public static function history( $scope ) {
		static $cache = array();
		if ( array_key_exists( $scope, $cache ) ) {
			return $cache[ $scope ];
		}
		$items = array();
		if ( $scope === 'kqxs' ) {
			foreach ( Xoso_URLs::regions() as $region ) {
				$part = self::history( $region );
				if ( is_wp_error( $part ) ) {
					return $cache[ $scope ] = $part;
				}
				foreach ( $part as $item ) {
					$items[ $item['d'] ] = array( 'd' => $item['d'] );
				}
			}
		} elseif ( in_array( $scope, array( 'xsmb', 'xsmn', 'xsmt', 'vietlott' ), true ) ) {
			$result = generate_xoso_get_region_archive( $scope );
			if ( is_wp_error( $result ) ) {
				return $cache[ $scope ] = $result;
			}
			foreach ( $result['data']['items'] ?? array() as $item ) {
				$items[ $item['d'] ] = $item;
			}
		} elseif ( isset( Xoso_URLs::products()[ $scope ] ) ) {
			$part = self::history( 'vietlott' );
			if ( is_wp_error( $part ) ) {
				return $cache[ $scope ] = $part;
			}
			$key = Xoso_URLs::products()[ $scope ];
			foreach ( $part as $item ) {
				if ( ! empty( $item[ $key ] ) ) {
					$items[ $item['d'] ] = $item[ $key ];
				}
			}
		} else {
			$slug = preg_replace( '/^xs-/', '', $scope );
			$station = Xoso_URLs::stations()[ $slug ] ?? null;
			if ( ! $station ) {
				return $cache[ $scope ] = new WP_Error( 'unknown_scope', 'Phạm vi không hợp lệ.' );
			}
			$result = generate_xoso_get_province_archive( $station['source'] );
			if ( is_wp_error( $result ) ) {
				return $cache[ $scope ] = $result;
			}
			foreach ( $result['data']['items'] ?? array() as $item ) {
				$items[ $item['d'] ] = $item;
			}
		}
		$items = array_filter( $items, static function ( $item ) {
			return Xoso_URLs::valid_date( $item['d'] ?? '' ) && $item['d'] <= generate_xoso_live_clock()->format( 'Y-m-d' );
		} );
		krsort( $items );
		return $cache[ $scope ] = array_values( $items );
	}

	public static function label( $scope ) {
		if ( $scope === 'kqxs' ) {
			return 'Xổ số ba miền';
		}
		$slug = preg_replace( '/^xs-/', '', $scope );
		return Xoso_URLs::stations()[ $slug ]['label']
			?? array(
				'xsmb' => 'Miền Bắc',
				'xsmn' => 'Miền Nam',
				'xsmt' => 'Miền Trung',
				'vietlott' => 'Vietlott',
				'mega-645' => 'Mega 6/45',
				'power-655' => 'Power 6/55'
			)[ $scope ]
			?? $scope;
	}

	public static function dated( $scope, $date ) {
		$product = isset( Xoso_URLs::products()[ $scope ] ) ? $scope : Xoso_URLs::product_slug( $scope );
		if ( $product ) {
			$rows = self::history( $product );
			if ( ! is_wp_error( $rows ) ) {
				$same = array_values( array_filter(
					$rows,
					static function ( $i ) use ( $date ) { return $i['d'] === $date; }
				) );
				if ( count( $same ) === 1 && ! empty( $same[0]['ky'] ) ) {
					return Xoso_URLs::draw_url( $product, $same[0], $rows );
				}
			}
		}

		if ( $scope === 'kqxs' ) {
			$scope = '';
		} elseif ( isset( Xoso_URLs::products()[ $scope ] ) ) {
			$scope = Xoso_URLs::products()[ $scope ];
		} elseif ( strpos( $scope, 'xs-' ) === 0 ) {
			$scope = substr( $scope, 3 );
		}
		$url = Xoso_URLs::date_url( $scope, $date );
		if ( $scope === 'vietlott' ) {
			$rows = self::history( 'vietlott' );
			if ( ! is_wp_error( $rows ) ) {
				foreach ( $rows as $day ) {
					if ( $day['d'] === $date ) {
						$games = array_filter( Xoso_URLs::products(), static function ( $key ) use ( $day ) {
							return ! empty( $day[ $key ] );
						} );
						if ( count( $games ) === 1 ) {
							return self::dated( array_key_first( $games ), $date );
						}
						break;
					}
				}
			}
		}
		return $url;
	}

	public static function rules( $front ) {
		$rules = array();
		$book = generate_xoso_pillar_page( 'so-ket-qua' )?->ID;
		foreach ( self::scopes() as $scope ) {
			$token = preg_replace( '/^xs-/', '', $scope );
			$rules[ '^so-ket-qua/' . preg_quote( $token, '#' ) . '-(\d{4}(?:-\d{2})?)/?$' ] = 'index.php?page_id='
				. $book . '&xu_route=history&xu_archive=' . $scope . '&xu_bucket=$matches[1]';
		}
		$rules['^(tin-tuc|kien-thuc)/luu-tru/(\d{4}-\d{2})/?$'] = 'index.php?page_id=' . $front
			. '&xu_route=editor-month&xu_editor=$matches[1]&xu_bucket=$matches[2]';
		$rules['^du-doan/(xsmb|xsmn|xsmt)-(\d{2})-(\d{2})-(\d{4})/?$'] = 'index.php?post_type=post&name=$matches[1]-$matches[4]-$matches[3]-$matches[2]&xu_route=forecast-article';
		return $rules;
	}

	public static function query_target( $path, $query ) {
		$old_page = self::legacy_page( $path, $query );
		if ( $old_page ) {
			return $old_page['status'] === 301 ? $old_page['target'] : '';
		}
		if ( ! $query ) {
			return Xoso_URLs::url( self::path( $path ) );
		}
		foreach ( Xoso_URLs::stats() as $slug => $type ) {
			if ( $path === 'thong-ke/' . $slug ) {
				$path = 'thong-ke-' . $slug;
			}
		}
		foreach ( Xoso_URLs::stats() as $slug => $type ) {
			foreach ( array_merge( Xoso_URLs::regions(), array_keys( Xoso_URLs::stations() ) ) as $scope ) {
				if ( $path === 'thong-ke/' . $slug . '-' . self::stat_scope( $scope ) ) {
					$path = 'thong-ke-' . $slug . '/' . self::stat_scope( $scope );
				}
			}
		}
		if ( isset( $query['mien'] ) && preg_match( '#^thong-ke-([^/]+)(?:/[^/]+)?$#', $path, $m ) ) {
			$scope = array( 'mb' => 'mien-bac', 'mn' => 'mien-nam', 'mt' => 'mien-trung' )[ $query['mien'] ] ?? '';
			if ( $scope ) {
				$path = 'thong-ke-' . $m[1] . '/' . $scope;
			}
			unset( $query['mien'] );
		}
		if ( isset( $query['ky'] ) && ! isset( $query['so-ky'] ) ) {
			$query['so-ky'] = $query['ky'];
		}
		unset( $query['ky'] );
		if ( isset( $query['so-ky'] ) && preg_match( '#^thong-ke-([^/]+)/([^/]+)$#D', $path, $m ) ) {
			$count = (int) $query['so-ky'];
			$key = Xoso_URLs::stats()[ $m[1] ] ?? '';
			$cfg = generate_xoso_stats_types()[ $key ] ?? array();
			if ( ( $cfg['filter'] ?? '' ) === 'draws' && $count === (int) ( $cfg['default_period'] ?? 30 ) ) {
				unset( $query['so-ky'] );
			} elseif (
				( $cfg['filter'] ?? '' ) === 'draws'
					&& in_array( $count, array( 30, 60 ), true )
					&& in_array( $count, $cfg['periods'] ?? array( 10, 30, 60, 90, 120, 180, 365 ), true )
			) {
				$path .= '/' . $count . '-ky';
				unset( $query['so-ky'] );
			}
		}
		if ( isset( $query['trang'] ) && (string) $query['trang'] === '1' ) {
			unset( $query['trang'] );
		}
		unset( $query['xem'] );
		if ( ! $query ) {
			return Xoso_URLs::url( self::path( $path ) );
		}
		return '';
	}

	public static function validate() {
		$scope = (string) get_query_var( 'xu_archive' );
		$bucket = (string) get_query_var( 'xu_bucket' );
		if ( $scope === 'all' && $bucket ) {
			Xoso_URLs::fail( 404, 'Kho thời gian không hợp lệ' );
			return false;
		}
		if ( $scope && $scope !== 'all' ) {
			if ( ! in_array( $scope, self::scopes(), true ) ) {
				Xoso_URLs::fail( 404, 'Phạm vi không tồn tại' );
				return false;
			}
			$rows = self::history( $scope );
			if ( is_wp_error( $rows ) ) {
				Xoso_URLs::fail( 503, 'Chưa tải được kho dữ liệu' );
				return false;
			}
			if ( $bucket ) {
				$valid = preg_match( '/^\d{4}(?:-(?:0[1-9]|1[0-2]))?$/D', $bucket )
					&& count( array_filter(
						$rows,
						static function ( $r ) use ( $bucket ) { return strpos( $r['d'], $bucket ) === 0; }
					) );
				if ( ! $valid ) {
					Xoso_URLs::fail( 404, 'Kho thời gian không tồn tại' );
					return false;
				}
			}
		}
		if ( get_query_var( 'xu_editor' ) ) {
			if (
				! preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/D', $bucket )
					|| ! self::editor_posts( $bucket, (string) get_query_var( 'xu_editor' ) )
			) {
				Xoso_URLs::fail( 404, 'Không có bài trong tháng' );
				return false;
			}
		}
		return true;
	}

	public static function editor_posts( $month = '', $bucket = '' ) {
		$args = array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1 );
		if ( $month ) {
			$args['date_query'] = array( array(
				'year' => (int) substr( $month, 0, 4 ),
				'monthnum' => (int) substr( $month, 5, 2 )
			) );
		}
		$posts = get_posts( $args );
		if ( $bucket ) {
			$posts = array_values( array_filter(
				$posts,
				static function ( $post ) use ( $bucket ) {
					$is_knowledge = strpos( Xoso_URLs::post_path( $post ), 'kien-thuc/' ) === 0;
					return $bucket === 'kien-thuc' ? $is_knowledge : ! $is_knowledge;
				}
			) );
		}
		return $posts;
	}

	public static function links( $scope, $items, $limit = 31 ) {
		echo '<nav class="xp-history-links" aria-label="Tra cứu kết quả theo ngày"><h3>Tra cứu kết quả theo ngày</h3><ul>';
		foreach ( array_slice( $items, 0, $limit ) as $item ) {
			echo '<li><a href="' . esc_url( self::dated( $scope, $item['d'] ) ) . '">'
				. esc_html( self::label( $scope ) . ' ' . generate_xoso_live_date( $item['d'] ) ) . '</a></li>';
		}
		echo '</ul><a href="' . esc_url( Xoso_URLs::url( 'so-ket-qua/' . $scope ) ) . '">Kho năm / tháng '
			. esc_html( self::label( $scope ) ) . '</a></nav>';
	}

	public static function date_navigation() {
		$date = Xoso_URLs::selected_date();
		if ( ! $date ) {
			return;
		}
		$scope = get_query_var( 'xoso_province' )
			? self::result_scope( get_query_var( 'xoso_province' ) )
			: (
				get_query_var( 'xoso_vietlott_game' )
					? Xoso_URLs::product_slug( get_query_var( 'xoso_vietlott_game' ) )
					: (
						get_query_var( 'xoso_region' )
							?: (
								(int) get_queried_object_id() === (int) ( get_page_by_path( 'vietlott' )->ID ?? 0 )
									? 'vietlott'
									: 'kqxs'
							)
					)
			);
		$rows = self::history( $scope );
		if ( is_wp_error( $rows ) ) {
			return;
		}
		$dates = array_column( $rows, 'd' );
		$i = array_search( $date, $dates, true );
		echo '<nav class="xp-date-navigation" aria-label="Kỳ trước và kỳ sau">';
		if ( $i !== false && isset( $dates[ $i + 1 ] ) ) {
			echo '<a rel="prev" href="' . esc_url( self::dated( $scope, $dates[ $i + 1 ] ) ) . '">← Kỳ trước</a> ';
		}
		echo '<a href="' . esc_url( Xoso_URLs::url( 'so-ket-qua/' . $scope . '/' . substr( $date, 0, 7 ) ) )
			. '">Kho tháng ' . esc_html( substr( $date, 0, 7 ) ) . '</a> ';
		if ( $i !== false && $i > 0 ) {
			echo '<a rel="next" href="' . esc_url( self::dated( $scope, $dates[ $i - 1 ] ) ) . '">Kỳ sau →</a>';
		}
		echo '</nav>';
	}

	public static function footer_links() {
		if ( is_404() || is_search() ) {
			return;
		}
		echo '<div class="xp-master-footer grid-container">';
		echo '<nav class="xp-master-links" aria-label="Kho nội dung"><a href="'
			. esc_url( Xoso_URLs::url( 'so-ket-qua' ) ) . '">Kho kết quả</a> · <a href="'
			. esc_url( Xoso_URLs::url( 'thong-ke' ) ) . '">Danh mục thống kê</a> · <a href="'
			. esc_url( Xoso_URLs::url( 'so-mo/nhom' ) ) . '">Nhóm giấc mơ</a> · <a href="'
			. esc_url( Xoso_URLs::url( 'tra-cuu-so' ) ) . '">Tra cứu số</a> · <a href="'
			. esc_url( Xoso_URLs::url( 'tim-kiem' ) ) . '">Tìm kiếm</a></nav>';
		$path = trim( wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
		if ( in_array(
			$path,
			array( 'dai-xs', 'do-ve-so', 'lich-mo-thuong', 'quay-thu', 'so-mo', 'so-mo/con-so' ),
			true
		) ) {
			echo '<nav class="xp-history-links" aria-label="Tra cứu theo phạm vi"><ul>';
			foreach ( Xoso_URLs::registry() as $target => $query ) {
				if ( strpos( $target, $path . '/' ) !== 0 ) {
					continue;
				}
				$tail = substr( $target, strlen( $path ) + 1 );
				if ( strpos( $tail, '/' ) !== false ) {
					continue;
				}
				if ( $path === 'so-mo' && ! in_array( $tail, array( 'tra-cuu', 'con-so', 'nhom' ), true ) ) {
					continue;
				}
				$label = $path === 'so-mo/con-so' ? 'Con số ' . $tail : self::label( self::result_scope( $tail ) );
				if ( $path === 'so-mo' ) {
					$label = array(
						'tra-cuu' => 'Tra cứu giấc mơ',
						'con-so' => 'Sổ mơ con số',
						'nhom' => 'Nhóm giấc mơ'
					)[ $tail ];
				}
				echo '<li><a href="' . esc_url( Xoso_URLs::url( $target ) ) . '">' . esc_html( $label ) . '</a></li>';
			}
			echo '</ul></nav>';
		}
		echo '<nav class="xp-master-stations" aria-label="Danh sách đài"><a href="'
			. esc_url( Xoso_URLs::url( 'dai-xs' ) ) . '">Danh sách đài xổ số</a></nav>';
		$months = array();
		foreach ( self::editor_posts() as $post ) {
			$bucket = strpos( Xoso_URLs::post_path( $post ), 'kien-thuc/' ) === 0 ? 'kien-thuc' : 'tin-tuc';
			$months[ $bucket ][ substr( $post->post_date, 0, 7 ) ] = true;
		}
		if ( $months ) {
			echo '<nav class="xp-master-months" aria-label="Kho bài viết theo tháng">';
			foreach ( $months as $bucket => $keys ) {
				foreach ( array_keys( $keys ) as $month ) {
					echo '<a href="' . esc_url( Xoso_URLs::url( $bucket . '/luu-tru/' . $month ) ) . '">'
						. ( $bucket === 'kien-thuc' ? 'Kiến thức' : 'Bài viết' ) . ' tháng ' . esc_html( $month )
						. '</a> ';
				}
			}
			echo '</nav>';
		}
		echo '</div>';
	}

	public static function title() {
		$scope = get_query_var( 'xu_archive' );
		$bucket = get_query_var( 'xu_bucket' );
		if ( $scope ) {
			return $scope === 'all'
				? 'Kho kết quả xổ số'
				: 'Kho kết quả ' . self::label( $scope ) . ( $bucket ? ' ' . $bucket : '' );
		}
		if ( get_query_var( 'xu_editor' ) ) {
			return 'Kho bài viết tháng ' . $bucket;
		}
		$dir = get_query_var( 'xu_directory' );
		if ( $dir === 'numbers' ) {
			return 'Tra cứu lịch sử hai số cuối giải đặc biệt';
		}
		if ( $dir === 'stats' ) {
			return 'Danh mục thống kê xổ số';
		}
		if ( strpos( $dir, 'stats-' ) === 0 ) {
			return 'Danh mục thống kê ' . substr( $dir, 6 );
		}
		if ( $dir === 'dream-groups' ) {
			return 'Giải mã giấc mơ theo nhóm';
		}
		if ( $dir === 'forecast' ) {
			return get_query_var( 'xu_scope' )
				? 'Dự đoán ' . self::label( get_query_var( 'xu_scope' ) )
				: 'Dự đoán xổ số ba miền hôm nay';
		}
		return '';
	}

	public static function numbers( $item ) {
		$out = array();
		foreach ( array( isset( $item['g'] ) ? 'g' : 'pr' ) as $key ) {
			if ( isset( $item[ $key ] ) ) {
				foreach ( $item[ $key ] as $values ) {
					foreach ( (array) $values as $value ) {
						if ( is_scalar( $value ) ) {
							$out[] = (string) $value;
						}
					}
				}
			}
		}
		foreach ( $item['numbers'] ?? array() as $n ) {
			$out[] = (string) $n;
		}
		if ( isset( $item['special'] ) && is_scalar( $item['special'] ) ) {
			$out[] = (string) $item['special'];
		}
		foreach ( $item['ps'] ?? array() as $station ) {
			$out = array_merge( $out, self::numbers( $station ) );
		}
		foreach ( Xoso_URLs::products() as $key ) {
			if ( isset( $item[ $key ] ) ) {
				$out = array_merge( $out, self::numbers( $item[ $key ] ) );
			}
		}
		return $out;
	}

	private static function verify_context( &$entries ) {
		foreach ( $entries as &$entry ) {
			$q = $entry['query'] ?? array();
			$rows = null;
			$limit = 3;
			if ( $entry['page_type'] === 'home' ) {
				$live = generate_xoso_get_live_data();
				if ( ! is_wp_error( $live ) ) {
					$entry['expected_numbers'] = array();
					foreach ( array( 'mb', 'mn', 'mt' ) as $region ) {
						$entry['expected_numbers'] = array_merge(
							$entry['expected_numbers'],
							self::numbers( $live['data'][ $region ] ?? array() )
						);
					}
				}
				continue;
			}
			if ( $entry['page_type'] === 'result-book-period' ) {
				$scope = $entry['scope'] ?: ( $q['xoso_result_book'] ?? 'xsmb' );
				$slug = preg_replace( '/^xs-/', '', $scope );
				$source = $scope === 'xsmb' ? 'mien-bac' : ( Xoso_URLs::stations()[ $slug ]['source'] ?? '' );
				if ( ! $source ) {
					continue;
				}
				$data = generate_xoso_get_province_archive( $source );
				if ( is_wp_error( $data ) ) {
					continue;
				}
				$rows = generate_xoso_stats_items( $data['data'] );
				$limit = (int) ( $q['xu_period'] ?? 30 );
			} elseif ( $entry['page_type'] === 'weekday-results' ) {
				if ( ! empty( $q['xoso_weekday_archive'] ) ) {
					$data = generate_xoso_get_weekday_archive( $q['xoso_weekday_archive'] );
					if ( is_wp_error( $data ) ) {
						continue;
					}
					$rows = $data['data']['items'];
					$limit = 1;
				} else {
					$rows = self::history( $q['xoso_region'] );
					if ( is_wp_error( $rows ) ) {
						continue;
					}
					$number = generate_xoso_region_weekday_number( $q['xoso_weekday'] );
					$rows = array_values( array_filter(
						$rows,
						static function ( $i ) use ( $number ) {
							return (int) date( 'N', strtotime( $i['d'] ) ) === $number;
						}
					) );
					$limit = $q['xoso_region'] === 'xsmb' ? 1 : 3;
				}
			} elseif ( in_array(
				$entry['page_type'],
				array( 'region-results', 'station-results', 'vietlott-product', 'vietlott-results' ),
				true
			) ) {
				$rows = self::history( $entry['scope'] );
				$limit = $entry['scope'] === 'xsmb'
					? 1
					: ( $entry['scope'] === 'vietlott' || isset( Xoso_URLs::products()[ $entry['scope'] ] ) ? 7 : 3 );
			}
			if ( ! is_array( $rows ) || ! $rows ) {
				continue;
			}
			$selected = array_slice( $rows, 0, $limit );
			$entry['date'] = $selected[0]['d'];
			$entry['expected_numbers'] = array();
			foreach ( $selected as $item ) {
				$entry['expected_numbers'] = array_merge( $entry['expected_numbers'], self::numbers( $item ) );
				foreach ( $item['regions'] ?? array() as $part ) {
					if ( is_array( $part ) ) {
						$entry['expected_numbers'] = array_merge( $entry['expected_numbers'], self::numbers( $part ) );
					}
				}
			}
		}
		unset( $entry );
	}

	public static function inventory( $include_dates = true ) {
		static $memo = array();
		if ( isset( $memo[ (int) $include_dates ] ) ) {
			return $memo[ (int) $include_dates ];
		}
		$all = array();
		$add = static function ( $path, $kind, $scope = '', $date = '', $q = array() ) use ( &$all ) {
			$path = self::path( $path );
			$url = Xoso_URLs::url( $path );
			$station = strpos( $scope, 'xs-' ) === 0 ? substr( $scope, 3 ) : '';
			$region = $station
				? ( Xoso_URLs::stations()[ $station ]['region'] ?? '' )
				: ( in_array( $scope, Xoso_URLs::regions(), true ) ? $scope : '' );
			$all[ $url ] = array(
				'url' => $url,
				'page_type' => $kind,
				'scope' => $scope,
				'region' => $region,
				'station' => $station,
				'product' => isset( Xoso_URLs::products()[ $scope ] ) ? $scope : '',
				'date' => $date,
				'draw_id' => '',
				'depth' => $path ? count( explode( '/', $path ) ) : 0,
				'noindex' => self::noindex( $kind, $q ),
				'discovery_source' => 'central-registry+source-data',
				'query' => $q
			);
		};
		$add( '', 'home', '', '', array( 'page_id' => (int) get_option( 'page_on_front' ) ) );
		foreach ( Xoso_URLs::registry() as $path => $q ) {
			if ( Xoso_URLs::normalize_path( $path ) !== $path ) {
				continue;
			}
			$scope = $q['xu_archive']
				?? (
					$q['xu_scope']
						?? ( $q['xoso_province'] ?? ( $q['xoso_region'] ?? ( $q['xoso_result_book'] ?? '' ) ) )
				);
			if ( Xoso_URLs::product_slug( $scope ) ) {
				$scope = Xoso_URLs::product_slug( $scope );
			}
			if ( ! empty( $q['xoso_stats'] ) && Xoso_URLs::product_slug( $q['xoso_stats'] ) ) {
				$scope = Xoso_URLs::product_slug( $q['xoso_stats'] );
			}
			if ( Xoso_URLs::station_slug( $scope ) ) {
				$scope = self::result_scope( $scope );
			}
			$kind = 'tool';
			if ( ! empty( $q['xu_archive'] ) ) {
				$kind = 'archive-scope';
			} elseif ( ! empty( $q['xu_directory'] ) ) {
				$kind = 'directory';
			} elseif ( ! empty( $q['xoso_result_book'] ) ) {
				$kind = 'result-book-period';
			} elseif ( ! empty( $q['xoso_stats'] ) ) {
				$kind = $q['xoso_stats'] === 'de-ve' ? 'number-lookup' : 'statistics';
			} elseif ( ! empty( $q['xoso_province'] ) && ( $q['xoso_view'] ?? '' ) === 'province' ) {
				$kind = 'station-results';
			} elseif ( ! empty( $q['xoso_weekday'] ) || ! empty( $q['xoso_weekday_archive'] ) ) {
				$kind = 'weekday-results';
			} elseif ( ( $q['xoso_view'] ?? '' ) === 'quay-thu' || ! empty( $q['xoso_trial'] ) ) {
				$kind = 'simulation';
			} elseif ( ( $q['xoso_view'] ?? '' ) === 'du-doan' ) {
				$kind = 'forecast-station';
			} elseif ( ! empty( $q['xoso_region'] ) ) {
				$kind = 'region-results';
			} elseif ( ! empty( $q['xoso_vietlott_game'] ) ) {
				$kind = 'vietlott-product';
				$scope = Xoso_URLs::product_slug( $q['xoso_vietlott_game'] );
			} elseif ( isset( $q['author'] ) ) {
				$kind = 'author';
			} elseif ( $path === 'tim-kiem' ) {
				$kind = 'search';
			} elseif ( isset( $q['p'] ) ) {
				$kind = 'article';
			} elseif ( isset( $q['cat'] ) || isset( $q['tag_id'] ) ) {
				$kind = 'taxonomy';
			}
			if ( $path === 'vietlott' ) {
				$kind = 'vietlott-results';
				$scope = 'vietlott';
			}
			if ( ! empty( $q['xoso_weekday_archive'] ) ) {
				$scope = 'kqxs';
			}
			if ( strpos( $path, 'so-mo' ) === 0 ) {
				$kind = 'dream-lookup';
			}
			$article_date = '';
			if (
				$kind === 'article' && preg_match( '/^du-doan\/(xsmb|xsmn|xsmt)-(\d{2})-(\d{2})-(\d{4})$/D', $path, $m )
			) {
				$scope = $m[1];
				$article_date = $m[4] . '-' . $m[3] . '-' . $m[2];
			}
			$add( $path, $kind, $scope, $article_date, $q );
		}
		foreach ( self::scopes() as $scope ) {
			$history = self::history( $scope );
			if ( is_wp_error( $history ) ) {
				continue;
			}
			$years = $months = array();
			foreach ( $history as $item ) {
				$d = $item['d'];
				$years[ substr( $d, 0, 4 ) ] = true;
				$months[ substr( $d, 0, 7 ) ] = true;
				if ( ! $include_dates ) {
					continue;
				}
				$url = self::dated( $scope, $d );
				$path = trim( wp_parse_url( $url, PHP_URL_PATH ), '/' );
				if ( $scope === 'vietlott' && $url !== Xoso_URLs::date_url( 'vietlott', $d ) ) {
					continue;
				}
				$add( $path, 'date-results', $scope, $d );
				$all[ $url ]['expected_numbers'] = self::numbers( $item );
				if ( isset( Xoso_URLs::products()[ $scope ] ) && ! empty( $item['ky'] ) ) {
					$draw = Xoso_URLs::draw_url( $scope, $item, $history );
					if ( $draw ) {
						unset( $all[ $url ] );
						$add( trim( wp_parse_url( $draw, PHP_URL_PATH ), '/' ), 'vietlott-draw', $scope, $d );
						$all[ $draw ]['draw_id'] = (string) $item['ky'];
					}
				}
			}
			foreach ( array_keys( $years + $months ) as $bucket ) {
				$add(
					'so-ket-qua/' . $scope . '/' . $bucket,
					strlen( $bucket ) === 4 ? 'archive-year' : 'archive-month',
					$scope
				);
			}
		}
		$today = generate_xoso_live_clock()->format( 'Y-m-d' );
		foreach ( $include_dates ? self::waiting_scopes() : array() as $scope ) {
			$u = self::dated( $scope, $today );
			if ( ! isset( $all[ $u ] ) ) {
				$add( trim( wp_parse_url( $u, PHP_URL_PATH ), '/' ), 'waiting-results', $scope, $today );
			}
		}
		$months = array();
		foreach ( self::editor_posts() as $post ) {
			$bucket = strpos( Xoso_URLs::post_path( $post ), 'kien-thuc/' ) === 0 ? 'kien-thuc' : 'tin-tuc';
			$months[ $bucket ][ substr( $post->post_date, 0, 7 ) ] = true;
		}
		foreach ( $months as $bucket => $keys ) {
			foreach ( array_keys( $keys ) as $month ) {
				$add( $bucket . '/luu-tru/' . $month, 'editor-month' );
			}
		}
		if ( $include_dates ) {
			self::verify_context( $all );
		}
		ksort( $all );
		return $memo[ (int) $include_dates ] = $all;
	}
}
