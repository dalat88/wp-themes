<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_print_agency_defaults() {
	return apply_filters( 'generate_xoso_print_agency', array(
		'name' => 'Đại lý KQXS Lộc Phát',
		'address' => '77 Trần Nhân Tôn, P. 9, Q. 5, Thành phố HCM',
		'phone' => '090xxxxxxx'
	) );
}

function generate_xoso_print_regions() {
	return array( 'xsmb' => 'Miền Bắc', 'xsmt' => 'Miền Trung', 'xsmn' => 'Miền Nam' );
}

function generate_xoso_is_print_page() {
	if ( function_exists( 'generate_xoso_current_utility' ) && 'print' === generate_xoso_current_utility() ) {
		return true;
	}
	return is_page() && 'in-ve-do' === trim( (string) get_page_uri( get_queried_object_id() ), '/' );
}

function generate_xoso_print_body_class( $classes ) {
	if ( generate_xoso_is_print_page() ) {
		$classes[] = 'xp-print-utility';
	}
	return $classes;
}
generate_xoso_add_after_parent( 'body_class', 'generate_xoso_print_body_class' );

function generate_xoso_enqueue_print_assets() {
	if ( ! generate_xoso_is_print_page() ) {
		return;
	}
	wp_enqueue_style(
		'xp-utilities',
		get_stylesheet_directory_uri() . '/assets/css/xoso-utilities.css',
		array( 'xp-layout' ),
		null
	);
	wp_enqueue_style(
		'xp-print-ticket',
		get_stylesheet_directory_uri() . '/assets/css/xoso-print-ticket.css',
		array( 'xp-utilities' ),
		null
	);
	wp_enqueue_script(
		'xp-print-ticket',
		get_stylesheet_directory_uri() . '/assets/js/xoso-print-ticket.js',
		array(),
		null,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	wp_localize_script( 'xp-print-ticket', 'xpPrint', array(
		'endpoint' => esc_url_raw( rest_url( 'xoso/v1/print-ticket' ) )
	) );
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_print_assets', 45 );

function generate_xoso_render_print_page() {
	$requested_region = sanitize_key( generate_xoso_scalar_input( $_GET['mien'] ?? 'xsmb', 'xsmb' ) );
	$requested_date = sanitize_text_field( generate_xoso_scalar_input( $_GET['ngay'] ?? '' ) );
	$data = generate_xoso_get_print_data( $requested_region, $requested_date );
	if ( is_wp_error( $data ) ) {
		$data = array( 'region' => 'xsmb', 'label' => 'Miền Bắc', 'date' => '', 'dates' => array(), 'item' => array() );
	}
	$agency = generate_xoso_print_agency_defaults();
	$empty_agency = array( 'name' => '', 'address' => '', 'phone' => '' );
	?>
	<section class="xp-print-page">
		<header class="xp-print-page-intro">
			<h2 class="xp-print-page-title" data-print-title>In vé dò - Kết quả xổ số <?php echo esc_html( $data['label'] ); ?> ngày <?php echo esc_html( generate_xoso_live_date( $data['date'] ) ); ?></h2>
			<section class="xp-agency-information xp-agency-editor" aria-labelledby="xp-agency-title">
				<h2 id="xp-agency-title">Thông tin đại lý</h2>
				<div><label>Tên đại lý<input type="text" value="" placeholder="<?php echo esc_attr( $agency['name'] ); ?>" data-agency-input="name"></label><label>Số điện thoại<input type="text" value="" placeholder="<?php echo esc_attr( $agency['phone'] ); ?>" data-agency-input="phone"></label><label class="xp-is-wide">Địa chỉ<input type="text" value="" placeholder="<?php echo esc_attr( $agency['address'] ); ?>" data-agency-input="address"></label></div>
			</section>
			<div class="xp-print-options" aria-label="Tùy chọn in vé dò">
				<label>Miền<select data-ticket-region><?php foreach ( generate_xoso_print_regions() as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>"<?php selected( $data['region'], $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></label>
				<label>Ngày<select data-ticket-date><?php foreach ( $data['dates'] as $date ) : ?><option value="<?php echo esc_attr( $date ); ?>"<?php selected( $data['date'], $date ); ?>><?php echo esc_html( generate_xoso_live_date( $date ) ); ?></option><?php endforeach; ?></select></label>
				<button type="button" data-ticket-load>Xem bảng</button>
				<span class="xp-print-layouts" role="group" aria-label="Số bảng trên giấy A4"><button type="button" data-ticket-layout="1" aria-pressed="true">1 bảng/A4</button><button type="button" data-ticket-layout="4" aria-pressed="false">4 bảng/A4</button><button type="button" data-ticket-layout="6" aria-pressed="false">6 bảng/A4</button></span>
				<button type="button" class="xp-print-now" data-ticket-print>In ngay</button>
			</div>
		</header>
		<div data-print-output><?php generate_xoso_render_print_sheet( $data, $empty_agency ); ?></div>
	</section>
	<?php
}

function generate_xoso_get_print_data( $region, $date = '' ) {
	$region = sanitize_key( $region );
	if ( ! isset( generate_xoso_print_regions()[ $region ] ) ) {
		return new WP_Error( 'xoso_print_region', 'Miền xổ số không hợp lệ.' );
	}
	$result = generate_xoso_get_region_archive( $region );
	if ( is_wp_error( $result ) ) {
		return $result;
	}
	$items = array_values( array_filter( (array) ( $result['data']['items'] ?? array() ), 'is_array' ) );
	usort( $items, static function ( $a, $b ) {
		return strcmp( (string) ( $b['d'] ?? '' ), (string) ( $a['d'] ?? '' ) );
	} );
	$dates = array_values( array_unique( array_filter( array_column( $items, 'd' ) ) ) );
	if ( ! $date || ! in_array( $date, $dates, true ) ) {
		$date = $dates[0] ?? '';
	}
	$matches = array_values( array_filter(
		$items,
		static function ( $item ) use ( $date ) { return ( $item['d'] ?? '' ) === $date; }
	) );
	return array(
		'region' => $region,
		'label' => generate_xoso_print_regions()[ $region ],
		'date' => $date,
		'dates' => $dates,
		'item' => $matches[0] ?? array()
	);
}

function generate_xoso_render_print_ticket_table( $region, $item ) {
	if ( 'xsmb' === $region ) {
		$prizes = array(
			'db' => 'ĐB',
			'g1' => 'G.1',
			'g2' => 'G.2',
			'g3' => 'G.3',
			'g4' => 'G.4',
			'g5' => 'G.5',
			'g6' => 'G.6',
			'g7' => 'G.7'
		);
		echo '<table class="xp-print-result-table"><tbody>';
		foreach ( $prizes as $key => $label ) {
			echo '<tr class="xp-ticket-prize-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $label )
				. '</th><td>';
			foreach ( (array) ( $item['pr'][ $key ] ?? array() ) as $number ) {
				echo '<b>' . esc_html( (string) $number ) . '</b>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
		return;
	}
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
	$provinces = (array) ( $item['ps'] ?? array() );
	echo '<table class="xp-print-result-table xp-print-result-table-multi"><thead><tr><th>Giải</th>';
	foreach ( $provinces as $province ) {
		echo '<th>' . esc_html( generate_xoso_live_place_label( $province['i'] ?? '' ) ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $prizes as $key => $label ) {
		echo '<tr class="xp-ticket-prize-' . esc_attr( $key ) . '"><th scope="row">' . esc_html( $label ) . '</th>';
		foreach ( $provinces as $province ) {
			echo '<td>';
			foreach ( (array) ( $province['g'][ $key ] ?? array() ) as $number ) {
				echo '<b>' . esc_html( (string) $number ) . '</b>';
			}
			echo '</td>';
		}
		echo '</tr>';
	}
	echo '</tbody></table>';
}

function generate_xoso_render_print_sheet( $data, $agency ) {
	if ( empty( $data['item'] ) ) {
		echo '<p class="xp-print-error">Không tìm thấy kết quả phù hợp.</p>';
		return;
	}
	$weekday = generate_xoso_live_weekday( $data['date'] );
	$label = (string) $data['label'];
	$label_upper = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $label, 'UTF-8' ) : strtoupper( $label );
	?>
	<div class="xp-ticket-sheet" data-ticket-sheet data-layout="1">
	<?php for ( $copy = 1; $copy <= 6; ++$copy ) : ?>
		<article class="xp-check-ticket<?php echo 'xsmb' === $data['region'] ? '' : ' is-multi-region'; ?>">
			<header><strong data-agency-output="name"><?php echo esc_html( $agency['name'] ); ?></strong><span>ĐT: <b data-agency-output="phone"><?php echo esc_html( $agency['phone'] ); ?></b></span></header>
			<h2>KẾT QUẢ XỔ SỐ <?php echo esc_html( $label_upper ); ?></h2>
			<p class="xp-check-ticket-date"><?php echo esc_html( $weekday['label'] ); ?>, ngày <?php echo esc_html( generate_xoso_live_date( $data['date'] ) ); ?></p>
			<?php generate_xoso_render_print_ticket_table( $data['region'], $data['item'] ); ?>
			<footer data-agency-output="address"><?php echo esc_html( $agency['address'] ); ?></footer>
		</article>
	<?php endfor; ?>
	</div>
	<?php
}

function generate_xoso_print_rest_response( WP_REST_Request $request ) {
	$region = sanitize_key( generate_xoso_scalar_input( $request->get_param( 'region' ) ) );
	$date = sanitize_text_field( generate_xoso_scalar_input( $request->get_param( 'date' ) ) );
	$date_object = $date
		? DateTimeImmutable::createFromFormat( '!Y-m-d', $date, new DateTimeZone( 'Asia/Ho_Chi_Minh' ) )
		: false;
	if ( ! isset( generate_xoso_print_regions()[ $region ] ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => 'Miền xổ số không hợp lệ.' ), 400 );
	}
	if ( $date && ( ! $date_object || $date_object->format( 'Y-m-d' ) !== $date ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => 'Ngày không hợp lệ.' ), 400 );
	}
	$data = generate_xoso_get_print_data( $region, $date );
	if ( is_wp_error( $data ) ) {
		return new WP_REST_Response( array( 'success' => false, 'message' => $data->get_error_message() ), 503 );
	}
	ob_start();
	generate_xoso_render_print_sheet( $data, array( 'name' => '', 'address' => '', 'phone' => '' ) );
	$html = ob_get_clean();
	return new WP_REST_Response(
		array(
			'success' => true,
			'html' => $html,
			'region' => $data['region'],
			'label' => $data['label'],
			'date' => $data['date'],
			'date_label' => generate_xoso_live_date( $data['date'] ),
			'dates' => $data['dates']
		),
		200
	);
}

function generate_xoso_register_print_rest_route() {
	register_rest_route( 'xoso/v1', '/print-ticket', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'generate_xoso_print_rest_response',
		'permission_callback' => '__return_true',
		'args' => array(
			'region' => array(
				'required' => true,
				'sanitize_callback' => 'sanitize_key',
				'validate_callback' => 'generate_xoso_rest_validate_key'
			),
			'date' => array(
				'default' => '',
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => 'generate_xoso_rest_validate_date'
			),
		),
	) );
}
add_action( 'rest_api_init', 'generate_xoso_register_print_rest_route' );
