<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once __DIR__ . '/class-statistics-engine.php';

final class Xoso_Statistics40 {
	const VERSION = '2026-11-08.stats40.3';
	private static $retired = [];

	public static function types() {
		return [
			'lo-gan' => [
				'key' => 'lo-gan',
				'label' => 'Lô gan',
				'formula' => 'Số kỳ hoàn tất kể từ lần xuất hiện gần nhất; gan cực đại chỉ tính giữa hai lần quan sát.'
			],
			'gan-giai-dac-biet' => [
				'key' => 'gan-dac-biet',
				'label' => 'Gan giải đặc biệt',
				'formula' => 'Gan của hai số cuối giải đặc biệt, không dùng toàn bộ giải.'
			],
			'tan-suat' => [
				'key' => 'tan-suat-lo-to',
				'label' => 'Tần suất',
				'formula' => 'Tổng số lần và số kỳ có mỗi số 00–99, phân biệt hai đơn vị.'
			],
			'tan-suat-cap' => [
				'key' => 'tan-suat-cap-lo-to',
				'label' => 'Tần suất cặp / nhóm cùng xuất hiện',
				'formula' => 'Hai số khác nhau cùng có trong một kỳ được đếm một lần/kỳ; nhóm chọn 2–6 số cũng đếm một lần/kỳ.'
			],
			'giai-dac-biet' => [
				'key' => 'dac-biet',
				'label' => 'Giải đặc biệt',
				'formula' => 'Lịch sử giải đặc biệt theo kỳ thực, giữ số 0 đầu.'
			],
			'giai-nhat' => [
				'key' => 'giai-nhat',
				'label' => 'Giải nhất',
				'formula' => 'Lịch sử giải nhất theo kỳ thực.'
			],
			'dau-duoi' => [
				'key' => 'dau-duoi-lo-to',
				'label' => 'Đầu đuôi',
				'formula' => 'Tổng lượt theo hàng chục và đơn vị; câm đầu/đuôi là chữ số có 0 lượt trong khoảng chọn.'
			],
			'dau-duoi-dac-biet' => [
				'key' => 'dau-duoi-dac-biet',
				'label' => 'Đầu đuôi giải đặc biệt',
				'formula' => 'Đếm hàng chục/đơn vị của hai số cuối giải đặc biệt.'
			],
			'tong' => [
				'key' => 'tong-dac-biet',
				'label' => 'Tổng hai số cuối giải đặc biệt',
				'formula' => 'Chế độ mặc định modulo 10 (0–9) giữ công thức cũ; chế độ riêng tổng 0–18.'
			],
			'lo-kep' => [
				'key' => 'lo-kep',
				'label' => 'Lô kép',
				'formula' => 'Chỉ số 00,11,…,99 từ bảng tần suất tất cả giải.'
			],
			'lo-roi' => [
				'key' => 'lo-roi',
				'label' => 'Lô rơi',
				'formula' => 'Giao tập số của hai kỳ hoàn tất liền kề của cùng đài; mẫu số là số cặp vị trí kề nhau thực được xét (tối đa N−1); bộ lọc nhảy kỳ không được nối giả.'
			]
		];
	}

	public static function products() {
		return [
			'tan-suat' => 'Tần suất số chính',
			'khoang-vang' => 'Khoảng vắng số chính',
			'cap-cung-xuat-hien' => 'Cặp số chính cùng xuất hiện',
			'dac-diem-bo-so' => 'Đặc điểm bộ số'
		];
	}

	public static function tools() {
		return [
			'tra-cuu-so' => 'Tra cứu số',
			'so-sanh-khoang-ky' => 'So sánh hai khoảng kỳ',
			'so-sanh-dai' => 'So sánh giữa các đài'
		];
	}

	public static function scopes() {
		static $out;
		if ( isset( $out ) ) {
			return $out;
		}
		$out = [
			'mien-bac' => [
				'source' => 'xsmb',
				'client' => 'region',
				'region' => 'xsmb',
				'label' => 'Miền Bắc',
				'result' => 'xsmb'
			]
		];
		foreach ( Xoso_URLs::stations() as $slug => $st ) {
			$out[ $slug ] = [
				'source' => $st['source'],
				'api' => $st['api'],
				'region' => $st['region'],
				'label' => $st['label'],
				'result' => 'xs-' . $slug
			];
		}
		return $out;
	}

	public static function scope( $value ) {
		$value = (string) $value;
		if ( $value === '' ) {
			return '';
		}
		if ( in_array( $value, [ 'xsmb', 'mb', 'mien-bac' ], true ) ) {
			return 'mien-bac';
		}
		if ( isset( self::scopes()[ $value ] ) ) {
			return $value;
		}
		foreach ( self::scopes() as $slug => $st ) {
			if ( $st['source'] === $value || ( $st['api'] ?? '' ) === $value || $st['result'] === $value ) {
				return $slug;
			}
		}
		return '';
	}

