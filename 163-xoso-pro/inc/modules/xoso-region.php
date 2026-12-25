<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_region_archive_configs() {
	return array(
		'xsmb' => array(
			'api' => 'mb',
			'label' => 'miền Bắc',
			'shortcode' => 'XSMB',
			'page_path' => 'xsmb-xo-so-mien-bac'
		),
		'xsmn' => array(
			'api' => 'mn',
			'label' => 'miền Nam',
			'shortcode' => 'XSMN',
			'page_path' => 'xsmn-xo-so-mien-nam'
		),
		'xsmt' => array(
			'api' => 'mt',
			'label' => 'miền Trung',
			'shortcode' => 'XSMT',
			'page_path' => 'xsmt-xo-so-mien-trung'
		),
		'vietlott' => array(
			'api' => 'vietlott',
			'label' => 'Vietlott',
			'shortcode' => 'Vietlott',
			'page_path' => 'vietlott'
		),
	);
}

function generate_xoso_vietlott_route_configs() {
	return array(
		'mega645' => array(
			'slug' => 'mega-6-45',
			'label' => 'Mega 6/45',
			'when' => 'Thứ 4, Thứ 6, Chủ nhật lúc 18:00'
		),
		'power655' => array(
			'slug' => 'power-6-55',
			'label' => 'Power 6/55',
			'when' => 'Thứ 3, Thứ 5, Thứ 7 lúc 18:00'
		),
		'lotto535' => array(
			'slug' => 'lotto-5-35',
			'label' => 'Lotto 5/35',
			'type' => 'jackpot',
			'when' => 'Hằng ngày lúc 13:00 và 21:00'
		),
		'max3d' => array(
			'slug' => 'max-3d',
			'label' => 'Max 3D',
			'type' => 'digits',
			'when' => 'Thứ 2, Thứ 4, Thứ 6 lúc 18:00'
		),
		'max3dpro' => array(
			'slug' => 'max-3d-pro',
			'label' => 'Max 3D Pro',
			'type' => 'digits',
			'when' => 'Thứ 3, Thứ 5, Thứ 7 lúc 18:00'
		),
		'keno' => array(
			'slug' => 'keno',
			'label' => 'Keno',
			'type' => 'keno',
			'when' => 'Hằng ngày, 8 phút một kỳ từ 06:08 đến 21:52'
		),
		'bingo18' => array(
			'slug' => 'bingo18',
			'label' => 'Bingo18',
			'type' => 'bingo',
			'when' => 'Hằng ngày, 6 phút một kỳ từ 06:06 đến 21:54'
		),
	);
}

function generate_xoso_register_vietlott_routes() {
	$parent = generate_xoso_pillar_page( 'vietlott' );
	if ( ! $parent ) {
		return;
	}
	foreach ( generate_xoso_vietlott_route_configs() as $key => $config ) {
		add_rewrite_rule(
			'^vietlott/' . preg_quote( $config['slug'], '#' ) . '/?$',
			'index.php?page_id=' . (int) $parent->ID . '&xoso_vietlott_game=' . $key,
			'top'
		);
	}
}
add_action( 'init', 'generate_xoso_register_vietlott_routes', 20 );

function generate_xoso_register_vietlott_query_var( $vars ) {
	$vars[] = 'xoso_vietlott_game';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_vietlott_query_var' );

function generate_xoso_vietlott_game_url( $game ) {
	$games = generate_xoso_vietlott_route_configs();
	return isset( $games[ $game ] )
		? home_url( '/vietlott/' . $games[ $game ]['slug'] . '/' )
		: generate_xoso_page_link( 'vietlott' );
}

function generate_xoso_disable_vietlott_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_vietlott_game' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_vietlott_redirect' );

function generate_xoso_vietlott_canonical( $canonical ) {
	$game = sanitize_key( get_query_var( 'xoso_vietlott_game' ) );
	return $game ? generate_xoso_vietlott_game_url( $game ) : $canonical;
}

