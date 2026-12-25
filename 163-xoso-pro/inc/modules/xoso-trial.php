<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_trial_routes() {
	return array(
		'xsmb' => array( 'path' => 'quay-thu-xsmb', 'label' => 'Quay thử miền Bắc' ),
		'xsmt' => array( 'path' => 'quay-thu-xsmt', 'label' => 'Quay thử miền Trung' ),
		'xsmn' => array( 'path' => 'quay-thu-xsmn', 'label' => 'Quay thử miền Nam' ),
		'vietlott' => array( 'path' => 'quay-thu-vietlott', 'label' => 'Quay thử Vietlott' ),
	);
}

function generate_xoso_register_trial_routes() {
	$parent = generate_xoso_pillar_page( 'quay-thu' );
	if ( ! $parent ) {
		return;
	}
	foreach ( generate_xoso_trial_routes() as $key => $config ) {
		add_rewrite_rule(
			'^' . preg_quote( $config['path'], '#' ) . '/?$',
			'index.php?page_id=' . (int) $parent->ID . '&xoso_trial=' . $key,
			'top'
		);
	}
}
add_action( 'init', 'generate_xoso_register_trial_routes', 20 );

function generate_xoso_register_trial_query_var( $vars ) {
	$vars[] = 'xoso_trial';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_trial_query_var' );

function generate_xoso_current_trial_route() {
	$key = sanitize_key( get_query_var( 'xoso_trial' ) );
	return isset( generate_xoso_trial_routes()[ $key ] ) ? $key : '';
}

function generate_xoso_current_trial_page() {
	$route = generate_xoso_current_trial_route();
	if ( $route ) {
		return $route;
	}
	if (
		'quay-thu' === sanitize_key( get_query_var( 'xoso_view' ) ) && sanitize_key( get_query_var( 'xoso_province' ) )
	) {
		return 'province';
	}
	if ( is_page() && 'quay-thu' === trim( (string) get_page_uri( get_queried_object_id() ), '/' ) ) {
		return 'index';
	}
	return '';
}

function generate_xoso_trial_url( $key ) {
	$routes = generate_xoso_trial_routes();
	return isset( $routes[ $key ] )
		? home_url( '/' . $routes[ $key ]['path'] . '/' )
		: generate_xoso_page_link( 'quay-thu' );
}

function generate_xoso_disable_trial_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_trial' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_trial_redirect' );

function generate_xoso_trial_canonical( $canonical ) {
	$key = generate_xoso_current_trial_route();
	return $key ? generate_xoso_trial_url( $key ) : $canonical;
}

