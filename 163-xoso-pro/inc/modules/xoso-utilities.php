<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_utility_routes() {
	return array(
		'index' => array( 'path' => 'tien-ich-xo-so', 'label' => 'Tiện ích xổ số' ),
		'calendar' => array( 'path' => 'lich-xo-so', 'label' => 'Lịch xổ số' ),
		'print' => array( 'path' => 'in-ve-do', 'label' => 'In vé dò' ),
		'checker' => array( 'path' => 'do-ket-qua', 'label' => 'Dò kết quả xổ số' ),
		'embed' => array( 'path' => 'ma-nhung-xo-so', 'label' => 'Mã nhúng xổ số' ),
	);
}

function generate_xoso_embed_widgets() {
	$widgets = array(
		'xsmb' => array( 'label' => 'Miền Bắc', 'region' => 'xsmb', 'province' => '', 'height' => 1500 ),
		'xsmn' => array( 'label' => 'Miền Nam', 'region' => 'xsmn', 'province' => '', 'height' => 1500 ),
		'xsmt' => array( 'label' => 'Miền Trung', 'region' => 'xsmt', 'province' => '', 'height' => 1500 ),
	);
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		foreach ( $provinces as $slug => $label ) {
			$widgets[ $slug ] = array( 'label' => $label, 'region' => $region, 'province' => $slug, 'height' => 1180 );
		}
	}
	return $widgets;
}

function generate_xoso_register_utility_routes() {
	$backing = generate_xoso_pillar_page( 'tien-ich-xo-so' );
	if ( ! $backing ) {
		return;
	}
	foreach ( generate_xoso_utility_routes() as $key => $item ) {
		add_rewrite_rule(
			'^' . preg_quote( $item['path'], '#' ) . '/?$',
			'index.php?page_id=' . (int) $backing->ID . '&xoso_utility=' . $key,
			'top'
		);
	}
	add_rewrite_rule(
		'^xoso-embed/([a-z0-9-]+)/?$',
		'index.php?page_id=' . (int) $backing->ID . '&xoso_embed=$matches[1]',
		'top'
	);
}
add_action( 'init', 'generate_xoso_register_utility_routes', 24 );

function generate_xoso_maybe_flush_utility_routes() {
	if ( '3' === get_option( 'generate_xoso_utility_route_schema' ) ) {
		return;
	}
	update_option( 'generate_xoso_utility_route_schema', '3', false );
	update_option( 'generate_xoso_pending_rewrite_flush', '1', false );
}
add_action( 'init', 'generate_xoso_maybe_flush_utility_routes', 99 );

function generate_xoso_utility_query_vars( $vars ) {
	$vars[] = 'xoso_utility';
	$vars[] = 'xoso_embed';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_utility_query_vars' );

function generate_xoso_current_utility() {
	$key = sanitize_key( get_query_var( 'xoso_utility' ) );
	return isset( generate_xoso_utility_routes()[ $key ] ) ? $key : '';
}

function generate_xoso_current_embed() {
	$key = sanitize_key( get_query_var( 'xoso_embed' ) );
	return isset( generate_xoso_embed_widgets()[ $key ] ) ? $key : '';
}

function generate_xoso_checker_provinces() {
	$items = array( 'mb' => array( 'label' => 'Miền Bắc', 'region' => 'xsmb' ) );
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		foreach ( $provinces as $slug => $label ) {
			$items[ $slug ] = array( 'label' => $label, 'region' => $region );
		}
	}
	return $items;
}