function generate_xoso_current_region_archive_key() {
	if ( sanitize_key( get_query_var( 'xoso_vietlott_game' ) ) ) {
		return 'vietlott';
	}
	$route = sanitize_key( get_query_var( 'xoso_region' ) );
	if ( $route && isset( generate_xoso_region_archive_configs()[ $route ] ) ) {
		return $route;
	}
	if ( ! is_page() ) {
		return '';
	}
	$page_id = get_queried_object_id();
	$path = $page_id ? get_page_uri( $page_id ) : '';
	if ( in_array( $path, array( 'vietlott/mega-6-45', 'vietlott/power-6-55' ), true ) ) {
		return 'vietlott';
	}
	foreach ( generate_xoso_region_archive_configs() as $key => $config ) {
		if ( $path === $config['page_path'] ) {
			return $key;
		}
	}
	return '';
}

function generate_xoso_weekday_archive_configs() {
	return array(
		'thu-2' => array( 'api' => 'mon', 'label' => 'Thứ 2', 'page_path' => 'xo-so-thu-2' ),
		'thu-3' => array( 'api' => 'tue', 'label' => 'Thứ 3', 'page_path' => 'xo-so-thu-3' ),
		'thu-4' => array( 'api' => 'wed', 'label' => 'Thứ 4', 'page_path' => 'xo-so-thu-4' ),
		'thu-5' => array( 'api' => 'thu', 'label' => 'Thứ 5', 'page_path' => 'xo-so-thu-5' ),
		'thu-6' => array( 'api' => 'fri', 'label' => 'Thứ 6', 'page_path' => 'xo-so-thu-6' ),
		'thu-7' => array( 'api' => 'sat', 'label' => 'Thứ 7', 'page_path' => 'xo-so-thu-7' ),
		'chu-nhat' => array( 'api' => 'sun', 'label' => 'Chủ nhật', 'page_path' => 'xo-so-chu-nhat' ),
	);
}

function generate_xoso_current_weekday_archive_key() {
	$route = sanitize_key( get_query_var( 'xoso_weekday_archive' ) );
	if ( $route && isset( generate_xoso_weekday_archive_configs()[ $route ] ) ) {
		return $route;
	}
	if ( ! is_page() ) {
		return '';
	}
	$path = get_page_uri( get_queried_object_id() );
	foreach ( generate_xoso_weekday_archive_configs() as $key => $config ) {
		if ( $path === $config['page_path'] ) {
			return $key;
		}
	}
	return '';
}

function generate_xoso_register_weekday_archive_routes() {
	$backing = generate_xoso_pillar_page( 'xsmb-xo-so-mien-bac' );
	if ( ! $backing ) {
		return;
	}
	foreach ( generate_xoso_weekday_archive_configs() as $key => $config ) {
		$page = generate_xoso_pillar_page( $config['page_path'] );
		$page = $page ?: $backing;
		add_rewrite_rule(
			'^' . preg_quote( $config['page_path'], '#' ) . '/?$',
			'index.php?page_id=' . (int) $page->ID . '&xoso_weekday_archive=' . $key,
			'top'
		);
	}
}
add_action( 'init', 'generate_xoso_register_weekday_archive_routes', 20 );

function generate_xoso_register_weekday_archive_query_var( $vars ) {
	$vars[] = 'xoso_weekday_archive';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_weekday_archive_query_var' );

function generate_xoso_disable_weekday_archive_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_weekday_archive' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_weekday_archive_redirect' );

function generate_xoso_weekday_archive_canonical( $canonical ) {
	$key = sanitize_key( get_query_var( 'xoso_weekday_archive' ) );
	$configs = generate_xoso_weekday_archive_configs();
	return isset( $configs[ $key ] ) ? home_url( '/' . $configs[ $key ]['page_path'] . '/' ) : $canonical;
}

function generate_xoso_current_vietlott_game() {
	$route = sanitize_key( get_query_var( 'xoso_vietlott_game' ) );
	if ( isset( generate_xoso_vietlott_route_configs()[ $route ] ) ) {
		return $route;
	}
	if ( ! is_page() ) {
		return '';
	}
	$path = get_page_uri( get_queried_object_id() );
	if ( 'vietlott/mega-6-45' === $path ) {
		return 'mega645';
	}
	if ( 'vietlott/power-6-55' === $path ) {
		return 'power655';
	}
	return '';
}