	public static function url( $type = '', $scope = '' ) {
		if ( ! $type ) {
			return Xoso_URLs::url( 'thong-ke' );
		}
		if ( isset( self::tools()[ $type ] ) ) {
			return Xoso_URLs::url( 'thong-ke/' . $type );
		}
		if ( $scope && isset( Xoso_URLs::products()[ $scope ] ) && isset( self::products()[ $type ] ) ) {
			return Xoso_URLs::url( 'thong-ke/' . $type . '-' . $scope );
		}
		$scope = self::scope( $scope );
		return Xoso_URLs::url( 'thong-ke/' . $type . ( $scope ? '-' . $scope : '' ) );
	}

	public static function type( $value ) {
		foreach ( self::types() as $slug => $cfg ) {
			if ( $value === $slug || $value === $cfg['key'] ) {
				return $slug;
			}
		}
		return [
			'nhanh' => 'tan-suat',
			'lo-to' => 'tan-suat',
			'lo-xien' => 'tan-suat-cap',
			'de-ve' => 'tra-cuu-so',
			'chan-le' => 'dau-duoi',
			'lo-cam' => 'dau-duoi'
		][ $value ]
			?? $value;
	}

	public static function rebuild( &$routes, &$aliases ) {
		$previous = $routes;
		$id = (int) ( generate_xoso_pillar_page( 'thong-ke' )->ID ?? 0 );
		foreach ( $routes as $path => $q ) {
			if (
				$path === 'thong-ke'
					|| strpos( $path, 'thong-ke/' ) === 0
					|| strpos( $path, 'thong-ke-' ) === 0
					|| strpos( $path, 'tra-cuu-so' ) === 0
			) {
				unset( $routes[ $path ] );
			}
		}
		$routes['thong-ke'] = [ 'page_id' => $id, 'xs40_kind' => 'hub' ];
		foreach ( self::types() as $type => $cfg ) {
			$routes[ 'thong-ke/' . $type ] = [ 'page_id' => $id, 'xs40_kind' => 'directory', 'xs40_type' => $type ];
			foreach ( self::scopes() as $scope => $st ) {
				$q = [
					'page_id' => $id,
					'xoso_stats' => $cfg['key'],
					'xu_scope' => $scope === 'mien-bac' ? 'xsmb' : $scope,
					'xs40_kind' => 'traditional',
					'xs40_type' => $type,
					'xs40_scope' => $scope
				];
				$routes[ 'thong-ke/' . $type . '-' . $scope ] = $q;
				$old = 'thong-ke/' . $type . '-' . $scope . '-60-ky';
				if (
					isset( $previous[ $old ] )
						&& in_array(
							$type,
							[ 'lo-gan', 'tan-suat', 'tan-suat-cap', 'dau-duoi', 'lo-kep', 'lo-roi' ],
							true
						)
				) {
					$q['xu_period'] = 60;
					$routes[ $old ] = $q;
				}
			}
		}
		foreach ( self::tools() as $type => $label ) {
			$routes[ 'thong-ke/' . $type ] = [
				'page_id' => $id,
				'xoso_stats' => 'de-ve',
				'xs40_kind' => 'tool',
				'xs40_type' => $type
			];
		}
		foreach ( self::products() as $type => $label ) {
			if ( ! isset( $routes[ 'thong-ke/' . $type ] ) ) {
				$routes[ 'thong-ke/' . $type ] = [ 'page_id' => $id, 'xs40_kind' => 'directory', 'xs40_type' => $type ];
			}
			foreach ( Xoso_URLs::products() as $slug => $key ) {
				$routes[ 'thong-ke/' . $type . '-' . $slug ] = [
					'page_id' => $id,
					'xoso_stats' => $key,
					'xs40_kind' => 'product',
					'xs40_type' => $type,
					'xs40_scope' => $slug
				];
			}
		}
		$cau = (int) ( generate_xoso_pillar_page( 'thong-ke-cau' )->ID ?? $id );
		$routes['thong-ke/cau'] = [ 'page_id' => $cau, 'xs40_kind' => 'cau', 'xoso_cau_tool' => 'index' ];
		foreach ( generate_xoso_cau_tool_types() as $key => $cfg ) {
			$routes[ 'thong-ke/' . $key ] = [ 'page_id' => $cau, 'xs40_kind' => 'cau', 'xoso_cau_tool' => $key ];
		}
		foreach ( $previous as $old => $q ) {
			if ( isset( $routes[ $old ] ) ) {
				continue;
			}
			$new = self::legacy_target( $old, $q );
			if ( $new && isset( $routes[ $new ] ) ) {
				$aliases[ $old ] = $new;
			} else {
				self::$retired[ $old ] = $q;
			}
		}
		foreach ( $aliases as $old => $target ) {
			$new = self::legacy_target( $target, $previous[ $target ] ?? [] );
			if ( $new && isset( $routes[ $new ] ) ) {
				$aliases[ $old ] = $new;
			} elseif ( isset( self::$retired[ $target ] ) ) {
				unset( $aliases[ $old ] );
			}
		}
		foreach (
			[ 'lo-gan-mb' => 'lo-gan', 'thong-ke-giai-dac-biet-xsmb' => 'giai-dac-biet', 'thong-ke-tan-suat-lo-to-xo-so-mien-bac-xsmb' => 'tan-suat', 'thong-ke-dau-duoi-lo-to-mien-bac-xsmb' => 'dau-duoi', 'thong-ke-dau-duoi-dac-biet-xo-so-mien-bac-xsmb' => 'dau-duoi-dac-biet' ] as $old => $type
		) {
			$aliases[ $old ] = 'thong-ke/' . $type . '-mien-bac';
		}
		$aliases['tra-cuu-so'] = 'thong-ke/tra-cuu-so';
		$aliases['thong-ke-cau'] = 'thong-ke/cau';
		foreach ( generate_xoso_cau_tool_types() as $key => $cfg ) {
			$aliases[ trim( $cfg['path'], '/' ) ] = 'thong-ke/' . $key;
			$aliases[ 'thong-ke-cau-' . preg_replace( '/^cau-/', '', $key ) ] = 'thong-ke/' . $key;
		}
		foreach ( array_keys( $routes ) as $path ) {
			unset( $aliases[ $path ] );
		}
	}

