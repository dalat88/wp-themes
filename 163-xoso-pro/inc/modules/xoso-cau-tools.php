<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_cau_tool_types() {
	return array(
		'cau-bach-thu' => array(
			'label' => 'Cầu bạch thủ',
			'path' => 'thong-ke-cau/cau-bach-thu',
			'description' => 'Xếp hạng 00–99 theo số kỳ xuất hiện giảm dần, hòa thì gan hiện tại tăng dần; tổng lượt là cột đối chiếu.'
		),
		'cau-dac-biet' => array(
			'label' => 'Cầu đặc biệt',
			'path' => 'thong-ke-cau/cau-dac-biet',
			'description' => 'Tách hai số cuối giải đặc biệt thành đầu, đuôi, tổng và chạm để đối chiếu.'
		),
		'cau-lo-truot' => array(
			'label' => 'Cầu lô trượt',
			'path' => 'thong-ke-cau/cau-lo-truot',
			'description' => 'Lọc những cặp không xuất hiện trong chuỗi kỳ liên tiếp tính đến ngày đã chọn.'
		),
		'cau-hai-nhay' => array(
			'label' => 'Cầu hai nháy',
			'path' => 'thong-ke-cau/cau-hai-nhay',
			'description' => 'Đếm các kỳ một cặp loto lặp từ hai lần và ghi nhận mức lặp cao nhất.'
		),
		'cau-theo-thu' => array(
			'label' => 'Cầu theo thứ',
			'path' => 'thong-ke-cau/cau-theo-thu',
			'description' => 'So sánh loto, giải nhất hoặc đặc biệt của cùng một thứ qua nhiều tuần.'
		),
	);
}

function generate_xoso_cau_tool_explanations() {
	return array(
		'cau-bach-thu' => array(
			'question' => 'Cặp nào phủ nhiều kỳ nhất?',
			'method' => 'Mỗi cặp được đếm theo cả tổng lượt về và số kỳ có xuất hiện; kỳ mới nhất quyết định chỉ số gan hiện tại.',
			'reading' => 'Ưu tiên đọc cột “Số kỳ xuất hiện”, sau đó mới đối chiếu số lần và gan. Một cặp về nhiều nháy trong ít kỳ không giống một cặp phủ đều.'
		),
		'cau-dac-biet' => array(
			'question' => 'Cấu trúc đặc biệt đang nghiêng về đâu?',
			'method' => 'Hệ thống lấy hai số cuối giải đặc biệt, tách chữ số hàng chục, hàng đơn vị, tổng modulo 10 và hai chạm.',
			'reading' => 'Bảng đầu–đuôi–tổng cho biết cấu trúc nào lặp nhiều trong phạm vi chọn; bảng lịch sử bên dưới dùng để kiểm tra từng kỳ cụ thể.'
		),
		'cau-lo-truot' => array(
			'question' => 'Cặp nào thực sự vắng mặt liên tiếp?',
			'method' => 'Một cặp chỉ được giữ lại khi khoảng gan hiện tại lớn hơn hoặc bằng số kỳ trượt đã chọn.',
			'reading' => 'Tăng số kỳ trượt sẽ làm danh sách ngắn lại. “Gan hiện tại” là số kỳ đã qua kể từ lần xuất hiện gần nhất, không phải xác suất kỳ sau.'
		),
		'cau-hai-nhay' => array(
			'question' => 'Cặp nào thường lặp trong một bảng kết quả?',
			'method' => 'Từng kỳ được đếm riêng; chỉ các cặp xuất hiện ít nhất hai lần trong cùng kỳ mới được ghi nhận.',
			'reading' => 'So sánh số kỳ về từ hai lần với mức lặp cao nhất. Mẫu ổn định qua nhiều kỳ đáng chú ý hơn một kỳ lặp đột biến.'
		),
		'cau-theo-thu' => array(
			'question' => 'Khi giữ nguyên thứ, nhịp nào xuất hiện nhiều?',
			'method' => 'Dữ liệu được lọc đúng cùng thứ trong tuần rồi mới tính tần suất cho toàn bộ loto, giải nhất hoặc giải đặc biệt.',
			'reading' => 'Chọn đủ số tuần để tránh mẫu quá nhỏ và kiểm tra tỷ lệ số kỳ xuất hiện trên tổng số tuần thực có dữ liệu.'
		),
	);
}