function generate_xoso_enqueue_region_assets() {
	if ( ! generate_xoso_current_region_archive_key() && ! generate_xoso_current_weekday_archive_key() ) {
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
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_region_assets', 30 );

function generate_xoso_redirect_region_page_query() {
	if (
		( generate_xoso_current_region_archive_key() || generate_xoso_current_weekday_archive_key() )
			&& ( isset( $_GET['trang'] ) || isset( $_GET['ngay'] ) )
	) {
		wp_safe_redirect( remove_query_arg( array( 'trang', 'ngay' ) ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'generate_xoso_redirect_region_page_query', 20 );

function generate_xoso_region_weekday_number( $slug ) {
	$map = array( 'thu-2' => 1, 'thu-3' => 2, 'thu-4' => 3, 'thu-5' => 4, 'thu-6' => 5, 'thu-7' => 6, 'chu-nhat' => 7 );
	return $map[ $slug ] ?? 0;
}

function generate_xoso_region_archive_items( $items, $weekday = '', $page = 1, $date = '', $per_page = 7 ) {
	$date = sanitize_text_field( $date );
	if ( $date && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		$items = array_values( array_filter(
			$items,
			static function ( $item ) use ( $date ) { return ( $item['d'] ?? '' ) === $date; }
		) );
	}
	$weekday_number = generate_xoso_region_weekday_number( $weekday );
	if ( $weekday_number ) {
		$items = array_values( array_filter(
			$items,
			static function ( $item ) use ( $weekday_number ) {
				$parsed = DateTimeImmutable::createFromFormat(
					'!Y-m-d',
					(string) ( $item['d'] ?? '' ),
					new DateTimeZone( 'Asia/Ho_Chi_Minh' )
				);
				return $parsed && (int) $parsed->format( 'N' ) === $weekday_number;
			}
		) );
	}
	$page = max( 1, absint( $page ) );
	$per_page = max( 1, absint( $per_page ) );
	return array(
		'items' => array_slice( $items, ( $page - 1 ) * $per_page, $per_page ),
		'total' => count( $items ),
		'page' => $page,
		'pages' => max( 1, (int) ceil( count( $items ) / $per_page ) )
	);
}

function generate_xoso_render_region_tabs( $region, $active_weekday = '' ) {
	$config = generate_xoso_region_archive_configs()[ $region ];
	$base = generate_xoso_page_link( $config['page_path'] );
	$game = generate_xoso_current_vietlott_game();
	?>
	<nav class="xp-region-tabs" aria-label="Lịch kết quả <?php echo esc_attr( $config['label'] ); ?>">
		<a class="<?php echo $active_weekday || $game ? '' : 'xp-is-active'; ?>" href="<?php echo esc_url( $base ); ?>"><?php echo esc_html( $config['shortcode'] ); ?></a>
		<?php if ( 'vietlott' === $region ) : ?>
			<?php foreach ( generate_xoso_vietlott_route_configs() as $key => $item ) : ?>
				<a class="<?php echo $key === $game ? 'xp-is-active' : ''; ?>" href="<?php echo esc_url( generate_xoso_vietlott_game_url( $key ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
			<?php endforeach; ?>
		<?php else : ?>
			<?php foreach ( array( 'thu-2' => 'Thứ 2', 'thu-3' => 'Thứ 3', 'thu-4' => 'Thứ 4', 'thu-5' => 'Thứ 5', 'thu-6' => 'Thứ 6', 'thu-7' => 'Thứ 7', 'chu-nhat' => 'CN' ) as $slug => $label ) : ?>
				<a class="<?php echo $active_weekday === $slug ? 'xp-is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' . $region . '/xo-so-' . $slug . '/' ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		<?php endif; ?>
	</nav>
	<?php
}

function generate_xoso_render_region_archive( $region, $archive, $weekday = '' ) {
	$game = 'vietlott' === $region ? generate_xoso_current_vietlott_game() : '';
	generate_xoso_render_region_tabs( $region, $weekday );
	if ( 'vietlott' === $region ) {
		generate_xoso_render_vietlott_lookup();
	}
	if ( generate_xoso_vietlott_listed( $game ) ) {
		generate_xoso_render_vietlott_game( $game );
		return;
	}
	?>
	<div data-xoso-archive-shell data-archive-type="region" data-region="<?php echo esc_attr( $region ); ?>" data-weekday="<?php echo esc_attr( $weekday ); ?>" data-game="<?php echo esc_attr( $game ); ?>">
		<?php generate_xoso_render_region_results( $region, $archive, $weekday, $game, max( 1, (int) get_query_var( 'paged' ) ) ); ?>
	</div>
	<?php
	if ( 'vietlott' === $region && ! $game && ! Xoso_URLs::selected_date() ) {
		generate_xoso_render_vietlott_others();
	}
	$history = Xoso_Master::history( $game ? Xoso_URLs::product_slug( $game ) : $region );
	if ( ! is_wp_error( $history ) ) {
		Xoso_Master::links( $game ? Xoso_URLs::product_slug( $game ) : $region, $history, 14 );
	}
}

function generate_xoso_render_region_results( $region, $archive, $weekday = '', $game = '', $page = 1, $date = '' ) {
	$date = $date ?: Xoso_URLs::selected_date();
	$config = generate_xoso_region_archive_configs()[ $region ];
	$items = $game
		? array_values( array_filter(
			$archive['items'],
			static function ( $item ) use ( $game ) { return ! empty( $item[ $game ] ); }
		) )
		: $archive['items'];
	if ( get_query_var( 'xu_draw' ) && $game ) {
		$draw = (string) get_query_var( 'xu_draw_id' );
		$day = (string) get_query_var( 'xu_draw_date' );
		$items = array_values( array_filter(
			$items,
			static function ( $item ) use ( $game, $draw, $day ) {
				return (string) ( $item[ $game ]['ky'] ?? '' ) === $draw && ( ! $day || $item['d'] === $day );
			}
		) );
	}
	$per_page = 'xsmb' === $region ? 1 : ( 'vietlott' === $region ? 7 : 3 );
	$filtered = generate_xoso_region_archive_items( $items, $weekday, $page, $date, $per_page );
	?>
	<div class="xp-region-results" data-xoso-archive>
	<?php if ( ! $filtered['items'] ) : ?>
		<p class="xp-live-error"><?php echo $date === generate_xoso_live_clock()->format( 'Y-m-d' ) ? 'Kỳ quay ngày ' . esc_html( generate_xoso_live_date( $date ) ) . ' đang chờ mở thưởng hoặc cập nhật kết quả.' : 'Không tìm thấy kết quả phù hợp với ngày đã chọn.'; ?></p>
	<?php else : ?>
		<?php foreach ( $filtered['items'] as $index => $item ) : ?>
			<?php if ( 'xsmb' === $region ) : ?>
				<?php generate_xoso_render_north( $item, $item['d'] ?? (string) $index, 0 === $index && 1 === (int) $page ); ?>
			<?php elseif ( 'xsmn' === $region || 'xsmt' === $region ) : ?>
				<?php generate_xoso_render_multi_region( $config['api'], $item, $item['d'] ?? (string) $index, 0 === $index ); ?>
			<?php else : ?>
				<div class="xp-vietlott-grid xp-vietlott-archive-day">
				<?php
				foreach ( $game ? array( $game ) : Xoso_URLs::products() as $game_key ) {
					if ( ! empty( $item[ $game_key ] ) ) {
						generate_xoso_render_vietlott( $game_key, $item[ $game_key ] );
					}
				}
				?>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	<?php endif; ?>
	</div>
	<?php if ( 'xsmb' === $region ) : ?>
        <?php if ( $filtered['page'] < $filtered['pages'] ) : ?><nav class="xp-region-pagination" data-xoso-load-more-container><button type="button" data-xoso-load-more="<?php echo esc_attr( $filtered['page'] + 1 ); ?>">Xem thêm kết quả XSMB</button></nav><?php endif; ?>
    <?php elseif ( $filtered['pages'] > 1 ) : ?>
		<nav class="xp-region-pagination" aria-label="Phân trang kết quả">
			<?php if ( $filtered['page'] > 1 ) : ?><button type="button" data-xoso-page="<?php echo esc_attr( $filtered['page'] - 1 ); ?>">← Mới hơn</button><?php endif; ?>
			<span>Trang <?php echo esc_html( $filtered['page'] ); ?>/<?php echo esc_html( $filtered['pages'] ); ?></span>
			<?php if ( $filtered['page'] < $filtered['pages'] ) : ?><button type="button" data-xoso-page="<?php echo esc_attr( $filtered['page'] + 1 ); ?>">Cũ hơn →</button><?php endif; ?>
		</nav>
	<?php endif; ?>
	<?php
}

function generate_xoso_region_rest_response( WP_REST_Request $request ) {
	$region = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'region' ) ) );
	$weekday = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'weekday' ) ) );
	$game = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'game' ) ) );
	$page = max( 1, absint( generate_xoso_scalar_input( $request->get_param( 'page' ), 1 ) ) );
	$date = sanitize_text_field( generate_xoso_scalar_input( $request->get_param( 'date' ) ) );
	$required_weekday = generate_xoso_region_weekday_number( $weekday );
	$date_object = $date
		? DateTimeImmutable::createFromFormat( '!Y-m-d', $date, new DateTimeZone( 'Asia/Ho_Chi_Minh' ) )
		: false;
	if (
		! isset( generate_xoso_region_archive_configs()[ $region ] )
			|| ( $weekday && ! $required_weekday )
			|| ( $game && ! in_array( $game, Xoso_URLs::products(), true ) )
			|| (
				$date
					&& (
						! $date_object
							|| ( $required_weekday && (int) $date_object->format( 'N' ) !== $required_weekday )
					)
			)
	) {
		return new WP_REST_Response( array( 'success' => false, 'message' => 'Bộ lọc không hợp lệ.' ), 400 );
	}
	$result = generate_xoso_get_region_archive( $region );
	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $result->get_error_message() ), 503 );
	}
	ob_start();
	$previous_weekday = get_query_var( 'xoso_weekday' );
	set_query_var( 'xoso_weekday', $weekday );
	generate_xoso_render_region_results( $region, $result['data'], $weekday, $game, $page, $date );
	set_query_var( 'xoso_weekday', $previous_weekday );
	return new WP_REST_Response( array( 'success' => true, 'html' => (string) ob_get_clean() ), 200 );
}