function generate_xoso_enqueue_utility_assets() {
	$utility = generate_xoso_current_utility();
	$embed = generate_xoso_current_embed();
	if ( ! $utility && ! $embed ) {
		return;
	}
	if ( 'print' === $utility ) {
		return;
	}
	$style_dependencies = array( 'xp-layout' );
	if ( $embed ) {
		wp_enqueue_style( 'xp-live', get_stylesheet_directory_uri() . '/assets/css/xoso-live.css', array(), null );
		wp_enqueue_style(
			'xp-region',
			get_stylesheet_directory_uri() . '/assets/css/xoso-region.css',
			array( 'xp-live' ),
			null
		);
		$style_dependencies = array( 'xp-region' );
	}
	wp_enqueue_style(
		'xp-utilities',
		get_stylesheet_directory_uri() . '/assets/css/xoso-utilities.css',
		$style_dependencies,
		null
	);
	if ( $embed ) {
		generate_xoso_enqueue_result_zoom_asset();
		wp_enqueue_script(
			'xp-region',
			get_stylesheet_directory_uri() . '/assets/js/xoso-region.js',
			array( 'xp-result-zoom' ),
			null,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
		wp_localize_script( 'xp-region', 'xpRegion', array(
			'endpoint' => esc_url_raw( rest_url( 'xoso/v1/region' ) ),
			'provinceEndpoint' => esc_url_raw( rest_url( 'xoso/v1/province' ) ),
			'weekdayEndpoint' => esc_url_raw( rest_url( 'xoso/v1/weekday' ) )
		) );
	}
	if ( ! in_array( $utility, array( 'checker', 'embed' ), true ) ) {
		return;
	}
	wp_enqueue_script(
		'xp-utilities',
		get_stylesheet_directory_uri() . '/assets/js/xoso-utilities.js',
		array(),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	wp_localize_script( 'xp-utilities', 'xpUtilities', array(
		'checkerEndpoint' => esc_url_raw( rest_url( 'xoso/v1/checker' ) ),
		'embedBase' => home_url( '/xoso-embed/' )
	) );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_utility_assets', 42 );

function generate_xoso_dequeue_embed_only_assets() {
	if ( ! generate_xoso_current_embed() ) {
		return;
	}

	foreach (
		array(
			'generate-widget-areas',
			'wp-block-heading',
			'wp-block-list',
			'wp-block-group',
			'eztoc',
			'eztoc-sticky'
		) as $handle
	) {
		wp_dequeue_style( $handle );
	}
	foreach (
		array(
			'generate-menu', 'generate-dropdown-click', 'generate-navigation-search', 'generate-back-to-top',
			'eztoc-js', 'eztoc-scroll-scriptjs', 'eztoc-sticky', 'eztoc-anchor-fix'
		) as $handle
	) {
		wp_dequeue_script( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_dequeue_embed_only_assets', PHP_INT_MAX );

function generate_xoso_embed_headers() {
	if ( ! generate_xoso_current_embed() ) {
		return;
	}
	header_remove( 'X-Frame-Options' );
	header( 'Content-Security-Policy: frame-ancestors *' );
	header( 'X-Robots-Tag: noindex, nofollow', true );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
}
add_action( 'template_redirect', 'generate_xoso_embed_headers', 99 );

function generate_xoso_embed_wordpress_robots( $robots ) {
	if ( ! generate_xoso_current_embed() ) {
		return $robots;
	}
	$robots['noindex'] = true;
	$robots['nofollow'] = true;
	return $robots;
}
add_filter( 'wp_robots', 'generate_xoso_embed_wordpress_robots', 200 );

function generate_xoso_utility_title( $parts ) {
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
		return $parts;
	}
	$key = generate_xoso_current_utility();
	if ( $key ) {
		$parts['title'] = generate_xoso_utility_routes()[ $key ]['label'];
	}
	if ( generate_xoso_current_embed() ) {
		$parts['title'] = generate_xoso_embed_widgets()[ generate_xoso_current_embed() ]['label'];
	}
	return $parts;
}
add_filter( 'document_title_parts', 'generate_xoso_utility_title', 30 );

function generate_xoso_utility_seo_title( $title ) {
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
		return $title;
	}
	$key = generate_xoso_current_utility();
	if ( $key ) {
		$label = generate_xoso_utility_routes()[ $key ]['label'];
		return function_exists( 'generate_xoso_seo_title_with_brand' )
			? generate_xoso_seo_title_with_brand( $label )
			: $label . ' | ' . get_bloginfo( 'name' );
	}
	$embed = generate_xoso_current_embed();
	if ( $embed ) {
		$label = generate_xoso_embed_widgets()[ $embed ]['label'];
		return function_exists( 'generate_xoso_seo_title_with_brand' )
			? generate_xoso_seo_title_with_brand( $label )
			: $label . ' | ' . get_bloginfo( 'name' );
	}
	return $title;
}

function generate_xoso_utility_document_title( $title ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $title;
	}
	return ( generate_xoso_current_utility() || generate_xoso_current_embed() )
		? generate_xoso_utility_seo_title( $title )
		: $title;
}
add_filter( 'pre_get_document_title', 'generate_xoso_utility_document_title', PHP_INT_MAX );

function generate_xoso_utility_canonical( $canonical ) {
	if ( generate_xoso_current_embed() ) {
		return '';
	}
	$key = generate_xoso_current_utility();
	if ( $key ) {
		return home_url( '/' . generate_xoso_utility_routes()[ $key ]['path'] . '/' );
	}
	return $canonical;
}

function generate_xoso_render_utility_nav( $active ) {
	$items = array(
		'calendar' => array( 'Lịch xổ số', home_url( '/lich-xo-so/' ) ),
		'print' => array( 'In vé dò', generate_xoso_page_link( 'in-ve-do' ) ),
		'checker' => array( 'Dò kết quả', home_url( '/do-ket-qua/' ) ),
		'embed' => array( 'Mã nhúng', home_url( '/ma-nhung-xo-so/' ) ),
	);
	echo '<nav class="xp-utility-nav" aria-label="Tiện ích xổ số">';
	foreach ( $items as $key => $item ) {
		echo '<a href="' . esc_url( $item[1] ) . '"' . ( $active === $key ? ' aria-current="page"' : '' ) . '>'
			. esc_html( $item[0] ) . '</a>';
	}
	echo '</nav>';
}

function generate_xoso_render_lottery_calendar( $embedded = false ) {
	if ( get_query_var( 'xu_scope' ) ) {
		xoso_url_render_scoped_schedule( get_query_var( 'xu_scope' ) );
		return;
	}
	$schedule = generate_xoso_trial_schedule();
	$days = generate_xoso_trial_weekdays();
	$today = (int) generate_xoso_live_clock()->format( 'w' );
	?>
	<section class="xp-calendar-card<?php echo $embedded ? ' is-embedded' : ''; ?>">
		<header><div><small>LỊCH MỞ THƯỞNG CỐ ĐỊNH</small><h2>Lịch xổ số ba miền trong tuần</h2></div><span>GMT+7</span></header>
		<div class="xp-calendar-table-wrap"><table><thead><tr><th>Thứ</th><th>Miền Bắc</th><th>Miền Trung</th><th>Miền Nam</th></tr></thead><tbody>
		<?php foreach ( array( 1, 2, 3, 4, 5, 6, 0 ) as $day ) : ?>
		<tr<?php echo $day === $today ? ' class="xp-is-today"' : ''; ?>><th><?php echo esc_html( $days[ $day ] ); ?><?php echo $day === $today ? '<small>Hôm nay</small>' : ''; ?></th><td data-region-label="Miền Bắc"><a href="<?php echo esc_url( generate_xoso_page_link( 'xsmb-xo-so-mien-bac' ) ); ?>">XSMB</a><small>18h10 - 18h45</small></td>
		<td data-region-label="Miền Trung"><?php foreach ( $schedule['xsmt'][ $day ] as $slug ) : ?><a href="<?php echo esc_url( generate_xoso_province_url( 'xsmt', $slug ) ); ?>"><?php echo esc_html( generate_xoso_live_place_label( $slug ) ); ?></a><?php endforeach; ?><small>17h15 - 17h40</small></td>
		<td data-region-label="Miền Nam"><?php foreach ( $schedule['xsmn'][ $day ] as $slug ) : ?><a href="<?php echo esc_url( generate_xoso_province_url( 'xsmn', $slug ) ); ?>"><?php echo esc_html( generate_xoso_live_place_label( $slug ) ); ?></a><?php endforeach; ?><small>16h15 - 16h40</small></td></tr>
		<?php endforeach; ?>
		</tbody></table></div>
	</section>
	<?php
}

function generate_xoso_render_result_checker( $embedded = false ) {
	$provinces = generate_xoso_provinces();
	?>
	<section class="xp-checker-card<?php echo $embedded ? ' is-embedded' : ''; ?>" data-result-checker>
		<header><small>DÒ NHANH THEO KỲ</small><h2>Dò kết quả xổ số</h2></header>
		<form><label>Ngày<input data-check-date type="date" value="<?php echo esc_attr( generate_xoso_live_clock()->format( 'Y-m-d' ) ); ?>"></label><label>Tỉnh<select data-check-province><option value="mb" <?php selected( $_POST['tinh'] ?? 'mien-bac', 'mien-bac' ); ?>>Miền Bắc</option><?php foreach ( array( 'xsmn' => 'Miền Nam', 'xsmt' => 'Miền Trung' ) as $region => $region_label ) : ?><optgroup label="<?php echo esc_attr( $region_label ); ?>"><?php foreach ( $provinces[ $region ] as $slug => $label ) : ?><option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $_POST['tinh'] ?? '', $slug ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></optgroup><?php endforeach; ?></select></label><label>Số cần dò (2–6 số)<input data-check-number inputmode="numeric" autocomplete="off" pattern="[0-9]{2,6}" minlength="2" maxlength="6" placeholder="Ví dụ: 010999"></label><button type="submit">Dò kết quả</button></form>
		<div class="xp-checker-result" data-check-result aria-live="polite"></div>
	</section>
	<?php
}

function generate_xoso_render_embed_manager() {
	$provinces = generate_xoso_provinces();
	?>
	<section class="xp-embed-manager" data-embed-manager>
		<header><small>IFRAME KẾT QUẢ ĐẦY ĐỦ</small><h2>Chèn bảng xổ số sang website khác</h2><p>Mỗi iframe dùng nguyên mẫu bảng kết quả của website nhưng loại bỏ menu, sidebar và footer.</p></header>
		<div class="xp-embed-config">
			<select data-embed-widget aria-label="Chọn bảng kết quả"><?php foreach ( array( 'xsmb' => 'Miền Bắc', 'xsmn' => 'Miền Nam', 'xsmt' => 'Miền Trung' ) as $region => $region_label ) : ?><option value="<?php echo esc_attr( $region ); ?>" data-height="1500"><?php echo esc_html( $region_label ); ?></option><?php endforeach; ?><?php foreach ( array( 'xsmn' => 'Tỉnh miền Nam', 'xsmt' => 'Tỉnh miền Trung' ) as $region => $region_label ) : ?><optgroup label="<?php echo esc_attr( $region_label ); ?>"><?php foreach ( $provinces[ $region ] as $slug => $label ) : ?><option value="<?php echo esc_attr( $slug ); ?>" data-height="1500"><?php echo esc_html( $label ); ?></option><?php endforeach; ?></optgroup><?php endforeach; ?></select>
			<label><span>Rộng</span><input type="text" value="100%" data-embed-width></label>
			<label><span>Cao</span><input type="number" value="1500" min="500" max="6000" data-embed-height></label>
			<label><span>Màu</span><select data-embed-color><option value="red">Đỏ</option><option value="blue">Xanh dương</option><option value="green">Xanh lá</option><option value="orange">Cam</option><option value="purple">Tím</option></select></label>
			<button type="button" data-embed-copy>Sao chép mã</button>
		</div>
		<textarea readonly rows="5" data-embed-code></textarea>
		<div class="xp-embed-preview"><strong>Xem trước</strong><iframe data-embed-preview title="Xem trước tiện ích xổ số" loading="lazy"></iframe></div>
		<div class="xp-embed-guide"><h3>Quy tắc nhúng</h3><ul><li>Dùng HTTPS khi website chính chạy HTTPS.</li><li>Giữ thuộc tính <code>loading="lazy"</code> để không làm chậm trang đối tác.</li><li>Không thêm quyền camera, micro hoặc biểu mẫu đăng nhập vào iframe.</li><li>Có thể giới hạn tên miền được phép nhúng sau này bằng bộ lọc máy chủ.</li></ul></div>
	</section>
	<?php
}

function generate_xoso_render_embed_widget( $widget ) {
	$config = generate_xoso_embed_widgets()[ $widget ] ?? array();
	if ( ! empty( $config['region'] ) && empty( $config['province'] ) ) {
		$result = generate_xoso_get_region_archive( $config['region'] );
		if ( ! is_wp_error( $result ) ) {
			?><div data-xoso-archive-shell data-archive-type="region" data-region="<?php echo esc_attr( $config['region'] ); ?>" data-weekday="" data-game=""><?php generate_xoso_render_region_results( $config['region'], $result['data'] ); ?></div><?php
			return;
		}
	} elseif ( ! empty( $config['province'] ) ) {
		$result = generate_xoso_get_province_archive( $config['province'] );
		if ( ! is_wp_error( $result ) ) {
			?><div data-xoso-archive-shell data-archive-type="province" data-region="<?php echo esc_attr( $config['region'] ); ?>" data-province="<?php echo esc_attr( $config['province'] ); ?>"><?php generate_xoso_render_province_results( $config['region'], $config['province'], $config['label'], $result['data'] ); ?></div><?php
			return;
		}
	}
	echo '<p class="xp-live-error">Chưa tải được kết quả.</p>';
}

function generate_xoso_checker_rest_response( WP_REST_Request $request ) {
	$province = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'province' ) ) );
	$date = sanitize_text_field( generate_xoso_scalar_input( $request->get_param( 'date' ) ) );
	$number = preg_replace( '/\D+/', '', generate_xoso_scalar_input( $request->get_param( 'number' ) ) );
	$provinces = generate_xoso_checker_provinces();
	if (
		! isset( $provinces[ $province ] )
			|| ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date )
			|| ! preg_match( '/^\d{2,6}$/', $number )
	) {
		return new WP_REST_Response( array( 'success' => false, 'message' => 'Dữ liệu dò không hợp lệ.' ), 400 );
	}
	if ( 'mb' === $province ) {
		$result = generate_xoso_get_region_archive( 'xsmb' );
		$items = is_wp_error( $result ) ? array() : ( $result['data']['items'] ?? array() );
		$label = 'Miền Bắc';
		$key = 'pr';
	} else {
		$result = generate_xoso_get_province_archive( $province );
		$items = is_wp_error( $result ) ? array() : ( $result['data']['items'] ?? array() );
		$label = $provinces[ $province ]['label'];
		$key = 'g';
	}
	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $result->get_error_message() ), 503 );
	}
	$filtered_items = array_values( array_filter(
		$items,
		static function ( $entry ) use ( $date ) { return ( $entry['d'] ?? '' ) === $date; }
	) );
	$item = reset( $filtered_items );
	if ( ! $item ) {
		return new WP_REST_Response(
			array( 'success' => true, 'found_date' => false, 'label' => $label, 'date' => $date, 'matches' => array() ),
			200
		);
	}
	$labels = array(
		'db' => 'Đặc biệt',
		'g1' => 'G.1',
		'g2' => 'G.2',
		'g3' => 'G.3',
		'g4' => 'G.4',
		'g5' => 'G.5',
		'g6' => 'G.6',
		'g7' => 'G.7',
		'g8' => 'G.8'
	);
	$matches = array();
	foreach ( (array) ( $item[ $key ] ?? array() ) as $prize => $values ) {
		foreach ( (array) $values as $value ) {
			$value = preg_replace( '/\D+/', '', (string) $value );
			$matched_digits = min( strlen( $number ), strlen( $value ) );
			$hit = $matched_digits >= 2 && substr( $number, -$matched_digits ) === substr( $value, -$matched_digits );
			if ( $hit ) {
				$matches[] = array(
					'prize' => $labels[ $prize ] ?? strtoupper( $prize ),
					'value' => $value,
					'matched' => substr( $value, -$matched_digits ),
					'digits' => $matched_digits,
					'detail' => 'Trùng ' . $matched_digits . ' số cuối'
				);
				continue;
			}
			if ( 'db' !== $prize || strlen( $number ) !== strlen( $value ) || strlen( $value ) < 6 ) {
				continue;
			}
			$differences = 0;
			for ( $position = 0, $length = strlen( $value ); $position < $length; ++$position ) {
				if ( $number[ $position ] !== $value[ $position ] ) {
					++$differences;
				}
			}
			if ( substr( $number, 1 ) === substr( $value, 1 ) && $number[0] !== $value[0] ) {
				$matches[] = array(
					'prize' => 'Phụ đặc biệt',
					'value' => $value,
					'matched' => substr( $value, -5 ),
					'digits' => 5,
					'detail' => 'Trùng 5 số cuối giải đặc biệt'
				);
			} elseif ( 1 === $differences ) {
				$matches[] = array(
					'prize' => 'Khuyến khích',
					'value' => $value,
					'matched' => '',
					'digits' => strlen( $value ) - 1,
					'detail' => 'Sai đúng 1 chữ số so với giải đặc biệt'
				);
			}
		}
	}
	return new WP_REST_Response(
		array(
			'success' => true,
			'found_date' => true,
			'label' => $label,
			'date' => $date,
			'number' => $number,
			'matches' => $matches
		),
		200
	);
}