function generate_xoso_register_cau_tool_routes() {
	$parent = generate_xoso_pillar_page( 'thong-ke-cau' );
	if ( ! $parent ) {
		return;
	}
	foreach ( generate_xoso_cau_tool_types() as $key => $config ) {
		add_rewrite_rule(
			'^' . preg_quote( trim( $config['path'], '/' ), '#' ) . '/?$',
			'index.php?page_id=' . (int) $parent->ID . '&xoso_cau_tool=' . $key,
			'top'
		);
	}
}
add_action( 'init', 'generate_xoso_register_cau_tool_routes', 20 );

function generate_xoso_register_cau_tool_query_var( $vars ) {
	$vars[] = 'xoso_cau_tool';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_cau_tool_query_var' );

function generate_xoso_disable_cau_tool_canonical_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_cau_tool' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_cau_tool_canonical_redirect' );

function generate_xoso_cau_tool_canonical( $canonical ) {
	$key = sanitize_key( get_query_var( 'xoso_cau_tool' ) );
	$types = generate_xoso_cau_tool_types();
	return isset( $types[ $key ] ) ? home_url( '/' . trim( $types[ $key ]['path'], '/' ) . '/' ) : $canonical;
}

function generate_xoso_current_cau_tool() {
	$route = sanitize_key( get_query_var( 'xoso_cau_tool' ) );
	if ( $route && isset( generate_xoso_cau_tool_types()[ $route ] ) ) {
		return $route;
	}
	if ( ! is_page() ) {
		return '';
	}
	$path = trim( (string) get_page_uri( get_queried_object_id() ), '/' );
	if ( 'thong-ke-cau' === $path ) {
		return 'index';
	}
	return '';
}