function generate_xoso_register_region_rest_route() {
	register_rest_route( 'xoso/v1', '/region', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'generate_xoso_region_rest_response',
		'permission_callback' => '__return_true',
		'args' => array(
			'region' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'weekday' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'game' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'page' => array( 'default' => 1, 'sanitize_callback' => 'absint', 'validate_callback' => static function ( $value ) {
				return is_numeric( $value ) && (int) $value >= 1 && (int) $value <= 500;
			} ),
			'date' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => 'generate_xoso_rest_validate_date'
			),
		),
	) );
}
add_action( 'rest_api_init', 'generate_xoso_register_region_rest_route' );

function generate_xoso_render_province_result( $region, $province, $label, $item, $instance = '', $show_tools = true ) {
	$codes = generate_xoso_province_codes();
	$code = strtoupper( $codes[ $province ] ?? 'XS' );
	$card_key = sanitize_html_class( $province . '-' . ( $instance ?: 'current' ) );
	$weekday = generate_xoso_live_weekday( $item['d'] ?? '' );
	$prizes = array(
		'g8' => 'G.8',
		'g7' => 'G.7',
		'g6' => 'G.6',
		'g5' => 'G.5',
		'g4' => 'G.4',
		'g3' => 'G.3',
		'g2' => 'G.2',
		'g1' => 'G.1',
		'db' => 'ĐB'
	);
	?>
	<section class="xp-result-card xp-province-result-card" data-xoso-region="<?php echo esc_attr( $card_key ); ?>" aria-labelledby="xp-<?php echo esc_attr( $card_key ); ?>-title">
		<header class="xp-result-card-header">
			<h2 id="xp-<?php echo esc_attr( $card_key ); ?>-title"><a href="<?php echo esc_url( generate_xoso_province_url( $region, $province ) ); ?>"><?php echo esc_html( $code ); ?></a><span class="xp-heading-separator" aria-hidden="true">»</span><span>Xổ số <?php echo esc_html( $label ); ?> <?php echo esc_html( $weekday['label'] ); ?></span><span class="xp-heading-date">Ngày <?php echo esc_html( generate_xoso_live_date( $item['d'] ?? '' ) ); ?></span></h2>
		</header>
		<div class="xp-province-result-grid">
			<table class="xp-result-table xp-result-table-province"><tbody>
			<?php foreach ( $prizes as $key => $prize_label ) : ?>
				<tr class="xp-prize-row xp-prize-row-<?php echo esc_attr( $key ); ?>"><th scope="row"><?php echo xoso_pro_prize_label_html( $key ); ?></th><td><?php generate_xoso_render_prize_numbers( $item['g'][ $key ] ?? array(), $key ); ?></td></tr>
			<?php endforeach; ?>
			</tbody></table>
			<div class="xp-province-loto"><?php generate_xoso_render_stacked_loto_tables( generate_xoso_collect_loto_numbers( $item['g'] ?? array() ), $label ); ?></div>
		</div>
		<?php if ( $show_tools ) : ?>
			<div class="xp-result-tools"><?php generate_xoso_render_digit_filters(); ?></div>
			<?php
			$province_archive = function_exists( 'generate_xoso_get_province_archive' )
				? generate_xoso_get_province_archive( $province )
				: null;
			$province_items = array();
			if (
				is_array( $province_archive )
					&& isset( $province_archive['data']['items'] )
					&& is_array( $province_archive['data']['items'] )
			) {
				$province_items = $province_archive['data']['items'];
			} elseif ( isset( $item['items'] ) && is_array( $item['items'] ) ) {
				$province_items = $item['items'];
			}
			if ( $province_items ) {
				generate_xoso_render_province_special_stats(
					generate_xoso_province_stats_title( $label ),
					$province_items
				);
			}
			?>
			<div class="xp-province-actions"><a href="<?php echo esc_url( generate_xoso_province_url( $region, $province, 'du-doan' ) ); ?>">Dự đoán <?php echo esc_html( $code ); ?></a><a href="<?php echo esc_url( generate_xoso_province_url( $region, $province, 'quay-thu' ) ); ?>">Quay thử <?php echo esc_html( $code ); ?></a><a href="<?php echo esc_url( generate_xoso_province_url( $region, $province, 'lo-gan' ) ); ?>">Lô gan <?php echo esc_html( $code ); ?></a></div>
		<?php endif; ?>
	</section>
	<?php
}