	public static function legacy_target( $path, $q = [] ) {
		if ( $path === 'tra-cuu-so' ) {
			return 'thong-ke/tra-cuu-so';
		}
		if ( $path === 'thong-ke-cau' ) {
			return 'thong-ke/cau';
		}
		foreach ( generate_xoso_cau_tool_types() as $key => $cfg ) {
			if ( in_array( $path, [ $cfg['path'], 'thong-ke-cau-' . preg_replace( '/^cau-/', '', $key ) ], true ) ) {
				return 'thong-ke/' . $key;
			}
		}
		$type = $q['xoso_stats'] ?? '';
		$scope = self::scope( $q['xu_scope'] ?? '' );
		if ( ( $q['xu_directory'] ?? '' ) === 'numbers' ) {
			return 'thong-ke/tra-cuu-so';
		}
		if ( $type === 'de-ve' ) {
			return '';
		}
		if ( in_array( $type, [ 'lo-cam', 'chan-le' ], true ) ) {
			return '';
		}
		if ( $type && $scope ) {
			$slug = self::type( $type );
			if ( isset( self::types()[ $slug ] ) ) {
				return 'thong-ke/' . $slug . '-' . $scope
					. ( ! empty( $q['xu_period'] ) ? '-' . $q['xu_period'] . '-ky' : '' );
			}
		}
		if ( Xoso_URLs::product_slug( $type ) ) {
			return 'thong-ke/tan-suat-' . Xoso_URLs::product_slug( $type );
		}
		if ( in_array( $q['xu_directory'] ?? '', [ 'stats-lo-cam', 'stats-chan-le' ], true ) ) {
			return '';
		}
		if ( strpos( $q['xu_directory'] ?? '', 'stats-' ) === 0 ) {
			$slug = self::type( substr( $q['xu_directory'], 6 ) );
			if ( isset( self::types()[ $slug ] ) ) {
				return 'thong-ke/' . $slug;
			}
		}
		return '';
	}

	public static function current_scope() {
		$route = (string) get_query_var( 'xs40_scope' );
		if ( isset( self::scopes()[ $route ] ) ) {
			return $route;
		}
		if ( in_array( get_query_var( 'xs40_kind' ), [ 'tool', 'cau' ], true ) ) {
			return self::scope( generate_xoso_scalar_input( $_POST['tinh'] ?? 'mien-bac' ) );
		}
		$candidate = get_query_var( 'xoso_province' )
			?: get_query_var( 'xu_scope' )
			?: get_query_var( 'xu_archive' )
			?: get_query_var( 'xoso_region' );
		return self::scope( $candidate );
	}

