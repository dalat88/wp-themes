<?php
defined( 'ABSPATH' ) || exit;

const CKKQ_COVER_PLACES = [ 'tr' => 'Góc trên phải', 'br' => 'Góc dưới phải', 'tl' => 'Góc trên trái' ];

if ( ! is_admin() ) {
	return;
}

const CKKQ_OPTIONS = [
	'ckkq_brand'           => [ 'Chữ logo', 'text', 'CAKHIA KẾT QUẢ', '' ],
	'ckkq_brand_full'      => [ 'Tên thương hiệu', 'text', 'CaKhia Kết Quả', '' ],
	'ckkq_home_title'      => [ 'Tiêu đề SEO trang chủ', 'text', '', 'Để trống để dùng tiêu đề có sẵn.' ],
	'ckkq_home_desc'       => [ 'Mô tả SEO trang chủ', 'textarea', '', 'Để trống để dùng mô tả có sẵn.' ],
	'ckkq_cover_pos'       => [ 'Che logo cũ trong luồng video', 'select', 'tr', '' ],
	'ckkq_fallback_stream' => [ 'Link phát dự phòng', 'url', '', 'Địa chỉ m3u8 hoặc iframe. Để trống nếu không dùng.' ],
	'ckkq_email'           => [ 'Email liên hệ', 'email', '', 'Hiện ở trang Liên hệ.' ],
	'ckkq_telegram'        => [ 'Link Telegram', 'url', '', '' ],
	'ckkq_facebook'        => [ 'Link Facebook', 'url', '', '' ],
];

add_filter( 'ckkq_admin_screens', fn( $screens ) => $screens + [
	'ckkq-look'   => [ 'label' => 'Giao diện', 'lead' => 'Tên thương hiệu, SEO trang chủ, luồng phát và kênh liên hệ.', 'icon' => 'art', 'order' => 10, 'render' => 'ckkq_look_screen' ],
] );

ckkq_admin_post( 'ckkq_look', 'ckkq-look', function () {
	$in = wp_unslash( $_POST );
	foreach ( CKKQ_OPTIONS as $key => [ , $type, $default ] ) {
		$value = trim( (string) ( $in[ $key ] ?? '' ) );
		$value = match ( $type ) {
			'email'  => sanitize_email( $value ),
			'url'    => esc_url_raw( $value ),
			'select' => isset( CKKQ_COVER_PLACES[ $value ] ) ? $value : $default,
			default  => sanitize_text_field( $value ),
		};
		'' === $value || $value === $default ? remove_theme_mod( $key ) : set_theme_mod( $key, $value );
	}
	ckkq_purge_page_cache();
	return 'Đã lưu.';
} );


add_action( 'ckkq_admin_flushed', 'ckkq_purge_page_cache' );

function ckkq_look_field( string $key, string $label, string $type, string $default, string $hint ): string {
	$value = (string) get_theme_mod( $key, $default );
	$attrs = ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"';
	if ( 'textarea' === $type ) {
		$field = '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$field = '<select' . $attrs . '>';
		foreach ( CKKQ_COVER_PLACES as $id => $name ) {
			$field .= '<option value="' . $id . '"' . selected( $value, $id, false ) . '>' . esc_html( $name ) . '</option>';
		}
		$field .= '</select>';
	} else {
		$field = '<input' . $attrs . ' type="' . $type . '" class="regular-text" value="' . esc_attr( $value ) . '">';
	}
	return '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>' . $field . ( $hint ? '<p class="description">' . esc_html( $hint ) . '</p>' : '' ) . '</td></tr>';
}

function ckkq_look_screen(): void {
	$rows = '';
	foreach ( CKKQ_OPTIONS as $key => $f ) {
		$rows .= ckkq_look_field( $key, ...$f );
	}
	ckkq_admin_card( 'Thương hiệu và luồng phát', '', ckkq_admin_form( 'ckkq_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>' ) );
}