function generate_xoso_render_province_results( $region, $province, $label, $archive, $page = 1, $date = '' ) {
	$date = $date ?: Xoso_URLs::selected_date();
	$filtered = generate_xoso_region_archive_items( $archive['items'], '', $page, $date, 3 );
	?>
	<div class="xp-region-results" data-xoso-archive>
	<?php if ( ! $filtered['items'] ) : ?><p class="xp-live-error"><?php echo $date === generate_xoso_live_clock()->format( 'Y-m-d' ) ? esc_html( $label ) . ' đang chờ mở thưởng hoặc cập nhật kết quả ngày ' . esc_html( generate_xoso_live_date( $date ) ) . '.' : 'Không tìm thấy kết quả tỉnh trong ngày đã chọn.'; ?></p><?php endif; ?>
	<?php
	foreach ( $filtered['items'] as $index => $item ) {
		generate_xoso_render_province_result(
			$region,
			$province,
			$label,
			$item,
			$item['d'] ?? (string) $index,
			0 === $index
		);
	}
	?>
	</div>
	<?php if ( $filtered['pages'] > 1 ) : ?>
	<nav class="xp-region-pagination" aria-label="Phân trang kết quả tỉnh">
		<?php if ( $filtered['page'] > 1 ) : ?><button type="button" data-xoso-page="<?php echo esc_attr( $filtered['page'] - 1 ); ?>">← Mới hơn</button><?php endif; ?>
		<span>Trang <?php echo esc_html( $filtered['page'] ); ?>/<?php echo esc_html( $filtered['pages'] ); ?></span>
		<?php if ( $filtered['page'] < $filtered['pages'] ) : ?><button type="button" data-xoso-page="<?php echo esc_attr( $filtered['page'] + 1 ); ?>">Cũ hơn →</button><?php endif; ?>
	</nav>
	<?php
	endif;
}