	public static function title() {
		$kind = get_query_var( 'xs40_kind' );
		$type = get_query_var( 'xs40_type' );
		$scope = get_query_var( 'xs40_scope' );
		if ( ! $kind ) {
			return '';
		}
		if ( $kind === 'hub' ) {
			return 'Thống kê xổ số';
		}
		if ( $kind === 'cau' ) {
			return generate_xoso_cau_tool_types()[ get_query_var( 'xoso_cau_tool' ) ]['label'] ?? 'Thống kê cầu';
		}
		$label = self::tools()[ $type ] ?? self::types()[ $type ]['label'] ?? self::products()[ $type ] ?? 'Thống kê';
		return $label . ( $scope ? ' — ' . ( self::scopes()[ $scope ]['label'] ?? Xoso_Master::label( $scope ) ) : '' );
	}

	public static function canonical_path( $path ) {
		if ( strpos( $path, 'thong-ke' ) !== 0 ) {
			return false;
		}
		static $paths;
		if ( ! isset( $paths ) ) {
			$paths = [ 'thong-ke' => true, 'thong-ke/cau' => true ];
			foreach ( self::types() as $type => $cfg ) {
				$paths[ 'thong-ke/' . $type ] = true;
				foreach ( self::scopes() as $scope => $st ) {
					$p = 'thong-ke/' . $type . '-' . $scope;
					$paths[ $p ] = true;
					if ( in_array(
						$type,
						[ 'lo-gan', 'tan-suat', 'tan-suat-cap', 'dau-duoi', 'lo-kep', 'lo-roi' ],
						true
					) ) {
						$paths[ $p . '-60-ky' ] = true;
					}
				}
			}
			foreach ( self::products() as $type => $label ) {
				$paths[ 'thong-ke/' . $type ] = true;
				foreach ( Xoso_URLs::products() as $scope => $key ) {
					$paths[ 'thong-ke/' . $type . '-' . $scope ] = true;
				}
			}
			foreach ( self::tools() as $type => $label ) {
				$paths[ 'thong-ke/' . $type ] = true;
			}
			foreach ( [ 'cau-bach-thu', 'cau-dac-biet', 'cau-lo-truot', 'cau-hai-nhay', 'cau-theo-thu' ] as $key ) {
				$paths[ 'thong-ke/' . $key ] = true;
			}
		}
		return isset( $paths[ $path ] );
	}

	public static function path_alias( $path ) {
		if ( strpos( $path, 'thong-ke' ) !== 0 && $path !== 'tra-cuu-so' ) {
			return $path;
		}
		if ( $path === 'tra-cuu-so' ) {
			return 'thong-ke/tra-cuu-so';
		}
		if ( $path === 'thong-ke-cau' ) {
			return 'thong-ke/cau';
		}
		foreach ( [ 'cau-bach-thu', 'cau-dac-biet', 'cau-lo-truot', 'cau-hai-nhay', 'cau-theo-thu' ] as $method ) {
			if ( in_array( $path, [ 'thong-ke-cau/' . $method, 'thong-ke-cau-' . substr( $method, 4 ) ], true ) ) {
				return 'thong-ke/' . $method;
			}
		}
		foreach ( [ 'lo-to' => 'tan-suat', 'lo-xien' => 'tan-suat-cap' ] as $old => $new ) {
			if ( strpos( $path, 'thong-ke/' . $old ) !== 0 && strpos( $path, 'thong-ke-' . $old ) !== 0 ) {
				continue;
			}
			if ( in_array( $path, [ 'thong-ke/' . $old, 'thong-ke-' . $old ], true ) ) {
				return 'thong-ke/' . $new;
			}
			foreach ( self::scopes() as $scope => $cfg ) {
				foreach ( array_unique( [ $scope, $scope === 'mien-bac' ? 'xsmb' : $scope ] ) as $token ) {
					foreach (
						[ 'thong-ke/' . $old . '-', 'thong-ke/' . $old . '/', 'thong-ke-' . $old . '/' ] as $prefix
					) {
						if ( $path === $prefix . $token ) {
							return 'thong-ke/' . $new . '-' . $scope;
						}
						if ( $path === $prefix . $token . '-60-ky' || $path === $prefix . $token . '/60-ky' ) {
							return 'thong-ke/' . $new . '-' . $scope . '-60-ky';
						}
					}
				}
			}
		}
		return $path;
	}