function generate_xoso_enqueue_cau_tool_assets() {
	if ( ! generate_xoso_current_cau_tool() ) {
		return;
	}
	wp_enqueue_style(
		'xp-stats',
		get_stylesheet_directory_uri() . '/assets/css/xoso-stats.css',
		array( 'xp-layout' ),
		null
	);
	wp_enqueue_style(
		'xp-cau-tools',
		get_stylesheet_directory_uri() . '/assets/css/xoso-cau-tools.css',
		array( 'xp-stats' ),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_cau_tool_assets', 36 );

function generate_xoso_cau_tool_url( $key = '' ) {
	if ( ! $key || 'index' === $key ) {
		return generate_xoso_page_link( 'thong-ke-cau' );
	}
	$types = generate_xoso_cau_tool_types();
	return isset( $types[ $key ] )
		? home_url( '/' . trim( $types[ $key ]['path'], '/' ) . '/' )
		: generate_xoso_page_link( 'thong-ke-cau' );
}

function generate_xoso_render_cau_tool_nav( $active = 'index' ) {
	?>
	<nav class="xp-cau-tool-nav" aria-label="Công cụ thống kê cầu">
		<a href="<?php echo esc_url( generate_xoso_cau_tool_url() ); ?>"<?php echo 'index' === $active ? ' aria-current="page"' : ''; ?>>Tổng quan</a>
		<?php foreach ( generate_xoso_cau_tool_types() as $key => $config ) : ?><a href="<?php echo esc_url( generate_xoso_cau_tool_url( $key ) ); ?>"<?php echo $key === $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $config['label'] ); ?></a><?php endforeach; ?>
	</nav>
	<?php
}

function generate_xoso_cau_scope_options() {
	return generate_xoso_stats_scopes();
}

function generate_xoso_cau_tool_state( $type ) {
	$scopes = generate_xoso_cau_scope_options();
	$scope = sanitize_key( generate_xoso_scalar_input( $_POST['tinh'] ?? 'mien-bac', 'mien-bac' ) );
	$scope = Xoso_Statistics40::scope( $scope );
	if ( ! $scope ) {
		return new WP_Error( 'invalid_scope', 'Đài không hợp lệ.' );
	}
	$result = Xoso_Statistics40::data( $scope );
	if ( is_wp_error( $result ) ) {
		return $result;
	}
	$all = $result['items'];
	$dates = array_values( array_unique( array_column( $all, 'd' ) ) );
	$date = sanitize_text_field( generate_xoso_scalar_input( $_POST['ngay'] ?? ( $dates[0] ?? '' ) ) );
	$date = in_array( $date, $dates, true ) ? $date : ( $dates[0] ?? '' );
	$limit = absint( generate_xoso_scalar_input( $_POST['ky'] ?? 30, 30 ) );
	$limit = in_array( $limit, array( 5, 7, 10, 30, 60, 90 ), true ) ? $limit : 30;
	$before = array_values( array_filter(
		$all,
		static function ( $item ) use ( $date ) { return ! $date || (string) $item['d'] <= $date; }
	) );
	return array(
		'data_version' => $result['version'],
		'excluded' => $result['excluded'],
		'scope' => $scope,
		'scope_label' => $scopes[ $scope ]['label'],
		'all' => $all,
		'items' => array_slice( $before, 0, $limit ),
		'dates' => $dates,
		'date' => $date,
		'limit' => $limit,
		'type' => $type
	);
}

function generate_xoso_render_cau_filter( $state ) {
	$scopes = generate_xoso_cau_scope_options();
	$type = $state['type'];
	?>
	<form class="xp-cau-filter" method="post" action="<?php echo esc_url( generate_xoso_cau_tool_url( $type ) ); ?>">
		<label>Miền / tỉnh<select name="tinh"><option value="mien-bac" <?php selected( $state['scope'], 'mien-bac' ); ?>>Miền Bắc</option><optgroup label="Miền Nam"><?php
		foreach ( $scopes as $key => $item ) {
			if ( 'xsmn' === $item['region'] ) {
				echo '<option value="' . esc_attr( $key ) . '" ' . selected( $state['scope'], $key, false ) . '>'
					. esc_html( $item['label'] ) . '</option>';
			}
		}
		?></optgroup><optgroup label="Miền Trung"><?php
		foreach ( $scopes as $key => $item ) {
			if ( 'xsmt' === $item['region'] ) {
				echo '<option value="' . esc_attr( $key ) . '" ' . selected( $state['scope'], $key, false ) . '>'
					. esc_html( $item['label'] ) . '</option>';
			}
		}
		?></optgroup></select></label>
		<label>Ngày thống kê<select name="ngay"><?php foreach ( $state['dates'] as $date ) : ?><option value="<?php echo esc_attr( $date ); ?>" <?php selected( $state['date'], $date ); ?>><?php echo esc_html( generate_xoso_live_date( $date ) ); ?></option><?php endforeach; ?></select></label>
		<?php
		if ( 'cau-lo-truot' === $type ) :
			$days = absint( generate_xoso_scalar_input( $_POST['so_ngay'] ?? 2, 2 ) );
			?>
		<label>Số kỳ trượt<select name="so_ngay"><?php foreach ( array( 1, 2, 3, 5, 7, 10 ) as $n ) : ?><option value="<?php echo esc_attr( $n ); ?>" <?php selected( $days, $n ); ?>><?php echo esc_html( $n ); ?> kỳ</option><?php endforeach; ?></select></label>
		<?php
		elseif ( 'cau-theo-thu' === $type ) :
			$weekday = absint( generate_xoso_scalar_input( $_POST['thu'] ?? 5, 5 ) );
			$available = array_unique( array_map(
				static function ( $r ) { return (int) date( 'N', strtotime( $r['d'] ) ); },
				$state['all']
			) );
			if ( count( $available ) === 1 ) {
				$weekday = (int) reset( $available );
			}
			$prize = sanitize_key( generate_xoso_scalar_input( $_POST['giai'] ?? 'loto', 'loto' ) );
			?>
		<?php if ( count( $available ) > 1 ) : ?><label>Thứ<select name="thu"><?php foreach ( array( 1 => 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật' ) as $n => $label ) : ?><option value="<?php echo esc_attr( $n ); ?>" <?php selected( $weekday, $n ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></label><?php else : ?><input type="hidden" name="thu" value="<?php echo esc_attr( $weekday ); ?>"/><span>Đài chỉ có một thứ trong dữ liệu.</span><?php endif; ?>
		<label>Số kỳ cùng thứ<select name="ky"><?php foreach ( array( 5, 7, 10, 30 ) as $n ) : ?><option value="<?php echo esc_attr( $n ); ?>" <?php selected( $state['limit'], $n ); ?>><?php echo esc_html( $n ); ?> kỳ</option><?php endforeach; ?></select></label>
		<label>Loại giải<select name="giai"><option value="loto" <?php selected( $prize, 'loto' ); ?>>Toàn bộ loto</option><option value="db" <?php selected( $prize, 'db' ); ?>>Giải đặc biệt</option><option value="g1" <?php selected( $prize, 'g1' ); ?>>Giải nhất</option></select></label>
		<?php else : ?>
		<label>Số kỳ<select name="ky"><?php foreach ( array( 7, 10, 30, 60, 90 ) as $n ) : ?><option value="<?php echo esc_attr( $n ); ?>" <?php selected( $state['limit'], $n ); ?>><?php echo esc_html( $n ); ?> kỳ</option><?php endforeach; ?></select></label>
		<?php endif; ?>
		<button type="submit">Xem thống kê</button>
	</form>
	<?php
}

function generate_xoso_cau_number_frequency( $items, $prize = 'loto' ) {
	$rows = array();
	for ( $i = 0; $i < 100; ++$i ) {
		$number = str_pad( (string) $i, 2, '0', STR_PAD_LEFT );
		$rows[ $number ] = array(
			'Số' => $number,
			'Số lần' => 0,
			'Số kỳ xuất hiện' => 0,
			'Gan hiện tại' => count( $items ),
			'Về gần nhất' => '—'
		);
	}
	foreach ( array_values( $items ) as $index => $item ) {
		if ( 'loto' === $prize ) {
			$numbers = generate_xoso_stats_loto( $item );
		} else {
			$numbers = array_map(
				static function ( $n ) { return substr( str_pad( $n, 2, '0', STR_PAD_LEFT ), -2 ); },
				generate_xoso_stats_prize_numbers( $item, $prize )
			);
		}
		$counts = array_count_values( $numbers );
		foreach ( $counts as $number => $hits ) {
			if ( ! isset( $rows[ $number ] ) ) {
				continue;
			}
			$rows[ $number ]['Số lần'] += $hits;
			++$rows[ $number ]['Số kỳ xuất hiện'];
			if ( '—' === $rows[ $number ]['Về gần nhất'] ) {
				$rows[ $number ]['Về gần nhất'] = generate_xoso_live_date( $item['d'] );
				$rows[ $number ]['Gan hiện tại'] = $index;
			}
		}
	}
	return array_values( $rows );
}

function generate_xoso_render_cau_highlight( $label, $number, $meta ) {
	echo '<div class="xp-cau-highlight"><span>' . esc_html( $label ) . '</span><strong>' . esc_html( $number )
		. '</strong><small>' . esc_html( $meta ) . '</small></div>';
}

function generate_xoso_render_cau_bach_thu( $state ) {
	$rows = generate_xoso_cau_number_frequency( $state['items'] );
	usort( $rows, static function ( $a, $b ) {
		return $b['Số kỳ xuất hiện'] <=> $a['Số kỳ xuất hiện'] ?: $a['Gan hiện tại'] <=> $b['Gan hiện tại'];
	} );
	$top = $rows[0];
	generate_xoso_render_cau_highlight(
		'Số có độ phủ cao trong mẫu',
		$top['Số'],
		$top['Số kỳ xuất hiện'] . '/' . count( $state['items'] ) . ' kỳ · gan ' . $top['Gan hiện tại'] . ' kỳ'
	);
	generate_xoso_stats_table( array_slice( $rows, 0, 20 ) );
}

function generate_xoso_render_cau_dac_biet( $state ) {
	$rows = array();
	$heads = array_fill( 0, 10, 0 );
	$tails = $heads;
	$sums = $heads;
	$touches = $heads;
	foreach ( $state['items'] as $item ) {
		$full = generate_xoso_stats_prize_numbers( $item, 'db' )[0] ?? '';
		if ( '' === $full ) {
			continue;
		}
		$pair = substr( str_pad( $full, 2, '0', STR_PAD_LEFT ), -2 );
		$head = (int) $pair[0];
		$tail = (int) $pair[1];
		$sum = ( $head + $tail ) % 10;
		++$heads[ $head ];
		++$tails[ $tail ];
		++$sums[ $sum ];
		++$touches[ $head ];
		if ( $tail !== $head ) {
			++$touches[ $tail ];
		}
		$rows[] = array(
			'Ngày' => generate_xoso_live_date( $item['d'] ),
			'Giải đặc biệt' => $full,
			'2 số cuối' => $pair,
			'Đầu' => $head,
			'Đuôi' => $tail,
			'Tổng' => $sum
		);
	}
	if ( $rows ) {
		$last = $rows[0];
		generate_xoso_render_cau_highlight(
			'Giải đặc biệt gần nhất',
			$last['2 số cuối'],
			'Đầu ' . $last['Đầu'] . ' · đuôi ' . $last['Đuôi'] . ' · tổng ' . $last['Tổng']
		);
	}
	$summary = array();
	for ( $i = 0; $i < 10; ++$i ) {
		$summary[] = array(
			'Số' => $i,
			'Đầu' => $heads[ $i ],
			'Đuôi' => $tails[ $i ],
			'Tổng' => $sums[ $i ],
			'Chạm' => $touches[ $i ]
		);
	}
	generate_xoso_stats_table( $summary );
	generate_xoso_stats_table( array_slice( $rows, 0, 20 ) );
}

function generate_xoso_render_cau_lo_truot( $state ) {
	$days = absint( generate_xoso_scalar_input( $_POST['so_ngay'] ?? 2, 2 ) );
	$days = in_array( $days, array( 1, 2, 3, 5, 7, 10 ), true ) ? $days : 2;
	$recent = array_slice( $state['items'], 0, $days );
	$frequency = generate_xoso_cau_number_frequency( $state['items'] );
	$rows = array_values( array_filter(
		$frequency,
		static function ( $row ) use ( $days ) { return $row['Gan hiện tại'] >= $days; }
	) );
	usort( $rows, static function ( $a, $b ) { return $b['Gan hiện tại'] <=> $a['Gan hiện tại']; } );
	generate_xoso_render_cau_highlight(
		'Lô trượt ' . $days . ' kỳ',
		count( $rows ) . ' số',
		count( $recent ) . ' kỳ liên tiếp được đối chiếu'
	);
	generate_xoso_stats_table( $rows );
}

function generate_xoso_render_cau_hai_nhay( $state ) {
	$aggregate = array();
	foreach ( array_values( $state['items'] ) as $index => $item ) {
		foreach ( array_count_values( generate_xoso_stats_loto( $item ) ) as $number => $hits ) {
			if ( $hits < 2 ) {
				continue;
			}
			if ( ! isset( $aggregate[ $number ] ) ) {
				$aggregate[ $number ] = array(
					'Số' => $number,
					'Số kỳ về ≥2 lần' => 0,
					'Mức lặp cao nhất' => 0,
					'Khoảng cách' => '—',
					'Gần nhất' => generate_xoso_live_date( $item['d'] ),
					'_index' => $index
				);
			} elseif ( '—' === $aggregate[ $number ]['Khoảng cách'] ) {
				$aggregate[ $number ]['Khoảng cách'] = ( $index - $aggregate[ $number ]['_index'] ) . ' kỳ';
			}
			++$aggregate[ $number ]['Số kỳ về ≥2 lần'];
			$aggregate[ $number ]['Mức lặp cao nhất'] = max( $aggregate[ $number ]['Mức lặp cao nhất'], $hits );
		}
	}
	foreach ( $aggregate as &$row ) {
		unset( $row['_index'] );
	}
	unset( $row );
	$rows = array_values( $aggregate );
	usort( $rows, static function ( $a, $b ) { return $b['Số kỳ về ≥2 lần'] <=> $a['Số kỳ về ≥2 lần']; } );
	if ( $rows ) {
		generate_xoso_render_cau_highlight(
			'Hai nháy nổi bật',
			$rows[0]['Số'],
			$rows[0]['Số kỳ về ≥2 lần'] . ' kỳ từng về lặp'
		);
	}
	generate_xoso_stats_table( $rows );
}

function generate_xoso_render_cau_theo_thu( $state ) {
	$weekday = absint( generate_xoso_scalar_input( $_POST['thu'] ?? 5, 5 ) );
	$available = array_unique( array_map(
		static function ( $r ) { return (int) date( 'N', strtotime( $r['d'] ) ); },
		$state['all']
	) );
	if ( count( $available ) === 1 ) {
		$weekday = (int) reset( $available );
	}
	$prize = sanitize_key( generate_xoso_scalar_input( $_POST['giai'] ?? 'loto', 'loto' ) );
	$prize = in_array( $prize, array( 'loto', 'db', 'g1' ), true ) ? $prize : 'loto';
	$items = array_values( array_filter(
		$state['all'],
		static function ( $item ) use ( $weekday, $state ) {
			$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $item['d'], new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
			return (string) $item['d'] <= $state['date'] && $date && (int) $date->format( 'N' ) === $weekday;
		}
	) );
	$items = array_slice( $items, 0, $state['limit'] );
	$rows = generate_xoso_cau_number_frequency( $items, $prize );
	usort( $rows, static function ( $a, $b ) { return $b['Số kỳ xuất hiện'] <=> $a['Số kỳ xuất hiện']; } );
	if ( $rows ) {
		generate_xoso_render_cau_highlight(
			'Cặp nổi bật cùng thứ',
			$rows[0]['Số'],
			$rows[0]['Số kỳ xuất hiện'] . '/' . count( $items ) . ' kỳ cùng thứ có xuất hiện'
		);
	}
	generate_xoso_stats_table( array_slice( $rows, 0, 30 ) );
}

function generate_xoso_render_cau_tool_page( $type ) {
	generate_xoso_render_cau_tool_nav( $type );
	if ( 'index' === $type ) {
		$selected = Xoso_Statistics40::scope( $_POST['tinh'] ?? 'mien-bac' );
		echo '<p>Đài đang chọn: ' . esc_html( Xoso_Statistics40::scopes()[ $selected ]['label'] ?? 'Chưa chọn' )
			. '</p>';
		$explanations = generate_xoso_cau_tool_explanations();
		echo '<section class="xp-cau-tool-intro"><span>ĐỌC DỮ LIỆU, KHÔNG ĐOÁN MÒ</span><h2>Trung tâm phân tích nhịp kết quả 00–99</h2><p>Năm phép thống kê dùng cùng kho kết quả nhưng trả lời năm câu hỏi khác nhau. Chọn đúng phương pháp, tỉnh, mốc ngày và độ dài mẫu để có bảng đối chiếu nhất quán.</p><dl><div><dt>5</dt><dd>Phương pháp</dd></div><div><dt>00–99</dt><dd>Miền số</dd></div><div><dt>Mới → cũ</dt><dd>Thứ tự dữ liệu</dd></div></dl></section><div class="xp-cau-tool-grid">';
		foreach ( generate_xoso_cau_tool_types() as $key => $config ) {
			echo '<a href="' . esc_url( generate_xoso_cau_tool_url( $key ) ) . '"><small>'
				. esc_html( $explanations[ $key ]['question'] ) . '</small><strong>' . esc_html( $config['label'] )
				. '</strong><span>' . esc_html( $config['description'] ) . '</span><em>Xem bảng phân tích →</em></a>';
		}
		echo '</div><section class="xp-cau-principles"><header><span>CÁCH DÙNG ĐÚNG</span><h3>Ba bước kiểm tra một nhận định</h3></header><div><article><strong>01</strong><h4>Chọn đúng phạm vi</h4><p>Không trộn dữ liệu các tỉnh có lịch và cơ cấu giải khác nhau. Mốc ngày là kỳ mới nhất được đưa vào phép tính.</p></article><article><strong>02</strong><h4>Đổi độ dài mẫu</h4><p>So sánh mẫu ngắn và dài để nhận ra kết quả ổn định hoặc chỉ là biến động nhất thời.</p></article><article><strong>03</strong><h4>Đọc nhiều chỉ số</h4><p>Tần suất, độ phủ và khoảng gan mô tả các mặt khác nhau; không kết luận từ một cột duy nhất.</p></article></div><footer>Số liệu lịch sử chỉ mô tả những kỳ đã xảy ra và không làm thay đổi tính ngẫu nhiên của kỳ quay tiếp theo.</footer></section>';
		return;
	}
	$state = generate_xoso_cau_tool_state( $type );
	if ( is_wp_error( $state ) ) {
		echo '<p class="xp-live-error">' . esc_html( $state->get_error_message() ) . '</p>';
		return;
	}
	generate_xoso_render_cau_filter( $state );
	$config = generate_xoso_cau_tool_types()[ $type ];
	$explanation = generate_xoso_cau_tool_explanations()[ $type ];
	echo '<section class="xp-cau-tool-card"><header><span>THỐNG KÊ CẦU</span><h2>'
		. esc_html( $config['label'] . ' - ' . $state['scope_label'] ) . '</h2><p>' . esc_html( $config['description'] )
		. '</p></header><div class="xp-cau-tool-output">';
	echo '<p>Số kỳ thực: ' . count( $state['items'] ) . '; kỳ mới nhất: ' . esc_html( $state['date'] )
		. '. Chỉ dùng kỳ hoàn tất; không khẳng định phủ đủ toàn bộ lịch quay.</p>';
	$render = 'generate_xoso_render_' . str_replace( '-', '_', $type );
	if ( is_callable( $render ) ) {
		$cache = 'xs40_cau_'
			. hash( 'sha256', wp_json_encode(
				[
					Xoso_Statistics40::VERSION,
					$type,
					$state['scope'],
					$state['date'],
					$state['limit'],
					$state['data_version'],
					$_POST['so_ngay'] ?? 2,
					$_POST['thu'] ?? 5,
					$_POST['giai'] ?? 'loto'
				]
			) );
		$html = get_transient( $cache );
		if ( $html === false ) {
			ob_start();
			call_user_func( $render, $state );
			$html = ob_get_clean();
			set_transient( $cache, $html, 15 * MINUTE_IN_SECONDS );
		}
		echo $html;
	}
	echo '</div><section class="xp-cau-explanation"><h3>' . esc_html( $explanation['question'] )
		. '</h3><div><article><strong>Cách tính</strong><p>' . esc_html( $explanation['method'] )
		. '</p></article><article><strong>Cách đọc bảng</strong><p>' . esc_html( $explanation['reading'] )
		. '</p></article></div></section><p class="xp-cau-disclaimer">Bảng chỉ phân tích dữ liệu quá khứ. Mọi kỳ xổ số là độc lập; kết quả trên không phải cam kết hoặc dự báo trúng thưởng.</p></section>';
}

function generate_xoso_redirect_old_cau_categories() {
	if ( ! is_category() ) {
		return;
	}
	$term = get_queried_object();
	$types = generate_xoso_cau_tool_types();
	$path = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
	if ( $term instanceof WP_Term && isset( $types[ $term->slug ] ) && $path === $term->slug ) {
		wp_safe_redirect( generate_xoso_cau_tool_url( $term->slug ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'generate_xoso_redirect_old_cau_categories', 5 );