function generate_xoso_render_province_archive( $region, $province, $label, $archive ) {
	?>
	<div data-xoso-archive-shell data-archive-type="province" data-region="<?php echo esc_attr( $region ); ?>" data-province="<?php echo esc_attr( $province ); ?>">
		<?php generate_xoso_render_province_results( $region, $province, $label, $archive, max( 1, (int) get_query_var( 'paged' ) ) ); ?>
	</div>
	<?php
	$history = Xoso_Master::history( Xoso_Master::result_scope( $province ) );
	if ( ! is_wp_error( $history ) ) {
		Xoso_Master::links( Xoso_Master::result_scope( $province ), $history, 14 );
	}
}

function generate_xoso_province_rest_response( WP_REST_Request $request ) {
	$region = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'region' ) ) );
	$province = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'province' ) ) );
	$page = max( 1, absint( generate_xoso_scalar_input( $request->get_param( 'page' ), 1 ) ) );
	$date = sanitize_text_field( generate_xoso_scalar_input( $request->get_param( 'date' ) ) );
	$groups = generate_xoso_provinces();
	if ( empty( $groups[ $region ][ $province ] ) || ( $date && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => 'Tỉnh hoặc bộ lọc không hợp lệ.' ), 400 );
	}
	$result = generate_xoso_get_province_archive( $province );
	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $result->get_error_message() ), 503 );
	}
	ob_start();
	generate_xoso_render_province_results(
		$region,
		$province,
		$groups[ $region ][ $province ],
		$result['data'],
		$page,
		$date
	);
	return new WP_REST_Response( array( 'success' => true, 'html' => (string) ob_get_clean() ), 200 );
}