	public static function rewrite_links( $html ) {
		if ( ! is_string( $html ) ) {
			return $html;
		}
		$context = self::current_scope();
		$region = get_query_var( 'xoso_region' );
		$html = preg_replace_callback(
			'~<a\b([^>]*?)href=["\']([^"\']+)["\']([^>]*)>(.*?)</a>~is',
			static function ( $m ) use ( $context, $region ) {
				$href = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
				$host = wp_parse_url( $href, PHP_URL_HOST );
				if ( $host && $host !== wp_parse_url( Xoso_URLs::base(), PHP_URL_HOST ) ) {
					return $m[0];
				}
				$path = trim( (string) wp_parse_url( $href, PHP_URL_PATH ), '/' );
				$label = trim( wp_strip_all_tags( $m[4] ) );
				if ( $label === 'Thống kê nhanh' ) {
					return '<!--xs40-merged-link-->';
				}
				if ( $label === 'Lô xiên' ) {
					$m[4] = 'Cặp / nhóm cùng xuất hiện';
				}
				foreach ( array_unique( array_merge( array_keys( self::types() ), array_keys( Xoso_URLs::stats() ) ) ) as $oldType ) {
					foreach ( [ 'mien-nam' => 'xsmn', 'mien-trung' => 'xsmt' ] as $oldRegion => $section ) {
						if ( in_array(
							$path,
							[ 'thong-ke/' . $oldType . '-' . $oldRegion, 'thong-ke-' . $oldType . '/' . $oldRegion ],
							true
						) ) {
							$type = self::type( $oldType );
							return '<a href="'
								. esc_url( self::url( isset( self::types()[ $type ] ) ? $type : '' ) . '#' . $section )
								. '">Chọn đài ' . ( $section === 'xsmn' ? 'miền Nam' : 'miền Trung' ) . ' — ' . esc_html( $label )
								. '</a>';
						}
					}
				}
				$product = get_query_var( 'xs40_kind' ) === 'product'
					? get_query_var( 'xs40_scope' )
					: Xoso_URLs::product_slug( get_query_var( 'xoso_vietlott_game' ) );
				if ( isset( Xoso_URLs::products()[ $product ] ) ) {
					foreach ( self::products() as $type => $title ) {
						if ( $path === 'thong-ke/' . $type ) {
							return '<a' . $m[1] . 'href="' . esc_url( self::url( $type, $product ) ) . '"' . $m[3] . '>'
								. esc_html( $title ) . '</a>';
						}
					}
				}
				foreach ( self::types() as $type => $cfg ) {
					if ( $path === 'thong-ke/' . $type ) {
						$target = self::url( $type, $context );
						if ( ! $context && in_array( $region, [ 'xsmn', 'xsmt' ], true ) ) {
							$target .= '#' . $region;
						}
						return '<a' . $m[1] . 'href="' . esc_url( $target ) . '"' . $m[3] . '>' . $m[4] . '</a>';
					}
				}
				if (
					$path === 'thong-ke/cau'
						|| preg_match( '#^thong-ke/cau-(bach-thu|dac-biet|lo-truot|hai-nhay|theo-thu)$#D', $path )
				) {
					if ( $context ) {
						$card = strpos( $m[4], '<small' ) !== false;
						return '<form class="' . ( $card ? 'xp-s40-cau-card' : 'xp-s40-inline' ) . '" method="post" action="'
							. esc_url( Xoso_URLs::url( $path ) ) . '"><input type="hidden" name="tinh" value="'
							. esc_attr( $context ) . '"/><button type="submit">' . ( $card ? $m[4] : esc_html( $label ) )
							. '</button></form>';
					}
					if ( in_array( $region, [ 'xsmn', 'xsmt' ], true ) ) {
						return '<a href="' . esc_url( self::url() . '#' . $region ) . '" title="Chọn đài để xem">' . esc_html( $label ) . '</a>';
					}
				}
				foreach ( self::tools() as $type => $title ) {
					if ( $path === 'thong-ke/' . $type || $path === 'tra-cuu-so' ) {
						if ( $context ) {
							return xs40_tool_html( $type, $context, $label );
						}
						if ( in_array( $region, [ 'xsmn', 'xsmt' ], true ) ) {
							return '<a href="' . esc_url( self::url() . '#' . $region ) . '">Chọn đài để ' . esc_html( $label )
								. '</a>';
						}
					}
				}
				if ( in_array( $path, [ 'thong-ke/lo-cam', 'thong-ke/chan-le' ], true ) ) {
					return '<a href="' . esc_url( self::url( 'dau-duoi', $context ) ) . '">Đầu đuôi / câm / chẵn lẻ</a>';
				}
				foreach ( self::scopes() as $scope => $cfg ) {
					foreach ( [ 'lo-cam' => 'cam', 'chan-le' => 'chan-le' ] as $type => $anchor ) {
						if ( in_array( $path, [ 'thong-ke/' . $type . '-' . $scope, 'thong-ke-' . $type . '/' . $scope ], true ) ) {
							return '<a href="' . esc_url( self::url( 'dau-duoi', $scope ) . '#' . $anchor ) . '">'
								. esc_html( $anchor === 'cam' ? 'Câm đầu / đuôi' : 'Chẵn lẻ' ) . '</a>';
						}
					}
					foreach ( array_unique( [ $scope, $cfg['result'], $cfg['source'] ] ) as $token ) {
						if ( preg_match( '#^tra-cuu-so/' . preg_quote( $token, '#' ) . '(?:-|/)([0-9]{2})$#D', $path, $n ) ) {
							return xs40_tool_html( 'tra-cuu-so', $scope, $label, $n[1] );
						}
					}
				}
				return $m[0];
			},
			$html
		);
		return preg_replace( '~<li\b[^>]*>\s*<!--xs40-merged-link-->\s*</li>~is', '', $html );
	}

