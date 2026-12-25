<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_result_navigation_allowed_html() {
	return array(
		'ul' => array( 'class' => true ),
		'li' => array( 'class' => true ),
		'a' => array( 'href' => true, 'title' => true, 'target' => true, 'rel' => true, 'class' => true, ),
	);
}

function generate_xoso_result_navigation_list( $items ) {
	return '<ul>' . "\n\t" . implode( "\n\t", $items ) . "\n</ul>";
}

function xoso_pro_navigation_item( $text, $url ) {
	$prefix = 'Xem ';
	if ( preg_match( '/^(Theo dõi|Tra cứu|Xem lại|Xem|Cập nhật|Trải nghiệm)\s+(.+)$/u', $text, $match ) ) {
		$prefix = $match[1] . ' ';
		$text = $match[2];
	}
	return '<li>' . esc_html( $prefix ) . '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a></li>';
}

function generate_xoso_result_navigation_defaults() {
	$blocks = array();
	foreach ( array( 'mb' => 'Bắc', 'mn' => 'Nam', 'mt' => 'Trung' ) as $region => $label ) {
		$code = 'XS' . strtoupper( $region );
		$rows = array(
			array( 'Theo dõi kết quả xổ số miền ' . $label . ' hôm nay', generate_xoso_page_link(
				'xs' . $region . '-xo-so-mien-' . array( 'mb' => 'bac', 'mn' => 'nam', 'mt' => 'trung' )[ $region ]
			) ),
			array(
				'Tra cứu thống kê lô gan miền ' . $label,
				Xoso_Statistics40::url( 'lo-gan', $region === 'mb' ? 'mien-bac' : '' )
					. ( $region === 'mb' ? '' : '#xs' . $region )
			),
			array(
				'Xem tần suất xuất hiện các cặp số ' . $code,
				Xoso_Statistics40::url( 'tan-suat-cap', $region === 'mb' ? 'mien-bac' : '' )
					. ( $region === 'mb' ? '' : '#xs' . $region )
			),
			'mb' === $region
				? array( 'Thống kê giải đặc biệt miền Bắc', Xoso_Statistics40::url( 'giai-dac-biet', 'mien-bac' ) )
				: array( 'Cập nhật lịch mở thưởng các đài miền ' . $label, '#lich-xo-so' ),
			array( 'Trải nghiệm quay thử xổ số miền ' . $label, generate_xoso_page_link( 'quay-thu-xs' . $region ) ),
			array( 'Xem lại kho kết quả ' . $code, generate_xoso_result_book_url( 'xs' . $region ) ),
		);
		$items = array();
		foreach ( $rows as $row ) {
			$items[] = xoso_pro_navigation_item( $row[0], $row[1] );
		}
		$blocks[ $region ] = generate_xoso_result_navigation_list( $items );
	}
	$rows = array(
		array( 'Kết quả Vietlott hôm nay', generate_xoso_page_link( 'vietlott' ) ),
		array( 'Kết quả Mega 6/45', generate_xoso_vietlott_game_url( 'mega645' ) ),
		array( 'Kết quả Power 6/55', generate_xoso_vietlott_game_url( 'power655' ) ),
		array( 'Lịch mở thưởng Vietlott', generate_xoso_page_link( 'vietlott' ) . '#xp-lich-mo-thuong-vietlott' ),
		array( 'Thống kê tần suất số Vietlott', generate_xoso_page_link( 'thong-ke/mega-6-45' ) ),
		array( 'Tra cứu Vietlott theo kỳ', generate_xoso_page_link( 'vietlott' ) . '#xp-tra-cuu-vietlott' ),
	);
	$items = array();
	foreach ( $rows as $row ) {
		$items[] = xoso_pro_navigation_item( $row[0], $row[1] );
	}
	$blocks['vietlott'] = generate_xoso_result_navigation_list( $items );
	return $blocks;
}