function generate_xoso_enqueue_trial_assets() {
	if ( ! generate_xoso_current_trial_page() ) {
		return;
	}
	wp_enqueue_style(
		'xp-live',
		get_stylesheet_directory_uri() . '/assets/css/xoso-live.css',
		array( 'xp-layout' ),
		null
	);
	wp_enqueue_style(
		'xp-region',
		get_stylesheet_directory_uri() . '/assets/css/xoso-region.css',
		array( 'xp-live' ),
		null
	);
	wp_enqueue_style(
		'xp-trial',
		get_stylesheet_directory_uri() . '/assets/css/xoso-trial.css',
		array( 'xp-region' ),
		null
	);
	generate_xoso_enqueue_result_zoom_asset();
	wp_enqueue_script(
		'xp-trial',
		get_stylesheet_directory_uri() . '/assets/js/xoso-trial.js',
		array( 'xp-result-zoom' ),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	$province_data = array();
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		foreach ( $provinces as $slug => $label ) {
			$province_data[ $region ][ $slug ] = array(
				'label' => $label,
				'result' => generate_xoso_province_url( $region, $slug, 'result' ),
				'logan' => generate_xoso_province_url( $region, $slug, 'lo-gan' ),
				'trial' => generate_xoso_province_url( $region, $slug, 'quay-thu' ),
				'prediction' => generate_xoso_province_url( $region, $slug, 'du-doan' ),
			);
		}
	}
	wp_localize_script( 'xp-trial', 'xpTrial', array(
		'provinces' => $province_data,
		'schedule' => generate_xoso_trial_schedule()
	) );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_trial_assets', 36 );

function generate_xoso_render_trial_nav( $active, $region = '', $province = '' ) {
	if ( $province && isset( generate_xoso_provinces()[ $region ][ $province ] ) ) {
		$label = generate_xoso_provinces()[ $region ][ $province ];
		$items = array(
			'province' => array(
				'label' => 'XS ' . $label,
				'url' => generate_xoso_province_url( $region, $province, 'result' )
			),
			'lo-gan' => array(
				'label' => 'Lô gan ' . $label,
				'url' => generate_xoso_province_url( $region, $province, 'lo-gan' )
			),
			'quay-thu' => array(
				'label' => 'Quay thử ' . $label,
				'url' => generate_xoso_province_url( $region, $province, 'quay-thu' )
			),
			'du-doan' => array(
				'label' => 'Dự đoán ' . $label,
				'url' => generate_xoso_province_url( $region, $province, 'du-doan' )
			),
		);
		echo '<nav class="xp-trial-nav xp-is-province" data-trial-nav aria-label="Công cụ chuyên sâu '
			. esc_attr( $label ) . '">';
		foreach ( $items as $key => $item ) {
			echo '<a href="' . esc_url( $item['url'] ) . '"' . ( $key === $active ? ' aria-current="page"' : '' ) . '>'
				. esc_html( $item['label'] ) . '</a>';
		}
		echo '</nav>';
		return;
	}
	$items = array();
	foreach ( generate_xoso_trial_routes() as $key => $config ) {
		$items[ $key ] = array(
			'label' => str_replace( 'Quay thử ', '', $config['label'] ),
			'url' => generate_xoso_trial_url( $key )
		);
	}
	echo '<nav class="xp-trial-nav" data-trial-nav aria-label="Các chế độ quay thử">';
	foreach ( $items as $key => $item ) {
		echo '<a href="' . esc_url( $item['url'] ) . '"' . ( $key === $active ? ' aria-current="page"' : '' ) . '>'
			. esc_html( $item['label'] ) . '</a>';
	}
	echo '</nav>';
}

function generate_xoso_trial_select( $name, $label, $options, $selected = '', $show_label = true ) {
	if ( $name === 'game' && isset( $options[ get_query_var( 'xu_scope' ) ] ) ) {
		$selected = get_query_var( 'xu_scope' );
	}
	echo '<label data-trial-field="' . esc_attr( $name ) . '" aria-label="' . esc_attr( $label ) . '">';
	if ( $show_label ) {
		echo '<span>' . esc_html( $label ) . '</span>';
	}
	echo '<select name="' . esc_attr( $name ) . '" data-trial-select="' . esc_attr( $name ) . '">';
	foreach ( $options as $value => $text ) {
		echo '<option value="' . esc_attr( $value ) . '" ' . selected( (string) $selected, (string) $value, false )
			. '>' . esc_html( $text ) . '</option>';
	}
	echo '</select></label>';
}

function generate_xoso_trial_schedule() {
	return array(
		'xsmn' => array(
			0 => array( 'tien-giang', 'kien-giang', 'da-lat' ),
			1 => array( 'tp-ho-chi-minh', 'dong-thap', 'ca-mau' ),
			2 => array( 'ben-tre', 'vung-tau', 'bac-lieu' ),
			3 => array( 'dong-nai', 'can-tho', 'soc-trang' ),
			4 => array( 'tay-ninh', 'an-giang', 'binh-thuan' ),
			5 => array( 'vinh-long', 'binh-duong', 'tra-vinh' ),
			6 => array( 'tp-ho-chi-minh', 'long-an', 'binh-phuoc', 'hau-giang' ),
		),
		'xsmt' => array(
			0 => array( 'khanh-hoa', 'kon-tum', 'thua-thien-hue' ),
			1 => array( 'phu-yen', 'thua-thien-hue' ),
			2 => array( 'dak-lak', 'quang-nam' ),
			3 => array( 'da-nang', 'khanh-hoa' ),
			4 => array( 'binh-dinh', 'quang-binh', 'quang-tri' ),
			5 => array( 'gia-lai', 'ninh-thuan' ),
			6 => array( 'da-nang', 'quang-ngai', 'dak-nong' ),
		),
	);
}

function generate_xoso_trial_weekdays() {
	return array( 1 => 'Thứ 2', 2 => 'Thứ 3', 3 => 'Thứ 4', 4 => 'Thứ 5', 5 => 'Thứ 6', 6 => 'Thứ 7', 0 => 'Chủ nhật' );
}

function generate_xoso_render_trial_page( $mode ) {
	$regions = generate_xoso_provinces();
	$route_region = 'province' === $mode ? sanitize_key( get_query_var( 'xoso_region' ) ) : '';
	$route_province = 'province' === $mode ? sanitize_key( get_query_var( 'xoso_province' ) ) : '';
	$display_mode = 'index' === $mode ? 'xsmb' : $mode;
	$effective_mode = 'province' === $mode ? $route_region : $display_mode;
	$province_label = $route_province && isset( $regions[ $route_region ][ $route_province ] )
		? $regions[ $route_region ][ $route_province ]
		: '';
	generate_xoso_render_trial_nav( 'province' === $mode ? 'quay-thu' : $display_mode, $route_region, $route_province );
	?>
	<section class="xp-trial-shell" data-xoso-trial data-mode="<?php echo esc_attr( $display_mode ); ?>" data-region="<?php echo esc_attr( $effective_mode ); ?>" data-province="<?php echo esc_attr( $route_province ); ?>">
		<header class="xp-trial-hero<?php echo 'province' === $mode ? ' has-run-button' : ''; ?>">
			<div class="xp-trial-hero-content"><span>QUAY THỬ MIỄN PHÍ</span>
				<h2><?php echo esc_html( 'province' === $mode ? 'Quay thử xổ số ' . $province_label : generate_xoso_trial_routes()[ $display_mode ]['label'] ); ?></h2>
				<p>Mô phỏng đúng cơ cấu giải. Mỗi lượt tạo bộ số mới ngay trên thiết bị và không lưu lên máy chủ.</p>
			</div>
			<?php if ( 'province' === $mode ) : ?><button class="xp-trial-run" type="button" data-trial-run><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 1 0-2.34 5.66M20 4v7h-7"/></svg><span>Quay ngay</span></button><?php endif; ?>
		</header>
		<?php if ( 'xsmb' !== $display_mode && 'province' !== $mode ) : ?>
		<div class="xp-trial-toolbar">
			<?php if ( 'xsmn' === $mode || 'xsmt' === $mode ) : ?>
				<?php $active_clock = function_exists( 'generate_xoso_schedule_target_clock' ) ? generate_xoso_schedule_target_clock() : generate_xoso_live_clock(); ?>
				<?php generate_xoso_trial_select( 'weekday', 'Chọn thứ', generate_xoso_trial_weekdays(), (int) $active_clock->format( 'w' ), false ); ?>
				<?php generate_xoso_trial_select( 'province', 'Chọn tỉnh', array( '' => 'Tất cả tỉnh theo thứ' ) + $regions[ $mode ], '', false ); ?>
			<?php elseif ( 'province' === $mode ) : ?>
				<?php generate_xoso_trial_select( 'province', 'Chọn tỉnh ' . ( 'xsmn' === $route_region ? 'miền Nam' : 'miền Trung' ), $regions[ $route_region ], $route_province ); ?>
			<?php elseif ( 'vietlott' === $mode ) : ?>
				<?php generate_xoso_trial_select( 'game', 'Loại hình', array( 'mega645' => 'Mega 6/45', 'power655' => 'Power 6/55' ) ); ?>
			<?php endif; ?>
			<button type="button" data-trial-run><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 1 0-2.34 5.66M20 4v7h-7"/></svg><span>Quay thử ngay</span></button>
		</div>
		<?php endif; ?>
		<div class="xp-trial-status" aria-live="polite"><span data-trial-status>Sẵn sàng quay</span><time data-trial-time></time></div>
		<div class="xp-trial-results" data-trial-results></div>
		<section class="xp-trial-history"><h3>Lịch sử 5 lượt gần nhất</h3><div data-trial-history><p>Chưa có lượt quay nào.</p></div></section>
		<p class="xp-trial-disclaimer">Quay thử chỉ mang tính mô phỏng và tham khảo, không phải kết quả mở thưởng chính thức.</p>
	</section>
	<?php
}