function generate_xoso_register_checker_rest_route() {
	register_rest_route( 'xoso/v1', '/checker', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'generate_xoso_checker_rest_response',
		'permission_callback' => '__return_true',
		'args' => array(
			'province' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'date' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => 'generate_xoso_rest_validate_date'
			),
			'number' => array(
				'required' => true,
				'sanitize_callback' => 'generate_xoso_rest_sanitize_digits',
				'validate_callback' => static function ( $value ) {
					return is_scalar( $value ) && (bool) preg_match( '/^\d{2,6}$/', (string) $value );
				}
			),
		),
	) );
}
add_action( 'rest_api_init', 'generate_xoso_register_checker_rest_route' );

function xoso_url_render_scoped_schedule( $scope ) {
	$days = generate_xoso_trial_weekdays();
	$schedule = generate_xoso_trial_schedule();
	if ( $scope === 'vietlott' || isset( Xoso_URLs::products()[ $scope ] ) ) {
		$selected = $scope === 'vietlott' ? Xoso_URLs::products() : array( $scope => Xoso_URLs::products()[ $scope ] );
		echo '<section class="xp-calendar-card"><h2>Lịch mở thưởng Vietlott</h2><table><thead><tr><th>Sản phẩm</th><th>Thứ mở thưởng</th></tr></thead><tbody>';
		foreach ( $selected as $slug => $key ) {
			$labels = array_map(
				static function ( $d ) use ( $days ) { return $days[ $d ]; },
				Xoso_URLs::product_schedule()[ $slug ]
			);
			echo '<tr><th><a href="' . esc_url( Xoso_URLs::url( 'vietlott/' . $slug ) ) . '">'
				. esc_html( generate_xoso_vietlott_route_configs()[ $key ]['label'] ) . '</a></th><td>'
				. esc_html( implode( ', ', $labels ) ) . '</td></tr>';
		}
		foreach ( 'vietlott' === $scope ? generate_xoso_vietlott_route_configs() : array() as $key => $config ) {
			if ( generate_xoso_vietlott_listed( $key ) ) {
				echo '<tr><th><a href="' . esc_url( generate_xoso_vietlott_game_url( $key ) ) . '">' . esc_html( $config['label'] )
					. '</a></th><td>' . esc_html( $config['when'] ) . '</td></tr>';
			}
		}
		echo '</tbody></table></section>';
		return;
	}
	$station = Xoso_URLs::stations()[ $scope ] ?? null;
	$wanted = in_array( $scope, Xoso_URLs::weekdays(), true ) ? generate_xoso_region_weekday_number( $scope ) % 7 : null;
	$regions = in_array( $scope, Xoso_URLs::regions(), true )
		? array( $scope )
		: ( $station ? array( $station['region'] ) : Xoso_URLs::regions() );
	$title = $station
		? $station['label']
		: (
			in_array( $scope, Xoso_URLs::regions(), true )
				? strtoupper( $scope )
				: generate_xoso_weekday_label( $scope )
		);
	echo '<section class="xp-calendar-card"><h2>Lịch mở thưởng ' . esc_html( $title )
		. '</h2><table><thead><tr><th>Thứ</th><th>Đài mở thưởng</th></tr></thead><tbody>';
	foreach ( array( 1, 2, 3, 4, 5, 6, 0 ) as $day ) {
		if ( null !== $wanted && $wanted !== $day ) {
			continue;
		}
		$links = array();
		foreach ( $regions as $region ) {
			if ( $region === 'xsmb' ) {
				$links[] = '<a href="' . esc_url( Xoso_URLs::url( 'xsmb' ) ) . '">XSMB</a>';
				continue;
			}
			foreach ( $schedule[ $region ][ $day ] ?? array() as $source ) {
				if ( $station && $source !== $station['source'] ) {
					continue;
				}
				$links[] = '<a href="' . esc_url( Xoso_URLs::url( 'xs-' . Xoso_URLs::station_slug( $source ) ) ) . '">'
					. esc_html( generate_xoso_live_place_label( $source ) ) . '</a>';
			}
		}
		if ( $links ) {
			echo '<tr><th>' . esc_html( $days[ $day ] ) . '</th><td>' . implode( ' · ', $links ) . '</td></tr>';
		}
	}
	echo '</tbody></table></section>';
}
