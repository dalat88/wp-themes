<?php
defined( 'ABSPATH' ) || exit;

const CKDD_COVER_PLACES = [ 'tr' => 'Góc trên phải', 'br' => 'Góc dưới phải', 'tl' => 'Góc trên trái' ];

if ( ! is_admin() ) {
	return;
}

const CKDD_OPTIONS = [
	'ckdd_brand'           => [ 'Chữ logo', 'text', 'CAKHIA ĐỐI ĐẦU', '' ],
	'ckdd_brand_full'      => [ 'Tên thương hiệu', 'text', 'CaKhia Đối Đầu', '' ],
	'ckdd_home_title'      => [ 'Tiêu đề SEO trang chủ', 'text', '', 'Để trống để dùng tiêu đề có sẵn.' ],
	'ckdd_home_desc'       => [ 'Mô tả SEO trang chủ', 'textarea', '', 'Để trống để dùng mô tả có sẵn.' ],
	'ckdd_cover_pos'       => [ 'Che logo cũ trong luồng video', 'select', 'tr', '' ],
	'ckdd_fallback_stream' => [ 'Link phát dự phòng', 'url', '', 'Địa chỉ m3u8 hoặc iframe. Để trống nếu không dùng.' ],
	'ckdd_email'           => [ 'Email liên hệ', 'email', '', 'Hiện ở trang Liên hệ.' ],
	'ckdd_telegram'        => [ 'Link Telegram', 'url', '', '' ],
	'ckdd_facebook'        => [ 'Link Facebook', 'url', '', '' ],
];

add_filter( 'ckdd_admin_screens', fn( $screens ) => $screens + [
	'ckdd-look'   => [ 'label' => 'Giao diện', 'lead' => 'Tên thương hiệu, SEO trang chủ, luồng phát và kênh liên hệ.', 'icon' => 'art', 'order' => 10, 'render' => 'ckdd_look_screen' ],
] );

ckdd_admin_post( 'ckdd_look', 'ckdd-look', function () {
	$in = wp_unslash( $_POST );
	foreach ( CKDD_OPTIONS as $key => [ , $type, $default ] ) {
		$value = trim( (string) ( $in[ $key ] ?? '' ) );
		$value = match ( $type ) {
			'email'  => sanitize_email( $value ),
			'url'    => esc_url_raw( $value ),
			'select' => isset( CKDD_COVER_PLACES[ $value ] ) ? $value : $default,
			default  => sanitize_text_field( $value ),
		};
		'' === $value || $value === $default ? remove_theme_mod( $key ) : set_theme_mod( $key, $value );
	}
	ckdd_purge_page_cache();
	return 'Đã lưu.';
} );


add_action( 'ckdd_admin_flushed', 'ckdd_purge_page_cache' );

function ckdd_look_field( string $key, string $label, string $type, string $default, string $hint ): string {
	$value = (string) get_theme_mod( $key, $default );
	$attrs = ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"';
	if ( 'textarea' === $type ) {
		$field = '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$field = '<select' . $attrs . '>';
		foreach ( CKDD_COVER_PLACES as $id => $name ) {
			$field .= '<option value="' . $id . '"' . selected( $value, $id, false ) . '>' . esc_html( $name ) . '</option>';
		}
		$field .= '</select>';
	} else {
		$field = '<input' . $attrs . ' type="' . $type . '" class="regular-text" value="' . esc_attr( $value ) . '">';
	}
	return '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>' . $field . ( $hint ? '<p class="description">' . esc_html( $hint ) . '</p>' : '' ) . '</td></tr>';
}

function ckdd_look_screen(): void {
	$rows = '';
	foreach ( CKDD_OPTIONS as $key => $f ) {
		$rows .= ckdd_look_field( $key, ...$f );
	}
	ckdd_admin_card( 'Thương hiệu và luồng phát', '', ckdd_admin_form( 'ckdd_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>' ) );
}