function generate_xoso_register_province_rest_route() {
	register_rest_route( 'xoso/v1', '/province', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'generate_xoso_province_rest_response',
		'permission_callback' => '__return_true',
		'args' => array(
			'region' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'province' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'page' => array( 'default' => 1, 'sanitize_callback' => 'absint', 'validate_callback' => static function ( $value ) {
				return is_numeric( $value ) && (int) $value >= 1 && (int) $value <= 500;
			} ),
			'date' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => 'generate_xoso_rest_validate_date'
			),
		),
	) );
}
add_action( 'rest_api_init', 'generate_xoso_register_province_rest_route' );

function generate_xoso_render_weekday_archive_tabs( $active ) {
	?>
	<nav class="xp-region-tabs xp-weekday-main-tabs" aria-label="Xổ số theo thứ trong tuần">
	<?php foreach ( generate_xoso_weekday_archive_configs() as $key => $config ) : ?>
		<a class="<?php echo $key === $active ? 'xp-is-active' : ''; ?>" href="<?php echo esc_url( generate_xoso_page_link( $config['page_path'] ) ); ?>"><?php echo esc_html( $config['label'] ); ?></a>
	<?php endforeach; ?>
	</nav>
	<?php
}

function generate_xoso_render_weekday_results( $weekday, $archive, $page = 1, $date = '' ) {
	$filtered = generate_xoso_region_archive_items( $archive['items'], '', $page, $date, 1 );
	?>
	<div class="xp-region-results xp-weekday-results" data-xoso-archive>
	<?php if ( ! $filtered['items'] ) : ?><p class="xp-live-error">Không tìm thấy kết quả ba miền trong ngày đã chọn.</p><?php endif; ?>
	<?php foreach ( $filtered['items'] as $index => $item ) : ?>
		<section class="xp-weekday-date-group">
			<div class="xp-weekday-region-cards">
				<?php
				if ( ! empty( $item['regions']['mb'] ) ) {
					generate_xoso_render_north(
						$item['regions']['mb'],
						'all-' . ( $item['d'] ?? $index ),
						0 === $index
					);
				}
				?>
				<?php
				if ( ! empty( $item['regions']['mn'] ) ) {
					generate_xoso_render_multi_region(
						'mn',
						$item['regions']['mn'],
						'all-' . ( $item['d'] ?? $index ),
						0 === $index
					);
				}
				?>
				<?php
				if ( ! empty( $item['regions']['mt'] ) ) {
					generate_xoso_render_multi_region(
						'mt',
						$item['regions']['mt'],
						'all-' . ( $item['d'] ?? $index ),
						0 === $index
					);
				}
				?>
			</div>
		</section>
	<?php endforeach; ?>
	</div>
	<?php if ( $filtered['pages'] > 1 ) : ?>
	<nav class="xp-region-pagination" aria-label="Phân trang xổ số theo thứ">
		<?php if ( $filtered['page'] > 1 ) : ?><button type="button" data-xoso-page="<?php echo esc_attr( $filtered['page'] - 1 ); ?>">← Mới hơn</button><?php endif; ?>
		<span>Trang <?php echo esc_html( $filtered['page'] ); ?>/<?php echo esc_html( $filtered['pages'] ); ?></span>
		<?php if ( $filtered['page'] < $filtered['pages'] ) : ?><button type="button" data-xoso-page="<?php echo esc_attr( $filtered['page'] + 1 ); ?>">Cũ hơn →</button><?php endif; ?>
	</nav>
	<?php
	endif;
}

