<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_stats_types() {
	return array(
		'gan-dac-biet' => array(
			'label' => 'Gan giải đặc biệt',
			'path' => 'thong-ke/gan-giai-dac-biet',
			'filter' => 'draws'
		),
		'dac-biet' => array( 'label' => 'Thống kê giải đặc biệt', 'path' => 'thong-ke/dac-biet', 'filter' => 'year' ),
		'de-ve' => array(
			'label' => 'Tra cứu số',
			'path' => 'thong-ke/de-ve',
			'filter' => 'draws',
			'number' => true,
			'default_period' => 365,
			'periods' => array( 30, 60, 90, 180, 365 )
		),
		'giai-nhat' => array( 'label' => 'Thống kê giải nhất', 'path' => 'thong-ke/giai-nhat', 'filter' => 'year' ),
		'lo-gan' => array( 'label' => 'Thống kê lô gan', 'path' => 'thong-ke/lo-gan', 'filter' => 'draws' ),
		'tan-suat-lo-to' => array(
			'label' => 'Tần suất lô tô',
			'path' => 'thong-ke/tan-suat-lo-to',
			'filter' => 'draws'
		),
		'tan-suat-cap-lo-to' => array(
			'label' => 'Tần suất cặp lô tô',
			'path' => 'thong-ke/tan-suat-cap-lo-to',
			'filter' => 'draws'
		),
		'dau-duoi-lo-to' => array(
			'label' => 'Đầu đuôi lô tô',
			'path' => 'thong-ke/dau-duoi-lo-to',
			'filter' => 'draws'
		),
		'dau-duoi-dac-biet' => array(
			'label' => 'Đầu đuôi đặc biệt',
			'path' => 'thong-ke/dau-duoi-dac-biet',
			'filter' => 'year'
		),
		'nhanh' => array( 'label' => 'Thống kê nhanh', 'path' => 'thong-ke/nhanh', 'filter' => 'draws' ),
		'tong-dac-biet' => array( 'label' => 'Tổng đặc biệt', 'path' => 'thong-ke/tong-dac-biet', 'filter' => 'year' ),
		'lo-cam' => array( 'label' => 'Thống kê lô câm', 'path' => 'thong-ke/lo-cam', 'filter' => 'draws' ),
		'lo-roi' => array( 'label' => 'Thống kê lô rơi', 'path' => 'thong-ke/lo-roi', 'filter' => 'draws' ),
		'lo-xien' => array( 'label' => 'Thống kê lô xiên', 'path' => 'thong-ke/lo-xien', 'filter' => 'draws' ),
		'lo-kep' => array( 'label' => 'Thống kê lô kép', 'path' => 'thong-ke/lo-kep', 'filter' => 'draws' ),
		'mega645' => array(
			'label' => 'Thống kê Mega 6/45',
			'path' => 'thong-ke/mega-6-45',
			'filter' => 'year',
			'scope' => false
		),
		'power655' => array(
			'label' => 'Thống kê Power 6/55',
			'path' => 'thong-ke/power-6-55',
			'filter' => 'year',
			'scope' => false
		),
	);
}

function generate_xoso_register_stats_routes() {
	$parent = generate_xoso_pillar_page( 'thong-ke' );
	if ( ! $parent ) {
		return;
	}
	foreach ( generate_xoso_stats_types() as $key => $config ) {
		add_rewrite_rule(
			'^' . preg_quote( trim( $config['path'], '/' ), '#' ) . '/?$',
			'index.php?page_id=' . (int) $parent->ID . '&xoso_stats=' . $key,
			'top'
		);
	}
}
add_action( 'init', 'generate_xoso_register_stats_routes', 20 );

function generate_xoso_register_stats_query_var( $vars ) {
	$vars[] = 'xoso_stats';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_stats_query_var' );

function generate_xoso_maybe_flush_stats_routes() {
	if ( '2' === get_option( 'generate_xoso_stats_route_schema' ) ) {
		return;
	}
	update_option( 'generate_xoso_stats_route_schema', '2', false );
	update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
}
add_action( 'init', 'generate_xoso_maybe_flush_stats_routes', 99 );

function generate_xoso_current_stats_key() {
	$route = sanitize_key( get_query_var( 'xoso_stats' ) );
	if ( $route && isset( generate_xoso_stats_types()[ $route ] ) ) {
		return $route;
	}
	if ( ! is_page() ) {
		return '';
	}
	$path = trim( (string) get_page_uri( get_queried_object_id() ), '/' );
	if ( 'thong-ke' === $path ) {
		return 'dac-biet';
	}
	foreach ( generate_xoso_stats_types() as $key => $config ) {
		if ( $path === $config['path'] ) {
			return $key;
		}
	}
	return '';
}

function generate_xoso_disable_stats_canonical_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_stats' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_stats_canonical_redirect' );

function generate_xoso_stats_editorial_content_id( $post_id ) {
	$key = sanitize_key( get_query_var( 'xoso_stats' ) );
	if ( ! $key || ! isset( generate_xoso_stats_types()[ $key ] ) ) {
		return $post_id;
	}
	$page = generate_xoso_pillar_page( generate_xoso_stats_types()[ $key ]['path'] );
	return $page ? (int) $page->ID : $post_id;
}
add_filter( 'generate_xoso_editorial_content_id', 'generate_xoso_stats_editorial_content_id' );

