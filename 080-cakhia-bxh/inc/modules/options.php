<?php
defined( 'ABSPATH' ) || exit;

const CKBX_COVER_PLACES = [ 'tr' => 'Góc trên phải', 'br' => 'Góc dưới phải', 'tl' => 'Góc trên trái' ];

if ( ! is_admin() ) {
	return;
}

const CKBX_OPTIONS = [
	'ckbx_brand'           => [ 'Chữ logo', 'text', 'CAKHIA BXH', '' ],
	'ckbx_brand_full'      => [ 'Tên thương hiệu', 'text', 'CaKhia BXH', '' ],
	'ckbx_home_title'      => [ 'Tiêu đề SEO trang chủ', 'text', '', 'Để trống để dùng tiêu đề có sẵn.' ],
	'ckbx_home_desc'       => [ 'Mô tả SEO trang chủ', 'textarea', '', 'Để trống để dùng mô tả có sẵn.' ],
	'ckbx_cover_pos'       => [ 'Che logo cũ trong luồng video', 'select', 'tr', '' ],
	'ckbx_fallback_stream' => [ 'Link phát dự phòng', 'url', '', 'Địa chỉ m3u8 hoặc iframe. Để trống nếu không dùng.' ],
	'ckbx_email'           => [ 'Email liên hệ', 'email', '', 'Hiện ở trang Liên hệ.' ],
	'ckbx_telegram'        => [ 'Link Telegram', 'url', '', '' ],
	'ckbx_facebook'        => [ 'Link Facebook', 'url', '', '' ],
];

add_filter( 'ckbx_admin_screens', fn( $screens ) => $screens + [
	'ckbx-look'   => [ 'label' => 'Giao diện', 'lead' => 'Tên thương hiệu, SEO trang chủ, luồng phát và kênh liên hệ.', 'icon' => 'art', 'order' => 10, 'render' => 'ckbx_look_screen' ],
] );

ckbx_admin_post( 'ckbx_look', 'ckbx-look', function () {
	$in = wp_unslash( $_POST );
	foreach ( CKBX_OPTIONS as $key => [ , $type, $default ] ) {
		$value = trim( (string) ( $in[ $key ] ?? '' ) );
		$value = match ( $type ) {
			'email'  => sanitize_email( $value ),
			'url'    => esc_url_raw( $value ),
			'select' => isset( CKBX_COVER_PLACES[ $value ] ) ? $value : $default,
			default  => sanitize_text_field( $value ),
		};
		'' === $value || $value === $default ? remove_theme_mod( $key ) : set_theme_mod( $key, $value );
	}
	ckbx_purge_page_cache();
	return 'Đã lưu.';
} );


add_action( 'ckbx_admin_flushed', 'ckbx_purge_page_cache' );

function ckbx_look_field( string $key, string $label, string $type, string $default, string $hint ): string {
	$value = (string) get_theme_mod( $key, $default );
	$attrs = ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"';
	if ( 'textarea' === $type ) {
		$field = '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$field = '<select' . $attrs . '>';
		foreach ( CKBX_COVER_PLACES as $id => $name ) {
			$field .= '<option value="' . $id . '"' . selected( $value, $id, false ) . '>' . esc_html( $name ) . '</option>';
		}
		$field .= '</select>';
	} else {
		$field = '<input' . $attrs . ' type="' . $type . '" class="regular-text" value="' . esc_attr( $value ) . '">';
	}
	return '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>' . $field . ( $hint ? '<p class="description">' . esc_html( $hint ) . '</p>' : '' ) . '</td></tr>';
}

function ckbx_look_screen(): void {
	$rows = '';
	foreach ( CKBX_OPTIONS as $key => $f ) {
		$rows .= ckbx_look_field( $key, ...$f );
	}
	ckbx_admin_card( 'Thương hiệu và luồng phát', '', ckbx_admin_form( 'ckbx_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>' ) );
}

