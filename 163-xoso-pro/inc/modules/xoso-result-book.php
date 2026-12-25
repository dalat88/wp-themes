<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_result_book_routes() {
	return array(
		'so-ket-qua' => 'xsmb',
		'so-ket-qua/xsmb-30-ngay' => 'xsmb',
		'so-ket-qua/xsmn-30-ngay' => 'xsmn',
		'so-ket-qua/xsmt-30-ngay' => 'xsmt',
	);
}

function generate_xoso_result_book_child_routes() {
	return array( 'xsmb-30-ngay' => 'xsmb', 'xsmn-30-ngay' => 'xsmn', 'xsmt-30-ngay' => 'xsmt' );
}

function generate_xoso_register_result_book_routes() {
	$parent = generate_xoso_pillar_page( 'so-ket-qua' );
	if ( ! $parent ) {
		return;
	}
	foreach ( generate_xoso_result_book_child_routes() as $slug => $region ) {
		add_rewrite_rule(
			'^so-ket-qua/' . preg_quote( $slug, '#' ) . '/?$',
			'index.php?page_id=' . (int) $parent->ID . '&xoso_result_book=' . $region,
			'top'
		);
	}
}
add_action( 'init', 'generate_xoso_register_result_book_routes', 20 );

function generate_xoso_register_result_book_query_var( $vars ) {
	$vars[] = 'xoso_result_book';
	return $vars;
}
add_filter( 'query_vars', 'generate_xoso_register_result_book_query_var' );

function generate_xoso_disable_result_book_redirect( $redirect_url ) {
	if ( function_exists( 'generate_xoso_has_active_seo_plugin' ) && generate_xoso_has_active_seo_plugin() ) {
		return $redirect_url;
	}
	return get_query_var( 'xoso_result_book' ) ? false : $redirect_url;
}
add_filter( 'redirect_canonical', 'generate_xoso_disable_result_book_redirect' );

function generate_xoso_result_book_url( $region ) {
	return in_array( $region, Xoso_URLs::regions(), true )
		? Xoso_URLs::url( 'so-ket-qua/' . $region )
		: Xoso_URLs::url( 'so-ket-qua' );
}

function generate_xoso_result_book_canonical( $canonical ) {
	$region = sanitize_key( get_query_var( 'xoso_result_book' ) );
	return $region ? generate_xoso_result_book_url( $region ) : $canonical;
}

function generate_xoso_current_result_book_region() {
	$route = sanitize_key( get_query_var( 'xoso_result_book' ) );
	if ( in_array( $route, array( 'xsmb', 'xsmn', 'xsmt' ), true ) ) {
		return $route;
	}
	if ( ! is_page() ) {
		return '';
	}
	$path = trim( (string) get_page_uri( get_queried_object_id() ), '/' );
	$map = generate_xoso_result_book_routes();
	return $map[ $path ] ?? '';
}

function generate_xoso_enqueue_result_book_assets() {
	if ( ! generate_xoso_current_result_book_region() ) {
		return;
	}
	wp_enqueue_style(
		'xp-live',
		get_stylesheet_directory_uri() . '/assets/css/xoso-live.css',
		array( 'xp-layout' ),
		null
	);
	wp_enqueue_style(
		'xp-stats',
		get_stylesheet_directory_uri() . '/assets/css/xoso-stats.css',
		array( 'xp-live' ),
		null
	);
	wp_enqueue_style(
		'xp-result-book',
		get_stylesheet_directory_uri() . '/assets/css/xoso-result-book.css',
		array( 'xp-stats' ),
		null
	);
	generate_xoso_enqueue_result_zoom_asset();
	wp_enqueue_script(
		'xp-stats',
		get_stylesheet_directory_uri() . '/assets/js/xoso-stats.js',
		array(),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_result_book_assets', 35 );

function generate_xoso_result_book_options( $region ) {
	if ( 'xsmb' === $region ) {
		return array( 'mien-bac' => 'Miền Bắc' );
	}
	return generate_xoso_provinces()[ $region ] ?? array();
}

function generate_xoso_render_result_book_page( $region ) {
	$labels = array( 'xsmb' => 'XSMB', 'xsmn' => 'XSMN', 'xsmt' => 'XSMT' );
	$paths = array(
		'xsmb' => 'so-ket-qua/xsmb-30-ngay',
		'xsmn' => 'so-ket-qua/xsmn-30-ngay',
		'xsmt' => 'so-ket-qua/xsmt-30-ngay'
	);
	$options = generate_xoso_result_book_options( $region );
	$scope = sanitize_key( generate_xoso_scalar_input(
		$_POST['tinh'] ?? array_key_first( $options ),
		array_key_first( $options )
	) );
	$scope = isset( $options[ $scope ] ) ? $scope : array_key_first( $options );
	$limit = absint( generate_xoso_scalar_input( $_POST['ky'] ?? get_query_var( 'xu_period' ) ?: 30, 30 ) );
	$limit = in_array( $limit, array( 15, 30, 45, 60 ), true ) ? $limit : 30;
	$result = generate_xoso_get_province_archive( $scope );
	?>
	<nav class="xp-book-tabs" aria-label="Sổ kết quả theo miền">
		<?php foreach ( $paths as $key => $path ) : ?><a href="<?php echo esc_url( generate_xoso_result_book_url( $key ) ); ?>"<?php echo $key === $region ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $labels[ $key ] ); ?></a><?php endforeach; ?>
	</nav>
	<form class="xp-book-filter" data-xoso-book-filter data-book-region="<?php echo esc_attr( $region ); ?>" method="post" action="<?php echo esc_url( generate_xoso_result_book_url( $region ) ); ?>">
		<?php if ( count( $options ) > 1 ) : ?>
		<label>Chọn tỉnh<select name="tinh"><?php foreach ( $options as $slug => $label ) : ?><option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $scope, $slug ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></label>
		<?php endif; ?>
		<label>Số kỳ<select name="ky"><?php foreach ( array( 15, 30, 45, 60 ) as $period ) : ?><option value="<?php echo esc_attr( $period ); ?>" <?php selected( $limit, $period ); ?>><?php echo esc_html( $period ); ?> kỳ</option><?php endforeach; ?></select></label>
		<noscript><button type="submit">Xem kết quả</button></noscript>
	</form>
	<section class="xp-stats-card xp-book-card">
		<header><span>SỔ KẾT QUẢ</span><h2><?php echo esc_html( $labels[ $region ] . ' - ' . $limit . ' kỳ' . ( 'xsmb' === $region ? '' : ' - ' . $options[ $scope ] ) ); ?></h2></header>
		<?php
		if ( is_wp_error( $result ) ) {
			echo '<p class="xp-stats-empty">' . esc_html( $result->get_error_message() ) . '</p>';
		} else {
			$items = array_slice( generate_xoso_stats_items( $result['data'] ), 0, $limit );
			if ( $items ) {
				echo '<p class="xp-route-meta">Từ '
					. esc_html( generate_xoso_live_date( $items[ count( $items ) - 1 ]['d'] ) ) . ' đến '
					. esc_html( generate_xoso_live_date( $items[0]['d'] ) ) . '</p>';
			}

			generate_xoso_render_stats_result_book( $items );
		}
		?>
	</section>
	<?php
}