function generate_xoso_render_weekday_archive( $weekday, $archive ) {
	generate_xoso_render_weekday_archive_tabs( $weekday );
	?>
	<div data-xoso-archive-shell data-archive-type="weekday" data-weekday-all="<?php echo esc_attr( $weekday ); ?>">
		<?php generate_xoso_render_weekday_results( $weekday, $archive, max( 1, (int) get_query_var( 'paged' ) ) ); ?>
	</div>
	<?php
	$history = Xoso_Master::history( 'kqxs' );
	if ( ! is_wp_error( $history ) ) {
		Xoso_Master::links( 'kqxs', $history, 14 );
	}
}

function generate_xoso_weekday_rest_response( WP_REST_Request $request ) {
	$weekday = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'weekday_all' ) ) );
	$page = max( 1, absint( generate_xoso_scalar_input( $request->get_param( 'page' ), 1 ) ) );
	$date = sanitize_text_field( generate_xoso_scalar_input( $request->get_param( 'date' ) ) );
	if (
		! isset( generate_xoso_weekday_archive_configs()[ $weekday ] )
			|| ( $date && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) )
	) {
		return new WP_REST_Response( array( 'success' => false, 'message' => 'Thứ hoặc ngày không hợp lệ.' ), 400 );
	}
	$result = generate_xoso_get_weekday_archive( $weekday );
	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $result->get_error_message() ), 503 );
	}
	ob_start();
	generate_xoso_render_weekday_results( $weekday, $result['data'], $page, $date );
	return new WP_REST_Response( array( 'success' => true, 'html' => (string) ob_get_clean() ), 200 );
}

function generate_xoso_register_weekday_rest_route() {
	register_rest_route( 'xoso/v1', '/weekday', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'generate_xoso_weekday_rest_response',
		'permission_callback' => '__return_true',
		'args' => array(
			'weekday_all' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'page' => array( 'default' => 1, 'sanitize_callback' => 'absint', 'validate_callback' => static function ( $value ) {
				return is_numeric( $value ) && (int) $value >= 1 && (int) $value <= 500;
			} ),
			'date' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => 'generate_xoso_rest_validate_date'
			),
		),
	) );
}
add_action( 'rest_api_init', 'generate_xoso_register_weekday_rest_route' );