function generate_xoso_sanitize_result_navigation_block( $markup, $fallback = '' ) {
	$markup = trim( (string) $markup );
	$markup = wp_kses( $markup, generate_xoso_result_navigation_allowed_html() );
	$items = array();
	if ( preg_match_all( '#<li(?:\s[^>]*)?>.*?</li>#is', $markup, $matches ) ) {
		$items = array_slice( $matches[0], 0, 10 );
	}
	if ( ! $items && $fallback ) {
		return generate_xoso_sanitize_result_navigation_block( $fallback );
	}
	return $items ? generate_xoso_result_navigation_list( $items ) : '';
}

function generate_xoso_sanitize_result_navigation_blocks( $value ) {
	$value = is_array( $value ) ? $value : array();
	$defaults = generate_xoso_result_navigation_defaults();
	$clean = array();
	foreach ( $defaults as $region => $fallback ) {
		$clean[ $region ] = generate_xoso_sanitize_result_navigation_block( $value[ $region ] ?? '', $fallback );
	}
	return $clean;
}

function generate_xoso_result_navigation_markup( $region ) {
	$region = sanitize_key( $region );
	$defaults = generate_xoso_result_navigation_defaults();
	if ( ! isset( $defaults[ $region ] ) ) {
		return '';
	}
	$saved = (array) get_option( 'generate_xoso_result_navigation_blocks', array() );
	$markup = isset( $saved[ $region ] ) ? $saved[ $region ] : $defaults[ $region ];
	return generate_xoso_sanitize_result_navigation_block( $markup, $defaults[ $region ] );
}

function generate_xoso_register_result_navigation_setting() {
	register_setting(
		'generate_xoso_result_navigation',
		'generate_xoso_result_navigation_blocks',
		array(
			'type' => 'array',
			'sanitize_callback' => 'generate_xoso_sanitize_result_navigation_blocks',
			'default' => generate_xoso_result_navigation_defaults(),
		)
	);
}
add_action( 'admin_init', 'generate_xoso_register_result_navigation_setting' );

add_filter( 'xp_admin_screens', static fn( $screens ) => $screens + array(
	'xp-links' => array( 'label' => 'Khối Xem thêm', 'lead' => 'Danh sách liên kết dưới bảng kết quả của từng miền.', 'icon' => 'admin-links', 'order' => 20, 'render' => 'generate_xoso_render_result_navigation_settings_page' ),
) );

function generate_xoso_render_result_navigation_settings_page() {
	$labels = array(
		'mb' => 'Miền Bắc (MB)',
		'mn' => 'Miền Nam (MN)',
		'mt' => 'Miền Trung (MT)',
		'vietlott' => 'Vietlott',
	);
	$saved = wp_parse_args(
		(array) get_option( 'generate_xoso_result_navigation_blocks', array() ),
		generate_xoso_result_navigation_defaults()
	);
	?>
	<section class="xp-backend-card">
		<h2>Liên kết theo miền</h2>
		<p class="xp-backend-hint">Mỗi ô là một khối <code>&lt;ul&gt;</code>, dùng được <code>ul</code>, <code>li</code>, <code>a</code>, tối đa 10 dòng <code>li</code>.</p>
		<form action="options.php" method="post">
			<?php settings_fields( 'generate_xoso_result_navigation' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
				<?php foreach ( $labels as $region => $label ) : ?>
					<tr>
						<th scope="row"><label for="xp-result-navigation-<?php echo esc_attr( $region ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<textarea class="large-text code" id="xp-result-navigation-<?php echo esc_attr( $region ); ?>" name="generate_xoso_result_navigation_blocks[<?php echo esc_attr( $region ); ?>]" rows="10" spellcheck="false"><?php echo esc_textarea( $saved[ $region ] ); ?></textarea>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php submit_button( 'Lưu khối Xem thêm' ); ?>
		</form>
	</section>
	<?php
}
