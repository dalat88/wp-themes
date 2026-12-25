<?php
defined( 'ABSPATH' ) || exit;

const CK_COVER_PLACES = [ 'tr' => 'Góc trên phải', 'br' => 'Góc dưới phải', 'tl' => 'Góc trên trái' ];

if ( ! is_admin() ) {
	return;
}

const CK_OPTIONS = [
	'ck_brand'           => [ 'Chữ logo', 'text', 'CAKHIA', '' ],
	'ck_brand_full'      => [ 'Tên thương hiệu', 'text', 'CaKhia TV', '' ],
	'ck_home_title'      => [ 'Tiêu đề SEO trang chủ', 'text', '', 'Để trống để dùng tiêu đề có sẵn.' ],
	'ck_home_desc'       => [ 'Mô tả SEO trang chủ', 'textarea', '', 'Để trống để dùng mô tả có sẵn.' ],
	'ck_cover_pos'       => [ 'Che logo cũ trong luồng video', 'select', 'tr', '' ],
	'ck_fallback_stream' => [ 'Link phát dự phòng', 'url', '', 'Địa chỉ m3u8 hoặc iframe. Để trống nếu không dùng.' ],
	'ck_email'           => [ 'Email liên hệ', 'email', '', 'Hiện ở trang Liên hệ.' ],
	'ck_telegram'        => [ 'Link Telegram', 'url', '', '' ],
	'ck_facebook'        => [ 'Link Facebook', 'url', '', '' ],
];

add_filter( 'ck_admin_screens', fn( $screens ) => $screens + [
	'ck-look'   => [ 'label' => 'Giao diện', 'lead' => 'Tên thương hiệu, SEO trang chủ, luồng phát và kênh liên hệ.', 'icon' => 'art', 'order' => 10, 'render' => 'ck_look_screen' ],
	'ck-series' => [ 'label' => 'Lịch bài viết', 'lead' => 'Chỉ hiển thị bài do biên tập viên lưu.', 'icon' => 'calendar-alt', 'order' => 40, 'cap' => 'edit_others_posts', 'render' => 'ck_series_screen' ],
] );

ck_admin_post( 'ck_look', 'ck-look', function () {
	$in = wp_unslash( $_POST );
	foreach ( CK_OPTIONS as $key => [ , $type, $default ] ) {
		$value = trim( (string) ( $in[ $key ] ?? '' ) );
		$value = match ( $type ) {
			'email'  => sanitize_email( $value ),
			'url'    => esc_url_raw( $value ),
			'select' => isset( CK_COVER_PLACES[ $value ] ) ? $value : $default,
			default  => sanitize_text_field( $value ),
		};
		'' === $value || $value === $default ? remove_theme_mod( $key ) : set_theme_mod( $key, $value );
	}
	ck_purge_page_cache();
	return 'Đã lưu.';
} );


add_action( 'ck_admin_flushed', 'ck_purge_page_cache' );

function ck_look_field( string $key, string $label, string $type, string $default, string $hint ): string {
	$value = (string) get_theme_mod( $key, $default );
	$attrs = ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"';
	if ( 'textarea' === $type ) {
		$field = '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$field = '<select' . $attrs . '>';
		foreach ( CK_COVER_PLACES as $id => $name ) {
			$field .= '<option value="' . $id . '"' . selected( $value, $id, false ) . '>' . esc_html( $name ) . '</option>';
		}
		$field .= '</select>';
	} else {
		$field = '<input' . $attrs . ' type="' . $type . '" class="regular-text" value="' . esc_attr( $value ) . '">';
	}
	return '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>' . $field . ( $hint ? '<p class="description">' . esc_html( $hint ) . '</p>' : '' ) . '</td></tr>';
}

function ck_look_screen(): void {
	$rows = '';
	foreach ( CK_OPTIONS as $key => $f ) {
		$rows .= ck_look_field( $key, ...$f );
	}
	ck_admin_card( 'Thương hiệu và luồng phát', '', ck_admin_form( 'ck_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>' ) );
}

function ck_series_screen(): void {
	$link = admin_url( 'edit.php?category_name=' . CK_SK_SLUG );
	$rows = '';
	foreach ( get_posts( [ 'meta_key' => '_ck_fixture', 'post_status' => [ 'publish', 'future' ], 'numberposts' => 60 ] ) as $p ) {
		[ $state, $kind ] = 'publish' === $p->post_status ? [ 'Đã đăng', 'ok' ] : [ 'Chờ đăng', 'info' ];
		$rows .= '<tr><td>' . esc_html( get_the_date( 'H:i d/m/Y', $p ) ) . '</td><td><a href="' . esc_url( (string) get_edit_post_link( $p ) ) . '"><b>' . esc_html( get_the_title( $p ) ) . '</b></a></td><td><span class="ck-staff-tag ck-staff-' . $kind . '">' . $state . '</span></td></tr>';
	}
	ck_admin_card( 'Các bài', '60 bài mới nhất.', '<table class="widefat striped"><thead><tr><th>Giờ đăng</th><th>Bài viết</th><th>Trạng thái</th></tr></thead><tbody>' . ( $rows ?: '<tr><td colspan="3">Chưa có bài nào.</td></tr>' ) . '</tbody></table>' );
}