	public static function hooks() {
		add_action(
			'init',
			static function () {
				if ( get_option( 'xs40_sitemap_cache_version' ) !== self::VERSION && class_exists( 'RankMath\\Sitemap\\Cache' ) ) {
					\RankMath\Sitemap\Cache::invalidate_storage( 'page' );
					update_option( 'xs40_sitemap_cache_version', self::VERSION, false );
				}
			},
			115
		);
		add_filter( 'query_vars', static function ( $v ) {
			return array_merge( $v, [ 'xs40_kind', 'xs40_type', 'xs40_scope' ] );
		} );
		add_action( 'parse_request', [ __CLASS__, 'early' ], -2000 );
		add_filter(
			'template_include',
			static function ( $file ) {
				return get_query_var( 'xs40_kind' ) && get_query_var( 'xs40_kind' ) !== 'cau'
					? get_stylesheet_directory() . '/templates/statistics-40.php'
					: $file;
			},
			3000
		);
		foreach ( [ 'pre_get_document_title', 'rank_math/frontend/title', 'wpseo_title' ] as $hook ) {
			add_filter( $hook, static function ( $s ) { return self::title() ?: $s; }, 1100 );
		}
		add_action( 'template_redirect', [ __CLASS__, 'dispatch' ], -110 );
		add_action(
			'wp_enqueue_scripts',
			static function () {
				if (
					get_query_var( 'xs40_kind' )
						|| self::current_scope()
						|| in_array( get_query_var( 'xoso_region' ), [ 'xsmn', 'xsmt' ], true )
				) {
					wp_enqueue_style( 'xp-s40', get_stylesheet_directory_uri() . '/assets/css/statistics-40.css', [], null );
					wp_enqueue_script(
						'xp-s40',
						get_stylesheet_directory_uri() . '/assets/js/statistics-40.js',
						[],
						null,
						array( 'in_footer' => true, 'strategy' => 'defer' )
					);
				}
			},
			120
		);
		add_filter( 'rank_math/frontend/breadcrumb/items', [ __CLASS__, 'breadcrumbs' ], 1200 );
	}

	public static function breadcrumbs( $items = [] ) {
		if ( ! get_query_var( 'xs40_kind' ) ) {
			return $items;
		}
		$out = [ [ 'Trang chủ', Xoso_URLs::url() ], [ 'Thống kê', self::url() ] ];
		if ( get_query_var( 'xs40_kind' ) === 'cau' ) {
			$out[] = [ 'Thống kê cầu', Xoso_URLs::url( 'thong-ke/cau' ) ];
			$method = get_query_var( 'xoso_cau_tool' );
			if ( $method !== 'index' ) {
				$out[] = [ generate_xoso_cau_tool_types()[ $method ]['label'], Xoso_URLs::url( 'thong-ke/' . $method ) ];
			}
			return $out;
		}
		$type = get_query_var( 'xs40_type' );
		if ( $type ) {
			$out[] = [
				self::types()[ $type ]['label'] ?? self::products()[ $type ] ?? self::tools()[ $type ] ?? $type,
				self::url( $type )
			];
			$scope = get_query_var( 'xs40_scope' );
			if ( $scope ) {
				$out[] = [
					self::scopes()[ $scope ]['label'] ?? Xoso_Master::label( $scope ),
					self::url( $type, $scope )
				];
			}
		}
		return $out;
	}

