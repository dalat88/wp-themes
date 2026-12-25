<?php
defined( 'ABSPATH' ) || exit;

const CKAR_COVER_PLACES = [ 'tr' => 'Góc trên phải', 'br' => 'Góc dưới phải', 'tl' => 'Góc trên trái' ];

if ( ! is_admin() ) {
	return;
}

const CKAR_OPTIONS = [
	'ckar_brand'           => [ 'Chữ logo', 'text', 'CAKHIA ARENA', '' ],
	'ckar_brand_full'      => [ 'Tên thương hiệu', 'text', 'CaKhia Arena', '' ],
	'ckar_home_title'      => [ 'Tiêu đề SEO trang chủ', 'text', '', 'Để trống để dùng tiêu đề có sẵn.' ],
	'ckar_home_desc'       => [ 'Mô tả SEO trang chủ', 'textarea', '', 'Để trống để dùng mô tả có sẵn.' ],
	'ckar_cover_pos'       => [ 'Che logo cũ trong luồng video', 'select', 'tr', '' ],
	'ckar_fallback_stream' => [ 'Link phát dự phòng', 'url', '', 'Địa chỉ m3u8 hoặc iframe. Để trống nếu không dùng.' ],
	'ckar_email'           => [ 'Email liên hệ', 'email', '', 'Hiện ở trang Liên hệ.' ],
	'ckar_telegram'        => [ 'Link Telegram', 'url', '', '' ],
	'ckar_facebook'        => [ 'Link Facebook', 'url', '', '' ],
];

add_filter( 'ckar_admin_screens', fn( $screens ) => $screens + [
	'ckar-look'   => [ 'label' => 'Giao diện', 'lead' => 'Tên thương hiệu, SEO trang chủ, luồng phát và kênh liên hệ.', 'icon' => 'art', 'order' => 10, 'render' => 'ckar_look_screen' ],
] );

ckar_admin_post( 'ckar_look', 'ckar-look', function () {
	$in = wp_unslash( $_POST );
	foreach ( CKAR_OPTIONS as $key => [ , $type, $default ] ) {
		$value = trim( (string) ( $in[ $key ] ?? '' ) );
		$value = match ( $type ) {
			'email'  => sanitize_email( $value ),
			'url'    => esc_url_raw( $value ),
			'select' => isset( CKAR_COVER_PLACES[ $value ] ) ? $value : $default,
			default  => sanitize_text_field( $value ),
		};
		'' === $value || $value === $default ? remove_theme_mod( $key ) : set_theme_mod( $key, $value );
	}
	ckar_purge_page_cache();
	return 'Đã lưu.';
} );


add_action( 'ckar_admin_flushed', 'ckar_purge_page_cache' );

function ckar_look_field( string $key, string $label, string $type, string $default, string $hint ): string {
	$value = (string) get_theme_mod( $key, $default );
	$attrs = ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"';
	if ( 'textarea' === $type ) {
		$field = '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$field = '<select' . $attrs . '>';
		foreach ( CKAR_COVER_PLACES as $id => $name ) {
			$field .= '<option value="' . $id . '"' . selected( $value, $id, false ) . '>' . esc_html( $name ) . '</option>';
		}
		$field .= '</select>';
	} else {
		$field = '<input' . $attrs . ' type="' . $type . '" class="regular-text" value="' . esc_attr( $value ) . '">';
	}
	return '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>' . $field . ( $hint ? '<p class="description">' . esc_html( $hint ) . '</p>' : '' ) . '</td></tr>';
}

function ckar_look_screen(): void {
	$rows = '';
	foreach ( CKAR_OPTIONS as $key => $f ) {
		$rows .= ckar_look_field( $key, ...$f );
	}
	ckar_admin_card( 'Thương hiệu và luồng phát', '', ckar_admin_form( 'ckar_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>' ) );
}

