<?php
defined( 'ABSPATH' ) || exit;

const CKTS_COVER_PLACES = [ 'tr' => 'Góc trên phải', 'br' => 'Góc dưới phải', 'tl' => 'Góc trên trái' ];

if ( ! is_admin() ) {
	return;
}

const CKTS_OPTIONS = [
	'ckts_brand'           => [ 'Chữ logo', 'text', 'CAKHIA 360', '' ],
	'ckts_brand_full'      => [ 'Tên thương hiệu', 'text', 'CaKhia 360', '' ],
	'ckts_home_title'      => [ 'Tiêu đề SEO trang chủ', 'text', '', 'Để trống để dùng tiêu đề có sẵn.' ],
	'ckts_home_desc'       => [ 'Mô tả SEO trang chủ', 'textarea', '', 'Để trống để dùng mô tả có sẵn.' ],
	'ckts_cover_pos'       => [ 'Che logo cũ trong luồng video', 'select', 'tr', '' ],
	'ckts_fallback_stream' => [ 'Link phát dự phòng', 'url', '', 'Địa chỉ m3u8 hoặc iframe. Để trống nếu không dùng.' ],
	'ckts_email'           => [ 'Email liên hệ', 'email', '', 'Hiện ở trang Liên hệ.' ],
	'ckts_telegram'        => [ 'Link Telegram', 'url', '', '' ],
	'ckts_facebook'        => [ 'Link Facebook', 'url', '', '' ],
];

add_filter( 'ckts_admin_screens', fn( $screens ) => $screens + [
	'ckts-look'   => [ 'label' => 'Giao diện', 'lead' => 'Tên thương hiệu, SEO trang chủ, luồng phát và kênh liên hệ.', 'icon' => 'art', 'order' => 10, 'render' => 'ckts_look_screen' ],
] );

ckts_admin_post( 'ckts_look', 'ckts-look', function () {
	$in = wp_unslash( $_POST );
	foreach ( CKTS_OPTIONS as $key => [ , $type, $default ] ) {
		$value = trim( (string) ( $in[ $key ] ?? '' ) );
		$value = match ( $type ) {
			'email'  => sanitize_email( $value ),
			'url'    => esc_url_raw( $value ),
			'select' => isset( CKTS_COVER_PLACES[ $value ] ) ? $value : $default,
			default  => sanitize_text_field( $value ),
		};
		'' === $value || $value === $default ? remove_theme_mod( $key ) : set_theme_mod( $key, $value );
	}
	ckts_purge_page_cache();
	return 'Đã lưu.';
} );


add_action( 'ckts_admin_flushed', 'ckts_purge_page_cache' );

function ckts_look_field( string $key, string $label, string $type, string $default, string $hint ): string {
	$value = (string) get_theme_mod( $key, $default );
	$attrs = ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"';
	if ( 'textarea' === $type ) {
		$field = '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$field = '<select' . $attrs . '>';
		foreach ( CKTS_COVER_PLACES as $id => $name ) {
			$field .= '<option value="' . $id . '"' . selected( $value, $id, false ) . '>' . esc_html( $name ) . '</option>';
		}
		$field .= '</select>';
	} else {
		$field = '<input' . $attrs . ' type="' . $type . '" class="regular-text" value="' . esc_attr( $value ) . '">';
	}
	return '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>' . $field . ( $hint ? '<p class="description">' . esc_html( $hint ) . '</p>' : '' ) . '</td></tr>';
}

function ckts_look_screen(): void {
	$rows = '';
	foreach ( CKTS_OPTIONS as $key => $f ) {
		$rows .= ckts_look_field( $key, ...$f );
	}
	ckts_admin_card( 'Thương hiệu và luồng phát', '', ckts_admin_form( 'ckts_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>' ) );
}