	public static function early() {
		if ( is_admin() || wp_doing_ajax() || defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return;
		}
		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
		Xoso_URLs::registry();
		$lookupQuery = in_array( $path, [ 'tra-cuu-so', 'thong-ke/de-ve', 'thong-ke/tra-cuu-so' ], true )
			&& isset( $_GET['so'] )
			&& is_scalar( $_GET['so'] )
			&& preg_match( '/^[0-9]{2}$/D', (string) $_GET['so'] );
		if ( isset( Xoso_URLs::registry()[ $path ] ) && ! $lookupQuery ) {
			return;
		}
		$normalized = Xoso_URLs::normalize_path( $path );
		$old = $lookupQuery
			? [
				'xoso_stats' => 'de-ve',
				'xu_scope' => self::scope( is_scalar( $_GET['tinh'] ?? '' ) ? ( $_GET['tinh'] ?? '' ) : '' ),
				'xu_number' => (string) $_GET['so']
			]
			: ( self::$retired[ $path ] ?? self::$retired[ $normalized ] ?? null );
		foreach ( self::scopes() as $scope => $st ) {
			foreach (
				array_unique( [
					$scope,
					$st['source'],
					$st['result'],
					$scope === 'mien-bac' ? 'xsmb' : $scope
				] ) as $token
			) {
				if ( preg_match( '#^tra-cuu-so/' . preg_quote( $token, '#' ) . '(?:-|/)([0-9]{2})$#D', $path, $m ) ) {
					$old = [ 'xoso_stats' => 'de-ve', 'xu_scope' => $scope, 'xu_number' => $m[1] ];
				}
			}
		}
		if ( $old !== null ) {
			status_header( 410 );
			nocache_headers();
			$scope = self::scope( $old['xu_scope'] ?? '' );
			$number = (string) ( $old['xu_number'] ?? '00' );
			$type = self::type( $old['xoso_stats'] ?? '' );
			$message = 'URL cũ đã ngừng xuất bản. Không chuyển hướng tự động vì sẽ làm mất lựa chọn hoặc đổi ý nghĩa bảng.';
			$target = $type === 'tra-cuu-so'
				? self::url( 'tra-cuu-so' )
				: self::url( isset( self::types()[ $type ] ) ? $type : '' );
			$choice = '<input type="hidden" name="tinh" value="' . esc_attr( $scope ) . '"/>';
			if ( ! $scope ) {
				$choice = '<label>Chọn đài <select name="tinh" required><option value="">Chọn một đài, không gộp miền</option>';
				foreach ( self::scopes() as $s => $st ) {
					$choice .= '<option value="' . esc_attr( $s ) . '">' . esc_html( $st['label'] ) . '</option>';
				}
				$choice .= '</select></label>';
			}
			$html = '<p>' . esc_html( $message ) . '</p><form method="post" action="' . esc_url( $target ) . '">'
				. $choice . '<input type="hidden" name="so" value="' . esc_attr( $number )
				. '"/><input type="hidden" name="prize_mode" value="special"/><button type="submit">Mở lựa chọn tương ứng trong công cụ</button></form><p><a href="'
				. esc_url( self::url() ) . '">Chọn loại và đài thống kê</a></p>';
			wp_die( $html, 'URL thống kê cũ', [ 'response' => 410 ] );
		}
	}