function generate_xoso_redirect_stats_query_filters() {
	$key = generate_xoso_current_stats_key();
	if ( ! $key || 'GET' !== strtoupper( (string) ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) ) {
		return;
	}
	if ( array_intersect( array( 'tinh', 'nam', 'ky', 'loai', 'so' ), array_keys( $_GET ) ) ) {
		$config = generate_xoso_stats_types()[ $key ];
		wp_safe_redirect( home_url( '/' . trim( $config['path'], '/' ) . '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'generate_xoso_redirect_stats_query_filters', 2 );

function generate_xoso_enqueue_stats_assets() {
	if ( is_front_page() ) {
		return;
	}
	$is_province_logan = 'lo-gan' === sanitize_key( get_query_var( 'xoso_view' ) )
		&& sanitize_key( get_query_var( 'xoso_province' ) );
	$has_result_context = (
		function_exists( 'generate_xoso_current_region_archive_key' ) && generate_xoso_current_region_archive_key()
	)
		|| (
			function_exists( 'generate_xoso_current_weekday_archive_key' )
				&& generate_xoso_current_weekday_archive_key()
		);
	if ( ! generate_xoso_current_stats_key() && ! $is_province_logan && ! $has_result_context ) {
		return;
	}
	wp_enqueue_style(
		'xp-stats',
		get_stylesheet_directory_uri() . '/assets/css/xoso-stats.css',
		array( 'xp-layout' ),
		null
	);
	if ( generate_xoso_current_stats_key() ) {
		wp_enqueue_script(
			'xp-stats',
			get_stylesheet_directory_uri() . '/assets/js/xoso-stats.js',
			array(),
			null,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_stats_assets', 35 );

function generate_xoso_stats_scopes() {
	return Xoso_Statistics40::scopes();
}

function generate_xoso_stats_items( $payload ) {
	$items = array();
	foreach ( (array) ( $payload['items'] ?? array() ) as $item ) {
		if ( ! is_array( $item ) || empty( $item['d'] ) ) {
			continue;
		}
		$item['g'] = is_array( $item['g'] ?? null )
			? $item['g']
			: ( is_array( $item['pr'] ?? null ) ? $item['pr'] : array() );
		$items[] = $item;
	}
	usort( $items, static function ( $a, $b ) { return strcmp( (string) $b['d'], (string) $a['d'] ); } );
	return $items;
}

function generate_xoso_stats_archive( $type, $scope ) {
	if ( in_array( $type, array( 'mega645', 'power655' ), true ) ) {
		$result = generate_xoso_get_province_archive( $type );
		return is_wp_error( $result ) ? $result : $result['data'];
	}
	$public = Xoso_Statistics40::scope( $scope );
	if ( ! $public ) {
		return new WP_Error(
			'stats_scope',
			'Phạm vi thống kê phải là miền Bắc hoặc một đài; MN/MT là danh mục chọn đài.'
		);
	}
	$scope = Xoso_Statistics40::scopes()[ $public ]['source'];
	$result = $public === 'mien-bac'
		? generate_xoso_get_region_archive( 'xsmb' )
		: generate_xoso_get_province_archive( $scope );
	return is_wp_error( $result ) ? $result : $result['data'];
}

function generate_xoso_stats_years( $items ) {
	$years = array();
	foreach ( $items as $item ) {
		$year = substr( (string) ( $item['d'] ?? '' ), 0, 4 );
		if ( preg_match( '/^20\d{2}$/', $year ) ) {
			$years[ $year ] = (int) $year;
		}
	}
	rsort( $years, SORT_NUMERIC );
	return array_values( $years );
}

function generate_xoso_stats_loto( $item ) {
	return generate_xoso_collect_loto_numbers( $item['g'] ?? array() );
}

function generate_xoso_stats_prize_numbers( $item, $prize ) {
	$values = $item['g'][ $prize ] ?? array();
	if ( ! is_array( $values ) ) {
		$values = array( $values );
	}
	return array_values( array_filter(
		array_map( static function ( $number ) { return preg_replace( '/\D+/', '', (string) $number ); }, $values )
	) );
}

function generate_xoso_stats_number_html( $number, $date = '' ) {
	$number = preg_replace( '/\D+/', '', (string) $number );
	if ( '' === $number ) {
		return '<span class="xp-stats-empty-mark">—</span>';
	}
	$html = '<span class="xp-stats-num" data-full="' . esc_attr( $number ) . '" data-two="'
		. esc_attr( substr( $number, -2 ) ) . '" data-three="' . esc_attr( substr( $number, -3 ) ) . '">'
		. esc_html( $number ) . '</span>';
	if ( $date ) {
		$html .= '<small>' . esc_html( substr( generate_xoso_live_date( $date ), 0, 5 ) ) . '</small>';
	}
	return $html;
}

function generate_xoso_render_stats_mode_bar() {
	?>
	<div class="xp-stats-mode" role="group" aria-label="Kiểu hiển thị số">
		<button type="button" data-xoso-stat-digits="full" aria-pressed="true">Đầy đủ</button>
		<button type="button" data-xoso-stat-digits="two" aria-pressed="false">2 số</button>
		<button type="button" data-xoso-stat-digits="three" aria-pressed="false">3 số</button>
	</div>
	<?php
}

function generate_xoso_render_stats_prize_grid( $items, $prize, $scope ) {
	if ( 'mien-bac' === $scope ) {
		$grid = array();
		foreach ( $items as $item ) {
			if ( ! preg_match( '/^\d{4}-(\d{2})-(\d{2})$/', (string) $item['d'], $parts ) ) {
				continue;
			}
			$numbers = generate_xoso_stats_prize_numbers( $item, $prize );
			if ( $numbers ) {
				$grid[ (int) $parts[2] ][ (int) $parts[1] ] = $numbers[0];
			}
		}
		$months = array( 1 => 'T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12' );
		echo '<div class="xp-stats-excel"><table class="xp-stats-table xp-stats-table-year-grid"><thead><tr><th class="xp-is-sticky">Ngày</th>';
		foreach ( $months as $month ) {
			echo '<th>' . esc_html( $month ) . '</th>';
		}
		echo '</tr></thead><tbody>';
		for ( $day = 1; $day <= 31; ++$day ) {
			echo '<tr><th class="xp-is-sticky">' . esc_html( $day ) . '</th>';
			for ( $month = 1; $month <= 12; ++$month ) {
				echo '<td>' . generate_xoso_stats_number_html( $grid[ $day ][ $month ] ?? '' ) . '</td>';
			}
			echo '</tr>';
		}
		echo '</tbody></table></div>';
	} else {
		$cells = array();
		foreach ( $items as $item ) {
			$numbers = generate_xoso_stats_prize_numbers( $item, $prize );
			if ( $numbers ) {
				$cells[] = array( 'number' => $numbers[0], 'date' => $item['d'] );
			}
		}
		echo '<div class="xp-stats-excel"><table class="xp-stats-table xp-stats-table-province-grid"><tbody>';
		$columns = 8;
		$rows = max( 1, (int) ceil( count( $cells ) / $columns ) );
		for ( $row = 0; $row < $rows; ++$row ) {
			echo '<tr>';
			for ( $column = 0; $column < $columns; ++$column ) {
				$cell = $cells[ $row * $columns + $column ] ?? null;
				echo '<td>'
					. (
						$cell
							? generate_xoso_stats_number_html( $cell['number'], $cell['date'] )
							: '<span class="xp-stats-empty-mark">—</span>'
					) . '</td>';
			}
			echo '</tr>';
		}
		echo '</tbody></table></div>';
	}
	generate_xoso_render_stats_mode_bar();
}

function generate_xoso_render_stats_result_book( $items ) {
	$has_g8 = false;
	foreach ( $items as $item ) {
		if ( ! empty( $item['g']['g8'] ) ) {
			$has_g8 = true;
			break;
		}
	}
	$prizes = array(
		'db' => 'ĐB',
		'g1' => 'G1',
		'g2' => 'G2',
		'g3' => 'G3',
		'g4' => 'G4',
		'g5' => 'G5',
		'g6' => 'G6',
		'g7' => 'G7'
	);
	if ( $has_g8 ) {
		$prizes['g8'] = 'G8';
	}
	echo '<div class="xp-stats-excel xp-result-book-excel"><table class="xp-stats-table xp-result-book-table"><thead><tr><th class="xp-is-sticky">Giải</th>';
	foreach ( $items as $item ) {
		$weekday = generate_xoso_live_weekday( $item['d'] );
		echo '<th><strong>' . esc_html( substr( generate_xoso_live_date( $item['d'] ), 0, 5 ) ) . '</strong><small>'
			. esc_html( $weekday['label'] ) . '</small></th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $prizes as $prize => $label ) {
		echo '<tr><th class="xp-is-sticky">' . xoso_pro_prize_label_html( $prize ) . '</th>';
		foreach ( $items as $item ) {
			echo '<td><div class="xp-result-book-stack">';
			$numbers = generate_xoso_stats_prize_numbers( $item, $prize );
			if ( ! $numbers ) {
				echo '<span class="xp-stats-empty-mark">—</span>';
			}
			foreach ( $numbers as $number ) {
				echo generate_xoso_stats_number_html( $number );
			}
			echo '</div></td>';
		}
		echo '</tr>';
	}
	echo '</tbody></table></div>';
	generate_xoso_render_stats_mode_bar();
}

function generate_xoso_stats_frequency( $items ) {
	$rows = array();
	for ( $n = 0; $n < 100; ++$n ) {
		$key = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
		$rows[ $key ] = array( 'Số' => $key, 'Số lần' => 0, 'Gan hiện tại' => count( $items ), 'Về gần nhất' => '—' );
	}
	foreach ( array_values( $items ) as $index => $item ) {
		foreach ( generate_xoso_stats_loto( $item ) as $number ) {
			++$rows[ $number ]['Số lần'];
			if ( '—' === $rows[ $number ]['Về gần nhất'] ) {
				$rows[ $number ]['Về gần nhất'] = generate_xoso_live_date( $item['d'] );
				$rows[ $number ]['Gan hiện tại'] = $index;
			}
		}
	}
	return array_values( $rows );
}

function generate_xoso_stats_item_prize_groups( $item ) {
	if ( ! is_array( $item ) ) {
		return array();
	}
	if ( isset( $item['g'] ) && is_array( $item['g'] ) ) {
		return $item['g'];
	}
	if ( isset( $item['pr'] ) && is_array( $item['pr'] ) ) {
		return $item['pr'];
	}
	if ( isset( $item['ps'] ) && is_array( $item['ps'] ) ) {
		$combined = array();
		foreach ( $item['ps'] as $province ) {
			if ( empty( $province['g'] ) || ! is_array( $province['g'] ) ) {
				continue;
			}
			foreach ( $province['g'] as $prize => $numbers ) {
				if ( ! is_array( $numbers ) ) {
					continue;
				}
				$combined[ $prize ] = array_values( array_merge(
					$combined[ $prize ] ?? array(),
					array_filter( array_map(
						static function ( $number ) { return preg_replace( '/\D+/', '', (string) $number ); },
						$numbers
					) )
				) );
			}
		}
		return $combined;
	}
	return array();
}

function generate_xoso_stats_recent_draws( $items, $limit = 30 ) {
	$normalized = array();
	foreach ( (array) $items as $item ) {
		if ( ! is_array( $item ) || empty( $item['d'] ) ) {
			continue;
		}
		$normalized[] = array( 'd' => (string) $item['d'], 'g' => generate_xoso_stats_item_prize_groups( $item ), );
	}
	usort( $normalized, static function ( $a, $b ) { return strcmp( (string) $b['d'], (string) $a['d'] ); } );
	return array_slice( $normalized, 0, max( 1, absint( $limit ) ) );
}

function generate_xoso_stats_loto_frequency_rows( $items, $limit = 30 ) {
	$recent = generate_xoso_stats_recent_draws( $items, $limit );
	$rows = array();
	foreach ( range( 0, 99 ) as $number ) {
		$key = str_pad( (string) $number, 2, '0', STR_PAD_LEFT );
		$rows[ $key ] = array(
			'Số' => $key,
			'Số lần' => 0,
			'Gan' => count( $recent ),
			'Về gần nhất' => 'Chưa về trong 30 kỳ',
		);
	}
	foreach ( $recent as $index => $item ) {
		foreach ( generate_xoso_collect_loto_numbers( $item['g'] ?? array() ) as $number ) {
			if ( ! isset( $rows[ $number ] ) ) {
				continue;
			}
			++$rows[ $number ]['Số lần'];
			if ( count( $recent ) === $rows[ $number ]['Gan'] ) {
				$rows[ $number ]['Gan'] = $index;
				$rows[ $number ]['Về gần nhất'] = generate_xoso_live_date( $item['d'] );
			}
		}
	}
	return array_values( $rows );
}

function generate_xoso_stats_loto_extreme_rows( $items, $limit = 30, $direction = 'most', $row_limit = 10 ) {
	$rows = generate_xoso_stats_loto_frequency_rows( $items, $limit );
	usort( $rows, static function ( $a, $b ) use ( $direction ) {
		$count_compare = 'least' === $direction ? $a['Số lần'] <=> $b['Số lần'] : $b['Số lần'] <=> $a['Số lần'];
		if ( 0 !== $count_compare ) {
			return $count_compare;
		}
		$gap_compare = 'least' === $direction ? $b['Gan'] <=> $a['Gan'] : $a['Gan'] <=> $b['Gan'];
		return 0 !== $gap_compare ? $gap_compare : strcmp( $a['Số'], $b['Số'] );
	} );
	return array_slice( $rows, 0, max( 1, absint( $row_limit ) ) );
}

function generate_xoso_stats_loto_gap_rows( $items, $limit = 30 ) {
	$rows = generate_xoso_stats_loto_frequency_rows( $items, $limit );
	usort( $rows, static function ( $a, $b ) {
		$gap_compare = $b['Gan'] <=> $a['Gan'];
		if ( 0 !== $gap_compare ) {
			return $gap_compare;
		}
		$count_compare = $a['Số lần'] <=> $b['Số lần'];
		return 0 !== $count_compare ? $count_compare : strcmp( $a['Số'], $b['Số'] );
	} );
	return array_slice( $rows, 0, 10 );
}

function generate_xoso_stats_digit_rows( $items, $limit = 30, $mode = 'head' ) {
	$recent = generate_xoso_stats_recent_draws( $items, $limit );
	$counts = array();
	for ( $digit = 0; $digit < 10; ++$digit ) {
		$counts[ $digit ] = array( 'Số' => (string) $digit, 'Số lần' => 0 );
	}
	foreach ( $recent as $item ) {
		foreach ( generate_xoso_collect_loto_numbers( $item['g'] ?? array() ) as $number ) {
			$digit = 'tail' === $mode ? substr( $number, -1 ) : substr( $number, 0, 1 );
			if ( isset( $counts[ (int) $digit ] ) ) {
				++$counts[ (int) $digit ]['Số lần'];
			}
		}
	}
	return array_values( $counts );
}

function generate_xoso_stats_special_prize_rows( $items, $limit = 30 ) {
	$recent = generate_xoso_stats_recent_draws( $items, $limit );
	$rows = array();
	foreach ( $recent as $item ) {
		$prize_group = isset( $item['g']['db'] ) && is_array( $item['g']['db'] )
			? $item['g']['db']
			: ( isset( $item['pr']['db'] ) && is_array( $item['pr']['db'] ) ? $item['pr']['db'] : array() );
		$number = isset( $prize_group[0] ) ? preg_replace( '/\D+/', '', (string) $prize_group[0] ) : '';
		if ( '' === $number ) {
			continue;
		}
		$rows[] = array(
			'Ngày' => generate_xoso_live_date( $item['d'] ),
			'Ngày ISO' => (string) $item['d'],
			'ĐB' => $number
		);
	}
	return $rows;
}

function generate_xoso_stats_recent_calendar_days( $items, $days = 30 ) {
	$recent = generate_xoso_stats_recent_draws( $items, max( 1, count( (array) $items ) ) );
	if ( ! $recent ) {
		return array();
	}
	$timezone = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
	$newest = DateTimeImmutable::createFromFormat( '!Y-m-d', $recent[0]['d'], $timezone );
	if ( ! $newest ) {
		return array_slice( $recent, 0, max( 1, absint( $days ) ) );
	}
	$cutoff = $newest->modify( '-' . max( 0, absint( $days ) - 1 ) . ' days' )->format( 'Y-m-d' );
	return array_values( array_filter(
		$recent,
		static function ( $item ) use ( $cutoff ) { return (string) $item['d'] >= $cutoff; }
	) );
}

function generate_xoso_stats_context_weekday_key() {
	$weekday = sanitize_key( get_query_var( 'xoso_weekday' ) );
	if ( ! $weekday && function_exists( 'generate_xoso_current_weekday_archive_key' ) ) {
		$weekday = generate_xoso_current_weekday_archive_key();
	}
	return $weekday;
}

function generate_xoso_stats_context_items( $items ) {
	$weekday = generate_xoso_stats_context_weekday_key();
	$weekday_number = function_exists( 'generate_xoso_region_weekday_number' )
		? generate_xoso_region_weekday_number( $weekday )
		: 0;
	if ( ! $weekday_number ) {
		return $items;
	}
	$timezone = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
	return array_values( array_filter(
		(array) $items,
		static function ( $item ) use ( $weekday_number, $timezone ) {
			$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) ( $item['d'] ?? '' ), $timezone );
			return $date && (int) $date->format( 'N' ) === $weekday_number;
		}
	) );
}

function generate_xoso_result_stats_title( $region ) {
	$weekday_key = generate_xoso_stats_context_weekday_key();
	$weekday_label = '';
	if ( $weekday_key && function_exists( 'generate_xoso_weekday_label' ) ) {
		$weekday_label = generate_xoso_weekday_label( $weekday_key );
	}
	if ( ! $weekday_label && $weekday_key && function_exists( 'generate_xoso_weekday_archive_configs' ) ) {
		$configs = generate_xoso_weekday_archive_configs();
		if ( isset( $configs[ $weekday_key ]['label'] ) ) {
			$weekday_label = $configs[ $weekday_key ]['label'];
		}
	}
	$base = array(
		'mb' => 'Thống kê XSMB 30 lần quay',
		'mn' => 'Thống kê xổ số Miền Nam 30 lần quay',
		'mt' => 'Thống kê xổ số Miền Trung 30 lần quay',
	);
	return ( $base[ $region ] ?? 'Thống kê nhanh 30 lần quay' ) . ( $weekday_label ? ' ' . $weekday_label : '' );
}

function generate_xoso_province_stats_title( $label ) {
	return 'Thống kê giải đặc biệt ' . trim( $label ) . ' trong 30 kỳ quay';
}

function generate_xoso_render_result_stats_matrix( $heading, $rows, $value_key, $meta_key, $meta_suffix = 'lần' ) {
	$rows = array_slice( array_values( (array) $rows ), 0, 10 );
	?>
	<section class="xp-stats-sheet xp-stats-sheet-matrix">
		<h3><?php echo esc_html( $heading ); ?></h3>
		<div class="xp-stats-excel"><table class="xp-stats-table xp-stats-matrix-table">
			<caption class="screen-reader-text"><?php echo esc_html( $heading ); ?></caption>
			<tbody>
			<?php for ( $matrix_row = 0; $matrix_row < 2; ++$matrix_row ) : ?>
				<tr>
				<?php for ( $column = 0; $column < 5; ++$column ) : ?>
					<?php $item = $rows[ $matrix_row * 5 + $column ] ?? array(); ?>
					<td>
					<?php if ( $item ) : ?>
						<span class="xp-stats-matrix-value"<?php echo ! empty( $item['Về gần nhất'] ) ? ' title="' . esc_attr( 'Về gần nhất: ' . $item['Về gần nhất'] ) . '"' : ''; ?>><strong><?php echo esc_html( $item[ $value_key ] ?? '—' ); ?></strong><small><?php echo esc_html( ( $item[ $meta_key ] ?? 0 ) . ' ' . $meta_suffix ); ?></small></span>
					<?php else : ?><span class="xp-stats-empty-mark">—</span><?php endif; ?>
					</td>
				<?php endfor; ?>
				</tr>
			<?php endfor; ?>
			</tbody>
		</table></div>
	</section>
	<?php
}

function generate_xoso_render_special_prize_matrix( $heading, $rows ) {
	$rows = array_slice( array_values( (array) $rows ), 0, 30 );
	?>
	<section class="xp-stats-sheet xp-stats-sheet-special">
		<h3><?php echo esc_html( $heading ); ?></h3>
		<div class="xp-stats-excel"><table class="xp-stats-table xp-stats-special-table">
			<caption class="screen-reader-text"><?php echo esc_html( $heading ); ?></caption>
			<tbody>
			<?php for ( $matrix_row = 0; $matrix_row < 6; ++$matrix_row ) : ?>
				<tr>
				<?php for ( $column = 0; $column < 5; ++$column ) : ?>
					<?php $item = $rows[ $matrix_row * 5 + $column ] ?? array(); ?>
					<td>
					<?php if ( $item ) : ?>
						<span class="xp-stats-special-value"><strong><?php echo esc_html( $item['ĐB'] ?? '—' ); ?></strong><small><?php echo esc_html( $item['Ngày'] ?? '' ); ?></small></span>
					<?php else : ?><span class="xp-stats-empty-mark">—</span><?php endif; ?>
					</td>
				<?php endfor; ?>
				</tr>
			<?php endfor; ?>
			</tbody>
		</table></div>
	</section>
	<?php
}

function generate_xoso_render_north_special_weekday_table( $heading, $rows ) {
	$labels = array( 1 => 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'CN' );
	$timezone = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
	$weeks = array();
	foreach ( array_values( (array) $rows ) as $item ) {
		$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) ( $item['Ngày ISO'] ?? '' ), $timezone );
		if ( ! $date ) {
			continue;
		}
		$weekday = (int) $date->format( 'N' );
		$week_key = $date->format( 'o-W' );
		if ( ! isset( $weeks[ $week_key ] ) ) {
			$weeks[ $week_key ] = array(
				'sort' => $date->modify( '-' . ( $weekday - 1 ) . ' days' )->format( 'Y-m-d' ),
				'days' => array()
			);
		}
		$weeks[ $week_key ]['days'][ $weekday ] = $item;
	}
	uasort( $weeks, static function ( $a, $b ) { return strcmp( $b['sort'], $a['sort'] ); } );
	?>
	<section class="xp-stats-sheet xp-stats-sheet-special xp-stats-sheet-north-special">
		<h3><?php echo esc_html( $heading ); ?></h3>
		<div class="xp-stats-excel"><table class="xp-stats-table xp-stats-north-special-table">
			<caption class="screen-reader-text"><?php echo esc_html( $heading ); ?></caption>
			<thead><tr><?php foreach ( $labels as $label ) : ?><th scope="col"><?php echo esc_html( $label ); ?></th><?php endforeach; ?></tr></thead>
			<tbody>
			<?php foreach ( $weeks as $week ) : ?>
				<tr>
				<?php foreach ( array_keys( $labels ) as $weekday ) : ?>
					<?php $item = $week['days'][ $weekday ] ?? array(); ?>
					<td>
					<?php if ( $item ) : ?>
						<span class="xp-stats-special-value"><strong><?php echo esc_html( $item['ĐB'] ?? '—' ); ?></strong><small><?php echo esc_html( $item['Ngày'] ?? '' ); ?></small></span>
					<?php else : ?><span class="xp-stats-empty-mark">—</span><?php endif; ?>
					</td>
				<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table></div>
	</section>
	<?php
}

function generate_xoso_latest_result_prediction( $region ) {
	static $cache = array();
	$region = sanitize_key( $region );
	if ( isset( $cache[ $region ] ) ) {
		return $cache[ $region ];
	}
	$slug = 'mb' === $region ? 'du-doan-xsmb' : ( 'mn' === $region ? 'du-doan-xsmn' : 'du-doan-xsmt' );
	$category = get_category_by_slug( $slug );
	$post = null;
	if ( $category ) {
		$posts = get_posts( array(
			'posts_per_page' => 1,
			'cat' => (int) $category->term_id,
			'post_status' => 'publish',
			'orderby' => 'date',
			'order' => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows' => true,
		) );
		$post = $posts[0] ?? null;
	}
	$cache[ $region ] = array( 'post' => $post, 'slug' => $slug );
	return $cache[ $region ];
}

function generate_xoso_render_result_prediction( $region ) {
	$prediction = generate_xoso_latest_result_prediction( $region );
	$post = $prediction['post'];
	$region_name = array( 'mb' => 'miền Bắc', 'mn' => 'miền Nam', 'mt' => 'miền Trung' )[ $region ] ?? '';
	$title = 'Dự đoán xổ số ' . $region_name . ' hôm nay';
	$url = $post ? get_permalink( $post ) : generate_xoso_category_link( $prediction['slug'] );
	$link_label = $post ? get_the_title( $post ) : $title;
	$excerpt = $post ? get_the_excerpt( $post ) : 'Xem phân tích và các bộ số tham khảo mới nhất cho kỳ quay hôm nay.';
	if ( $post && ! trim( wp_strip_all_tags( $excerpt ) ) ) {
		$excerpt = get_post_field( 'post_content', $post->ID );
	}
	$excerpt = wp_trim_words( wp_strip_all_tags( $excerpt ), 22, '…' );
	$fallback_key = array( 'mb' => 'xsmb', 'mn' => 'xsmn', 'mt' => 'xsmt' )[ $region ] ?? 'xsmb';
	$fallback = get_stylesheet_directory_uri() . '/assets/img/du-doan-kqxs-' . $fallback_key . '.webp';
	?>
	<section class="xp-stats-sheet xp-stats-prediction">
		<h3><?php echo esc_html( $title ); ?></h3>
		<article class="xp-stats-post-card">
			<a class="xp-stats-post-thumb" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
				<?php if ( $post && has_post_thumbnail( $post ) ) : ?>
					<?php echo get_the_post_thumbnail( $post, 'thumbnail', array( 'class' => 'xp-stats-post-image', 'loading' => 'lazy', 'alt' => get_the_title( $post ) ) ); ?>
				<?php else : ?>
					<img class="xp-stats-post-image" src="<?php echo esc_url( $fallback ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" width="120" height="90">
				<?php endif; ?>
			</a>
			<div class="xp-stats-post-copy">
				<h4><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $link_label ); ?></a></h4>
				<p><?php echo esc_html( $excerpt ); ?></p>
				<div class="xp-stats-post-meta">
					<?php if ( $post ) : ?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y H:i', $post ) ); ?></time><?php endif; ?>
					<a href="<?php echo esc_url( $url ); ?>">Xem bài →</a>
				</div>
			</div>
		</article>
	</section>
	<?php
}

function generate_xoso_render_result_stats_block( $title, $items, $region ) {
	$items = generate_xoso_stats_context_items( $items );
	$recent = generate_xoso_stats_recent_draws( $items, 30 );
	if ( ! $recent ) {
		return;
	}
	$top = generate_xoso_stats_loto_extreme_rows( $recent, 30, 'most' );
	$least = generate_xoso_stats_loto_extreme_rows( $recent, 30, 'least' );
	$gap = generate_xoso_stats_loto_gap_rows( $recent, 30 );
	?>
	<div class="xp-stats-card xp-is-standalone xp-result-insights">
		<header><h2><?php echo esc_html( $title ); ?></h2><span>30 kỳ</span></header>
		<div class="xp-stats-sheets">
			<?php generate_xoso_render_result_stats_matrix( 'Bộ số ' . ( 'mb' === $region ? 'về' : 'xuất hiện' ) . ' nhiều nhất trong 30 lần quay', $top, 'Số', 'Số lần' ); ?>
			<?php generate_xoso_render_result_stats_matrix( 'Bộ số ' . ( 'mb' === $region ? 'về' : 'xuất hiện' ) . ' ít nhất trong 30 lần quay', $least, 'Số', 'Số lần' ); ?>
			<?php generate_xoso_render_result_stats_matrix( 'Bộ số lâu chưa về nhất (lô tô gan)', $gap, 'Số', 'Gan', 'kỳ' ); ?>
			<?php if ( 'mb' === $region ) : ?>
				<?php
				$calendar_days = generate_xoso_stats_recent_calendar_days( $items, 30 );
				$day_top = generate_xoso_stats_loto_extreme_rows( $calendar_days, count( $calendar_days ), 'most' );
				$weekday_key = generate_xoso_stats_context_weekday_key();
				$special_items = $weekday_key ? $recent : $calendar_days;
				$special_rows = generate_xoso_stats_special_prize_rows(
					$special_items,
					$weekday_key ? 30 : count( $special_items )
				);
				$newest_date = $special_items[0]['d'] ?? '';
				$oldest_date = $special_items ? $special_items[ count( $special_items ) - 1 ]['d'] : '';
				$weekday_label = $weekday_key && function_exists( 'generate_xoso_weekday_label' )
					? generate_xoso_weekday_label( $weekday_key )
					: '';
				$range_suffix = $weekday_key ? '30 kỳ' . ( $weekday_label ? ' ' . $weekday_label : '' ) : '30 ngày';
				$range_title = 'Thống kê giải đặc biệt từ ngày ' . generate_xoso_live_date( $oldest_date )
					. ' đến ngày ' . generate_xoso_live_date( $newest_date ) . ' (' . $range_suffix . ')';
				generate_xoso_render_result_stats_matrix(
					'Bộ số về nhiều nhất trong 30 ngày',
					$day_top,
					'Số',
					'Số lần'
				);
				if ( $weekday_key ) {
					generate_xoso_render_special_prize_matrix( $range_title, $special_rows );
				} else {
					generate_xoso_render_north_special_weekday_table( $range_title, $special_rows );
				}
				?>
			<?php else : ?>
				<?php generate_xoso_render_result_stats_matrix( 'Thống kê đầu số trong 30 lần quay', generate_xoso_stats_digit_rows( $recent, 30, 'head' ), 'Số', 'Số lần' ); ?>
				<?php generate_xoso_render_result_stats_matrix( 'Thống kê đuôi số trong 30 lần quay', generate_xoso_stats_digit_rows( $recent, 30, 'tail' ), 'Số', 'Số lần' ); ?>
			<?php endif; ?>
			<?php generate_xoso_render_result_prediction( $region ); ?>
		</div>
	</div>
	<?php
}

function generate_xoso_render_province_special_stats( $title, $items ) {
	$recent = generate_xoso_stats_recent_draws( $items, 30 );
	if ( ! $recent ) {
		return;
	}
	$rows = generate_xoso_stats_special_prize_rows( $recent, 30 );
	$newest_date = $recent[0]['d'] ?? '';
	$oldest_date = $recent[ count( $recent ) - 1 ]['d'] ?? '';
	$range_title = 'Từ ngày ' . generate_xoso_live_date( $oldest_date ) . ' đến ngày '
		. generate_xoso_live_date( $newest_date );
	?>
	<div class="xp-stats-card xp-is-standalone xp-province-special-stats">
		<header><h2><?php echo esc_html( $title ); ?></h2><span>30 kỳ</span></header>
		<div class="xp-stats-sheets">
			<?php generate_xoso_render_special_prize_matrix( $range_title, $rows ); ?>
		</div>
	</div>
	<?php
}

function generate_xoso_stats_pairs( $items ) {
	$pairs = array();
	foreach ( $items as $item ) {
		$numbers = array_values( array_unique( generate_xoso_stats_loto( $item ) ) );
		sort( $numbers );
		$count = count( $numbers );
		for ( $i = 0; $i < $count; ++$i ) {
			for ( $j = $i + 1; $j < $count; ++$j ) {
				$key = $numbers[ $i ] . ' - ' . $numbers[ $j ];
				if ( ! isset( $pairs[ $key ] ) ) {
					$pairs[ $key ] = array(
						'Cặp số' => $key,
						'Số kỳ cùng về' => 0,
						'Gần nhất' => generate_xoso_live_date( $item['d'] )
					);
				}
				++$pairs[ $key ]['Số kỳ cùng về'];
			}
		}
	}
	$rows = array_values( $pairs );
	usort( $rows, static function ( $a, $b ) { return $b['Số kỳ cùng về'] <=> $a['Số kỳ cùng về']; } );
	return array_slice( $rows, 0, 60 );
}

function generate_xoso_stats_table( $rows, $empty = 'Chưa có đủ dữ liệu cho lựa chọn này.' ) {
	if ( ! $rows ) {
		echo '<p class="xp-stats-empty">' . esc_html( $empty ) . '</p>';
		return;
	}
	$headings = array_keys( reset( $rows ) );
	echo '<div class="xp-stats-table-wrap"><table class="xp-stats-table"><thead><tr>';
	foreach ( $headings as $heading ) {
		echo '<th>' . esc_html( $heading ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $rows as $row ) {
		echo '<tr>';
		foreach ( $headings as $heading ) {
			$value = $row[ $heading ] ?? '';
			echo '<td>' . esc_html( is_array( $value ) ? implode( ', ', $value ) : (string) $value ) . '</td>';
		}
		echo '</tr>';
	}
	echo '</tbody></table></div>';
}

function generate_xoso_stats_normalize_special_number( $number ) {
	$number = trim( (string) $number );
	if ( ! preg_match( '/^\d{1,2}$/', $number ) || (int) $number > 99 ) {
		return '00';
	}
	return str_pad( (string) (int) $number, 2, '0', STR_PAD_LEFT );
}

function generate_xoso_stats_special_number_analysis( $items, $number ) {
	$number = generate_xoso_stats_normalize_special_number( $number );
	$rows = array();
	$transitions = array();
	$next_counts = array();
	$next_latest = array();
	$touch_counts = array_fill( 0, 10, 0 );
	$valid_draws = 0;
	$hits = 0;
	$current_gap = 0;
	$latest = 'Chưa về trong kỳ đã chọn';
	$found = false;
	$items = array_values( (array) $items );

	foreach ( $items as $index => $item ) {
		$numbers = generate_xoso_stats_prize_numbers( $item, 'db' );
		$prize = preg_replace( '/\D+/', '', (string) ( $numbers[0] ?? '' ) );
		if ( '' === $prize ) {
			continue;
		}

		++$valid_draws;
		$pair = substr( str_pad( $prize, 2, '0', STR_PAD_LEFT ), -2 );
		if ( $number !== $pair ) {
			if ( ! $found ) {
				++$current_gap;
			}
			continue;
		}

		++$hits;
		if ( ! $found ) {
			$latest = generate_xoso_live_date( $item['d'] );
			$found = true;
		}
		$weekday = generate_xoso_live_weekday( $item['d'] );
		$rows[] = array(
			'Lần' => $hits,
			'Ngày về' => generate_xoso_live_date( $item['d'] ),
			'Thứ' => $weekday['label'] ?? '—',
			'Giải đặc biệt' => $prize,
			'Đề' => $pair,
		);

		if ( 0 === $index || empty( $items[ $index - 1 ] ) ) {
			continue;
		}
		$next_item = $items[ $index - 1 ];
		$next_numbers = generate_xoso_stats_prize_numbers( $next_item, 'db' );
		$next_prize = preg_replace( '/\D+/', '', (string) ( $next_numbers[0] ?? '' ) );
		if ( '' === $next_prize ) {
			continue;
		}
		$next_pair = substr( str_pad( $next_prize, 2, '0', STR_PAD_LEFT ), -2 );
		$next_counts[ $next_pair ] = ( $next_counts[ $next_pair ] ?? 0 ) + 1;
		if ( empty( $next_latest[ $next_pair ] ) ) {
			$next_latest[ $next_pair ] = generate_xoso_live_date( $next_item['d'] );
		}
		foreach ( array_unique( array_map( 'intval', str_split( $next_pair ) ) ) as $touch ) {
			++$touch_counts[ $touch ];
		}
		$loto = array_values( array_unique( generate_xoso_stats_loto( $next_item ) ) );
		sort( $loto, SORT_STRING );
		$transitions[] = array(
			'Ngày đề về' => generate_xoso_live_date( $item['d'] ),
			'ĐB hôm đó' => $prize,
			'Ngày kỳ sau' => generate_xoso_live_date( $next_item['d'] ),
			'ĐB kỳ sau' => $next_prize,
			'Đề kỳ sau' => $next_pair,
			'Lô tô kỳ sau' => $loto ? implode( ', ', $loto ) : '—',
		);
	}

	$transition_count = count( $transitions );
	$next_frequency = array();
	foreach ( $next_counts as $next_pair => $count ) {
		$next_frequency[] = array(
			'2 số cuối ĐB kỳ sau' => $next_pair,
			'Số lần' => $count,
			'Tỷ lệ' => $transition_count ? number_format_i18n( ( $count / $transition_count ) * 100, 1 ) . '%' : '0%',
			'Gần nhất' => $next_latest[ $next_pair ] ?? '—',
		);
	}
	usort( $next_frequency, static function ( $a, $b ) {
		return $b['Số lần'] <=> $a['Số lần'] ?: strcmp( $a['2 số cuối ĐB kỳ sau'], $b['2 số cuối ĐB kỳ sau'] );
	} );

	$touch_rows = array();
	foreach ( $touch_counts as $touch => $count ) {
		$touch_rows[] = array(
			'Chạm' => $touch,
			'Số lần' => $count,
			'Tỷ lệ' => $transition_count ? number_format_i18n( ( $count / $transition_count ) * 100, 1 ) . '%' : '0%',
		);
	}

	return array(
		'number' => $number,
		'valid_draws' => $valid_draws,
		'hits' => $hits,
		'current_gap' => $current_gap,
		'latest' => $latest,
		'rate' => $valid_draws ? number_format_i18n( ( $hits / $valid_draws ) * 100, 1 ) . '%' : '0%',
		'rows' => $rows,
		'transition_count' => $transition_count,
		'next_frequency' => $next_frequency,
		'touch_rows' => $touch_rows,
		'transitions' => $transitions,
	);
}

function generate_xoso_render_special_number_stats( $items, $number ) {
	$analysis = generate_xoso_stats_special_number_analysis( $items, $number );
	?>
	<div class="xp-stats-number-panel">
		<dl class="xp-stats-number-summary">
			<div class="xp-is-number"><dt>Số đề</dt><dd><?php echo esc_html( $analysis['number'] ); ?></dd></div>
			<div><dt>Số lần về</dt><dd><?php echo esc_html( $analysis['hits'] . '/' . $analysis['valid_draws'] ); ?> <small>(<?php echo esc_html( $analysis['rate'] ); ?>)</small></dd></div>
			<div><dt>Gan hiện tại</dt><dd><?php echo esc_html( $analysis['current_gap'] ); ?> <small>kỳ</small></dd></div>
			<div><dt>Về gần nhất</dt><dd><?php echo esc_html( $analysis['latest'] ); ?></dd></div>
		</dl>
		<div class="xp-stats-number-grid">
			<section class="xp-stats-number-history" aria-labelledby="xp-stats-number-frequency-title">
				<h3 id="xp-stats-number-frequency-title">Thống kê tần suất 2 số cuối giải ĐB hôm sau khi đề hôm trước về <?php echo esc_html( $analysis['number'] ); ?></h3>
				<?php generate_xoso_stats_table( $analysis['next_frequency'], 'Chưa có kỳ kế tiếp để tính tần suất sau khi đề ' . $analysis['number'] . ' về.' ); ?>
			</section>
			<section class="xp-stats-number-history" aria-labelledby="xp-stats-number-touch-title">
				<h3 id="xp-stats-number-touch-title">Thống kê chạm hôm sau khi đề hôm trước về <?php echo esc_html( $analysis['number'] ); ?></h3>
				<?php generate_xoso_stats_table( $analysis['touch_rows'] ); ?>
			</section>
		</div>
		<section class="xp-stats-number-history xp-stats-number-history-transitions" aria-labelledby="xp-stats-number-transitions-title">
			<h3 id="xp-stats-number-transitions-title">Những ngày đề về <?php echo esc_html( $analysis['number'] ); ?>, hôm sau giải ĐB, lô tô về con gì?</h3>
			<?php generate_xoso_stats_table( $analysis['transitions'], 'Chưa có dữ liệu kỳ tiếp theo sau những lần đề ' . $analysis['number'] . ' về.' ); ?>
		</section>
		<section class="xp-stats-number-history" aria-labelledby="xp-stats-number-history-title">
			<h3 id="xp-stats-number-history-title">Xem thống kê những ngày đề về <?php echo esc_html( $analysis['number'] ); ?> trong <?php echo esc_html( $analysis['valid_draws'] ); ?> kỳ</h3>
			<?php generate_xoso_stats_table( $analysis['rows'], 'Số đề ' . $analysis['number'] . ' chưa về trong các kỳ đã chọn.' ); ?>
		</section>
		<p class="xp-stats-number-note">Số đề được tính từ hai số cuối giải đặc biệt. “Hôm sau” là kỳ mở thưởng kế tiếp trong kho dữ liệu; với tỉnh không quay hằng ngày, đây là kỳ quay theo lịch tiếp theo. Tần suất quá khứ chỉ là dữ liệu tham khảo.</p>
	</div>
	<?php
}

function generate_xoso_render_stats_filter(
	$type,
	$scope,
	$year,
	$years,
	$limit,
	$locked_scope = false,
	$form_action = '',
	$special_number = '00'
) {
	$types = generate_xoso_stats_types();
	$scopes = generate_xoso_stats_scopes();
	$config = $types[ $type ];
	$has_number = ! empty( $config['number'] );
	?>
	<form class="xp-stats-filter<?php echo $has_number ? ' xp-stats-filter-number' : ''; ?>" method="post" action="<?php echo esc_url( $form_action ?: generate_xoso_page_link( $config['path'] ) ); ?>" data-xoso-stats-filter>
		<label>Loại thống kê<select name="loai" data-xoso-stat-type>
		<?php foreach ( $types as $key => $item ) : ?><option value="<?php echo esc_attr( $key ); ?>" data-url="<?php echo esc_url( generate_xoso_page_link( $item['path'] ) ); ?>" data-filter="<?php echo esc_attr( $item['filter'] ); ?>" data-scope="<?php echo false === ( $item['scope'] ?? true ) ? '0' : '1'; ?>" <?php selected( $type, $key ); ?>><?php echo esc_html( $item['label'] ); ?></option><?php endforeach; ?>
		</select></label>
		<?php if ( false !== ( $config['scope'] ?? true ) ) : ?>
		<label>Tỉnh / miền<select name="tinh">
			<option value="mien-bac" <?php selected( $scope, 'mien-bac' ); ?>>Miền bắc</option>
			<optgroup label="Miền Nam"><?php
			foreach ( $scopes as $key => $item ) {
				if ( 'xsmn' === $item['region'] ) {
					echo '<option value="' . esc_attr( $key ) . '" ' . selected( $scope, $key, false ) . '>'
						. esc_html( $item['label'] ) . '</option>';
				}
			}
			?></optgroup>
			<optgroup label="Miền Trung"><?php
			foreach ( $scopes as $key => $item ) {
				if ( 'xsmt' === $item['region'] ) {
					echo '<option value="' . esc_attr( $key ) . '" ' . selected( $scope, $key, false ) . '>'
						. esc_html( $item['label'] ) . '</option>';
				}
			}
			?></optgroup>
		</select></label>
		<?php endif; ?>
		<?php if ( 'draws' === $config['filter'] ) : ?>
		<label>Số kỳ<select name="ky"><?php foreach ( $config['periods'] ?? array( 10, 30, 60, 90, 120, 180, 365 ) as $number ) : ?><option value="<?php echo esc_attr( $number ); ?>" <?php selected( $limit, $number ); ?>><?php echo esc_html( $number ); ?> kỳ</option><?php endforeach; ?></select></label>
		<?php else : ?>
		<label>Năm<select name="nam"><?php foreach ( $years as $available_year ) : ?><option value="<?php echo esc_attr( $available_year ); ?>" <?php selected( $year, $available_year ); ?>>Năm <?php echo esc_html( $available_year ); ?></option><?php endforeach; ?></select></label>
		<?php endif; ?>
		<?php if ( $has_number ) : ?>
		<label>Số đề (00–99)<select name="so"><?php
		for ( $number = 0; $number < 100; ++$number ) :
			$option = str_pad( (string) $number, 2, '0', STR_PAD_LEFT );
			?><option value="<?php echo esc_attr( $option ); ?>" <?php selected( $special_number, $option ); ?>><?php echo esc_html( $option ); ?></option><?php endfor; ?></select></label>
		<?php endif; ?>
		<noscript><button type="submit">Xem thống kê</button></noscript>
	</form>
	<?php
}

function generate_xoso_render_stats_result( $type, $items, $scope = 'mien-bac', $special_number = '00' ) {
	if ( in_array( $type, array( 'mega645', 'power655' ), true ) ) {
		$rows = array();
		foreach ( $items as $item ) {
			$row = array(
				'Ngày' => generate_xoso_live_date( $item['d'] ),
				'Bộ số' => implode( ' - ', $item['numbers'] ?? array() )
			);
			if ( 'power655' === $type ) {
				$row['Số đặc biệt'] = $item['special'] ?? '—';
				$row['Jackpot 1'] = $item['jackpot_1'] ?? '—';
				$row['Jackpot 2'] = $item['jackpot_2'] ?? '—';
			} else {
				$row['Jackpot'] = $item['jackpot'] ?? '—';
			}
			$rows[] = $row;
		}
		$frequency = array_fill( 1, 'power655' === $type ? 55 : 45, 0 );
		foreach ( $items as $item ) {
			foreach ( $item['numbers'] ?? array() as $number ) {
				$number = (int) $number;
				if ( isset( $frequency[ $number ] ) ) {
					++$frequency[ $number ];
				}
			}
		}
		$frequency_rows = array();
		foreach ( $frequency as $number => $count ) {
			$frequency_rows[] = array(
				'Số' => str_pad( (string) $number, 2, '0', STR_PAD_LEFT ),
				'Số lần xuất hiện' => $count
			);
		}
		echo '<h3>Tần suất số trong các kỳ đã chọn</h3>';
		generate_xoso_stats_table( $frequency_rows );
		echo '<h3>Kết quả theo kỳ</h3>';
		generate_xoso_stats_table( $rows );
		return;
	}
	if ( 'so-ket-qua' === $type ) {
		generate_xoso_render_stats_result_book( $items );
		return;
	}
	if ( 'dac-biet' === $type ) {
		$view = sanitize_key( generate_xoso_scalar_input( $_POST['xem'] ?? '' ) );
		if ( 'tuan' === $view ) {
			generate_xoso_render_north_special_weekday_table( 'Giải đặc biệt theo tuần', generate_xoso_stats_special_prize_rows(
				$items,
				count( $items )
			) );
		} elseif ( 'thang' === $view ) {
			$groups = array();
			foreach ( $items as $item ) {
				$groups[ substr( $item['d'], 0, 7 ) ][] = $item;
			}
			foreach ( $groups as $month => $group ) {
				echo '<h3>Tháng ' . esc_html( $month ) . '</h3>';
				generate_xoso_render_stats_prize_grid( $group, 'db', $scope );
			}
		} else {
			generate_xoso_render_stats_prize_grid( $items, 'db', $scope );
		}
		return;
	}
	if ( 'de-ve' === $type ) {
		generate_xoso_render_special_number_stats( $items, $special_number );
		return;
	}
	if ( 'giai-nhat' === $type ) {
		generate_xoso_render_stats_prize_grid( $items, 'g1', $scope );
		return;
	}

	$frequency = generate_xoso_stats_frequency( $items );
	if ( in_array( $type, array( 'lo-gan', 'lo-cam' ), true ) ) {
		if ( 'lo-gan' === $type ) {
			usort( $frequency, static function ( $a, $b ) {
				return $a['Số lần'] <=> $b['Số lần'] ?: $b['Gan hiện tại'] <=> $a['Gan hiện tại'] ?: strcmp( $a['Số'], $b['Số'] );
			} );
			$ranked = array();
			foreach ( array_slice( $frequency, 0, 50 ) as $index => $row ) {
				$ranked[] = array( 'Hạng' => $index + 1 ) + $row;
			}
			generate_xoso_stats_table( $ranked );
			return;
		}
		usort( $frequency, static function ( $a, $b ) { return $b['Gan hiện tại'] <=> $a['Gan hiện tại']; } );
		generate_xoso_stats_table( array_slice( $frequency, 0, 20 ) );
		return;
	}
	if ( 'tan-suat-lo-to' === $type ) {
		usort( $frequency, static function ( $a, $b ) { return $b['Số lần'] <=> $a['Số lần']; } );
		generate_xoso_stats_table( $frequency );
		return;
	}
	if ( in_array( $type, array( 'tan-suat-cap-lo-to', 'lo-xien' ), true ) ) {
		generate_xoso_stats_table( generate_xoso_stats_pairs( $items ) );
		return;
	}
	if ( 'lo-kep' === $type ) {
		$rows = array_values( array_filter(
			$frequency,
			static function ( $row ) { return $row['Số'][0] === $row['Số'][1]; }
		) );
		generate_xoso_stats_table( $rows );
		return;
	}
	if ( 'dau-duoi-lo-to' === $type ) {
		$rows = array();
		for ( $digit = 0; $digit < 10; ++$digit ) {
			$head = 0;
			$tail = 0;
			foreach ( $frequency as $row ) {
				if ( (int) $row['Số'][0] === $digit ) {
					$head += $row['Số lần'];
				}
				if ( (int) $row['Số'][1] === $digit ) {
					$tail += $row['Số lần'];
				}
			}
			$rows[] = array( 'Số' => $digit, 'Đầu loto' => $head, 'Đuôi loto' => $tail, 'Tổng' => $head + $tail );
		}
		generate_xoso_stats_table( $rows );
		return;
	}
	if ( 'lo-roi' === $type ) {
		$counts = array();
		for ( $i = 0; $i + 1 < count( $items ); ++$i ) {
			$common = array_intersect(
				array_unique( generate_xoso_stats_loto( $items[ $i ] ) ),
				array_unique( generate_xoso_stats_loto( $items[ $i + 1 ] ) )
			);
			foreach ( $common as $number ) {
				$counts[ $number ] = ( $counts[ $number ] ?? 0 ) + 1;
			}
		}
		arsort( $counts );
		$rows = array();
		foreach ( $counts as $number => $hits ) {
			$rows[] = array( 'Số rơi' => $number, 'Số lần rơi liên tiếp' => $hits );
		}
		generate_xoso_stats_table( $rows );
		return;
	}

	$special_rows = array();
	$digit_rows = array_fill( 0, 10, array( 'Đầu' => 0, 'Đuôi' => 0, 'Tổng' => 0 ) );
	$sum_rows = array_fill( 0, 10, 0 );
	foreach ( $items as $item ) {
		$db = preg_replace( '/\D+/', '', (string) ( $item['g']['db'][0] ?? '' ) );
		if ( '' === $db ) {
			continue;
		}
		$pair = substr( str_pad( $db, 2, '0', STR_PAD_LEFT ), -2 );
		$head = (int) $pair[0];
		$tail = (int) $pair[1];
		$sum = ( $head + $tail ) % 10;
		++$digit_rows[ $head ]['Đầu'];
		++$digit_rows[ $tail ]['Đuôi'];
		++$sum_rows[ $sum ];
		$special_rows[] = array(
			'Ngày' => generate_xoso_live_date( $item['d'] ),
			'Giải đặc biệt' => $db,
			'Hai số cuối' => $pair,
			'Tổng' => $sum
		);
	}
	if ( 'tong-dac-biet' === $type ) {
		$rows = array();
		foreach ( $sum_rows as $sum => $hits ) {
			$rows[] = array( 'Tổng' => $sum, 'Số lần xuất hiện' => $hits );
		}
		generate_xoso_stats_table( $rows );
		return;
	}
	if ( 'dau-duoi-dac-biet' === $type ) {
		$rows = array();
		foreach ( $digit_rows as $digit => $row ) {
			$rows[] = array( 'Số' => $digit, 'Đầu đặc biệt' => $row['Đầu'], 'Đuôi đặc biệt' => $row['Đuôi'] );
		}
		generate_xoso_stats_table( $rows );
		return;
	}
	if ( 'nhanh' === $type ) {
		usort( $frequency, static function ( $a, $b ) { return $b['Số lần'] <=> $a['Số lần']; } );
		generate_xoso_stats_table( array_slice( $frequency, 0, 20 ) );
		return;
	}
}

function generate_xoso_render_stats_page( $type, $forced_scope = '' ) {
	$scope = Xoso_Statistics40::scope(
		$forced_scope ?: get_query_var( 'xu_scope' ) ?: ( $_POST['tinh'] ?? 'mien-bac' )
	);
	if ( ! $scope ) {
		echo '<p>Chọn một đài để xem thống kê.</p>';
		xs40_directory( Xoso_Statistics40::type( $type ) );
		return;
	}
	xs40_render( Xoso_Statistics40::type( $type ), $scope );
}

function xoso_pro_render_north_archive_footer( $items ) {
	$items = generate_xoso_stats_context_items( $items );
	$recent = generate_xoso_stats_recent_draws( $items, 30 );
	if ( ! $recent ) {
		echo '<p class="xp-stats-empty">Chưa đủ dữ liệu để hiển thị thống kê.</p>';
		return;
	}
	$count = count( $recent );
	$unit = generate_xoso_stats_context_weekday_key() ? 'kỳ' : 'ngày';
	echo '<section class="xp-north-archive-footer">';
	echo '<header class="xp-north-insight-heading"><h3>Các bộ số về nhiều và ít nhất ' . esc_html( $count )
		. ' lần quay</h3><nav aria-label="Thống kê miền Bắc">';
	foreach (
		array( 'lo-gan' => 'Lô gan', 'tan-suat-lo-to' => 'Tần suất', 'nhanh' => 'Nhanh', 'dau-duoi-lo-to' => 'Đầu đuôi' ) as $slug => $label
	) {
		echo '<a href="' . esc_url( add_query_arg( 'mien', 'mb', generate_xoso_page_link( 'thong-ke/' . $slug ) ) )
			. '">' . esc_html( $label ) . '</a>';
	}
	echo '</nav></header><div class="xp-north-stat-matrices">';
	generate_xoso_render_result_stats_matrix(
		'Bộ số lâu chưa về nhất',
		generate_xoso_stats_loto_gap_rows( $recent, $count ),
		'Số',
		'Gan',
		$unit
	);
	generate_xoso_render_result_stats_matrix(
		'Bộ số về nhiều nhất ' . $count . ' ' . $unit,
		generate_xoso_stats_loto_extreme_rows( $recent, $count, 'most' ),
		'Số',
		'Số lần'
	);
	echo '</div>';
	$rows = generate_xoso_stats_special_prize_rows( $recent, $count );
	$newest = $recent[0]['d'];
	$oldest = $recent[ $count - 1 ]['d'];
	echo '<section class="xp-north-special" data-north-special><h3>Thống kê giải đặc biệt '
		. esc_html(
			$count . ' ' . $unit . ' từ ' . generate_xoso_live_date( $oldest ) . ' tới '
				. generate_xoso_live_date( $newest )
		) . '</h3>';
	echo '<nav class="xp-north-special-controls" aria-label="Thống kê giải đặc biệt">';
	foreach (
		array( '' => 'Giải đặc biệt', 'nam' => 'Theo năm', 'thang' => 'Theo tháng', 'tuan' => 'Theo tuần' ) as $mode => $label
	) {
		echo '<form method="post" action="' . esc_url( Xoso_URLs::url( 'thong-ke-giai-dac-biet/mien-bac' ) )
			. '"><button name="xem" value="' . esc_attr( $mode ) . '">' . esc_html( $label ) . '</button></form>';
	}
	echo '</nav>';
	generate_xoso_render_north_special_weekday_table( 'Giải đặc biệt theo tuần', $rows );
	echo '</section>';
	$prediction = generate_xoso_latest_result_prediction( 'mb' );
	$post = $prediction['post'];
	echo '<section class="xp-north-latest-prediction"><h3>Dự đoán xổ số miền Bắc hôm nay</h3>';
	if ( $post ) {
		echo '<a class="xp-north-prediction-link" href="' . esc_url( get_permalink( $post ) ) . '">'
			. generate_xoso_prediction_image_html( $post->ID, 'medium', 'xp-north-prediction-image' ) . '<strong>'
			. esc_html( get_the_title( $post ) ) . '</strong></a>';
	} else {
		echo '<p>Chưa có bài dự đoán miền Bắc mới.</p>';
	}
	echo '<nav class="xp-north-other-regions" aria-label="Xem kết quả miền khác"><a href="'
		. esc_url( generate_xoso_page_link( 'xsmt-xo-so-mien-trung' ) ) . '">XSMT</a><a href="'
		. esc_url( generate_xoso_page_link( 'xsmn-xo-so-mien-nam' ) ) . '">XSMN</a></nav></section>';
	$links = array(
		'Xem thêm <a href="' . esc_url( generate_xoso_page_link( 'thong-ke-cau/cau-hai-nhay' ) )
			. '">thống kê cầu lô tô hai nháy</a>',
		'Tra cứu <a href="'
			. esc_url( add_query_arg( 'mien', 'mb', generate_xoso_page_link( 'thong-ke/tan-suat-lo-to' ) ) )
			. '">tần suất lô tô miền Bắc</a>',
		'Đối chiếu <a href="'
			. esc_url( add_query_arg( 'mien', 'mb', generate_xoso_page_link( 'thong-ke/tong-dac-biet' ) ) )
			. '">giải đặc biệt theo tổng</a>',
		'Tham khảo <a href="' . esc_url( generate_xoso_page_link( 'thong-ke-cau/cau-dac-biet' ) )
			. '">cầu giải đặc biệt miền Bắc</a>',
		'Xem <a href="'
			. esc_url( add_query_arg( 'mien', 'mb', generate_xoso_page_link( 'thong-ke/dau-duoi-dac-biet' ) ) )
			. '">thống kê đầu đuôi đặc biệt</a>',
		get_term_by( 'slug', 'soi-cau-xsmb', 'category' )
			? 'Khám phá <a href="' . esc_url( generate_xoso_category_link( 'soi-cau-xsmb' ) ) . '">bài soi cầu miền Bắc mới nhất</a>'
			: '<a href="' . esc_url( generate_xoso_page_link( 'thong-ke-cau/cau-bach-thu' ) ) . '">Cầu bạch thủ</a>',
	);
	echo '<nav class="xp-result-navigation xp-north-related" aria-label="Xem thêm về XSMB"><h3>⇒ Ngoài ra bạn có thể xem thêm:</h3><ul>';
	foreach ( $links as $link ) {
		echo '<li>' . $link . '</li>';
	}
	echo '</ul></nav></section>';
}

function xoso_url_number_directory( $scope ) {
	xs40_tool_link( 'tra-cuu-so', Xoso_Statistics40::scope( $scope ) ?: 'mien-bac', 'Mở công cụ tra cứu số' );
}

// Keep old bookmarks working only if WordPress has no matching resource.
add_action( 'template_redirect', static function () {
	if ( ! is_404() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	$old  = wp_parse_url( home_url( '/soi-cau-xsmb/' ), PHP_URL_PATH );
	if ( untrailingslashit( (string) $path ) === untrailingslashit( (string) $old ) ) {
		$target = generate_xoso_page_link( 'thong-ke-cau/cau-bach-thu' );
		if ( wp_safe_redirect( $target, 302 ) ) {
			exit;
		}
	}
}, -200 );