	public static function dispatch() {
		if ( ! get_query_var( 'xs40_kind' ) ) {
			return;
		}
		$kind = get_query_var( 'xs40_kind' );
		$type = get_query_var( 'xs40_type' );
		$scope = get_query_var( 'xs40_scope' );
		if ( $kind === 'directory' && isset( $_POST['tinh'] ) ) {
			$selected = self::scope( generate_xoso_scalar_input( $_POST['tinh'] ) );
			if ( ! $selected || ! isset( self::types()[ $type ] ) ) {
				Xoso_URLs::fail( 404, 'Chọn đài hợp lệ' );
				return;
			}
			wp_safe_redirect( self::url( $type, $selected ), 307 );
			exit;
		}
		if ( $kind === 'traditional' ) {
			$chosen = isset( $_POST['tinh'] ) ? self::scope( generate_xoso_scalar_input( $_POST['tinh'] ) ) : $scope;
			$chosenType = isset( $_POST['loai'] )
				? self::type( sanitize_key( generate_xoso_scalar_input( $_POST['loai'] ) ) )
				: $type;
			if ( ! $chosen || ( ! isset( self::types()[ $chosenType ] ) && ! isset( self::tools()[ $chosenType ] ) ) ) {
				Xoso_URLs::fail( 404, 'Loại hoặc phạm vi thống kê không hợp lệ' );
				return;
			}
			$target = self::url( $chosenType, $chosen );
			if ( $chosen !== $scope || $chosenType !== $type ) {
				wp_safe_redirect( $target, 307, 'Statistics scope preserved' );
				exit;
			}
			$_POST['tinh'] = $scope;
		}
		if (
			$kind === 'product' && ( $_POST['product'] ?? $scope ) !== $scope
				|| $kind === 'product' && ( $_POST['product_type'] ?? $type ) !== $type
		) {
			$p = sanitize_key( generate_xoso_scalar_input( $_POST['product'] ?? $scope ) );
			$t = sanitize_key( generate_xoso_scalar_input( $_POST['product_type'] ?? $type ) );
			if ( ! isset( Xoso_URLs::products()[ $p ] ) || ! isset( self::products()[ $t ] ) ) {
				Xoso_URLs::fail( 404, 'Sản phẩm hoặc bảng không hợp lệ' );
				return;
			}
			wp_safe_redirect( self::url( $t, $p ), 307 );
			exit;
		}
		if ( $kind === 'cau' && get_query_var( 'xoso_cau_tool' ) !== 'index' ) {
			$s = self::scope( generate_xoso_scalar_input( $_POST['tinh'] ?? 'mien-bac' ) );
			if ( ! $s ) {
				Xoso_URLs::fail( 404, 'Đài không hợp lệ' );
				return;
			}
			$d = self::data( $s );
			if ( is_wp_error( $d ) || ! $d['items'] ) {
				Xoso_URLs::fail( 503, 'Chưa tải được kỳ hoàn tất cho phương pháp' );
				return;
			}
		}
		if ( in_array( $kind, [ 'traditional', 'product', 'tool' ], true ) ) {
			$selected = $kind === 'tool'
				? self::scope( generate_xoso_scalar_input( $_POST['tinh'] ?? 'mien-bac' ) )
				: $scope;
			if ( ! $selected && $kind !== 'product' ) {
				Xoso_URLs::fail( 404, 'Đài không hợp lệ' );
				return;
			}
			$data = self::data( $selected, $kind === 'product' );
			if ( is_wp_error( $data ) ) {
				Xoso_URLs::fail( 503, $data->get_error_message() );
				return;
			}
			if ( ! $data['items'] ) {
				Xoso_URLs::fail( 503, 'Chưa có kỳ hoàn tất hợp lệ cho phạm vi này' );
				return;
			}
			if ( $type === 'so-sanh-dai' ) {
				$b = self::scope( generate_xoso_scalar_input( $_POST['tinh_b'] ?? 'vinh-long' ) );
				if ( ! $b ) {
					Xoso_URLs::fail( 404, 'Đài B không hợp lệ' );
					return;
				}
				$other = self::data( $b );
				if ( is_wp_error( $other ) || ! $other['items'] ) {
					Xoso_URLs::fail( 503, 'Nguồn đài B chưa sẵn sàng' );
					return;
				}
			}
		}
	}

	public static function data( $scope, $product = false ) {
		static $memo = [];
		$key = ( $product ? 'p:' : 's:' ) . $scope;
		if ( isset( $memo[ $key ] ) ) {
			return $memo[ $key ];
		}
		if ( $product ) {
			$source = Xoso_URLs::products()[ $scope ] ?? '';
			if ( ! $source ) {
				return new WP_Error( 'invalid_product', 'Sản phẩm không được hỗ trợ.' );
			}
		} else {
			$cfg = self::scopes()[ $scope ] ?? null;
			if ( ! $cfg ) {
				return new WP_Error( 'invalid_scope', 'Chọn miền Bắc hoặc một đài trong registry.' );
			}
			$source = $cfg['source'];
		}
		$raw = ( ! $product && $scope === 'mien-bac' )
			? generate_xoso_get_region_archive( 'xsmb' )
			: generate_xoso_get_province_archive( $source );
		if ( is_wp_error( $raw ) ) {
			return $memo[ $key ] = $raw;
		}
		$items = $raw['data']['items'] ?? [];
		$version = hash( 'sha256', wp_json_encode( $items ) );
		$cache = 'xs40_norm_'
			. hash( 'sha256', self::VERSION . $key . $version . generate_xoso_live_clock()->format( 'Y-m-d' ) );
		$normal = get_transient( $cache );
		if ( ! is_array( $normal ) ) {
			$normal = Xoso_Statistics_Engine::normalize(
				$items,
				$product ? $scope : false,
				$scope === 'mien-bac',
				generate_xoso_live_clock()->format( 'Y-m-d' )
			);
			set_transient( $cache, $normal, 30 * MINUTE_IN_SECONDS );
		}
		$normal['version'] = $version;
		$normal['stale'] = ! empty( $raw['stale'] );
		$normal['partial'] = ! empty( $raw['partial_failure'] );
		$normal['source'] = $source;
		$normal['updated_at'] = $raw['data']['updated_at'] ?? '';
		$normal['fetched_at'] = $raw['fetched_at'] ?? '';
		return $memo[ $key ] = $normal;
	}
}
require_once __DIR__ . '/statistics-ui.php';
Xoso_Statistics40::hooks();
