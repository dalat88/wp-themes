<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'tkx_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'tkx-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'tkx_look_screen' ),
	)
);

tkx_admin_post(
	'tkx_seed',
	'tkx-look',
	static function (): string {
		delete_option( 'tkx_widgets_seeded' );
		tkx_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'tkx_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_tkx\\_%' OR option_name LIKE '\\_transient\\_timeout\\_tkx\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'tkx_options',
			'tkx_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => tkx_hex( (string) ( $input['color'] ?? '' ), TKX_COLOR_MAIN ),
						'accent'   => tkx_hex( (string) ( $input['accent'] ?? '' ), TKX_COLOR_ACCENT ),
					);
					return apply_filters( 'tkx_look_save', $saved, $input );
				},
			)
		);
	}
);

function tkx_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'tkx_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'tkx_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="tkx-color">Màu chính</label></th>
				<td><input id="tkx-color" class="tkx-desk-picker" type="text" name="tkx_options[color]" value="<?php echo esc_attr( tkx_hex( (string) tkx_option( 'color' ), TKX_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( TKX_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="tkx-accent">Màu nhấn</label></th>
				<td><input id="tkx-accent" class="tkx-desk-picker" type="text" name="tkx_options[accent]" value="<?php echo esc_attr( tkx_hex( (string) tkx_option( 'accent' ), TKX_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( TKX_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo tkx_admin_switch( 'tkx_options[home]', (bool) tkx_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="tkx-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="tkx-og" class="regular-text" type="url" name="tkx_options[og_image]" value="<?php echo esc_attr( (string) tkx_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function tkx_look_screen(): void {
	tkx_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', tkx_admin_capture( 'tkx_look_form' ) );
	tkx_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		tkx_admin_form( 'tkx_seed', '<div class="tkx-desk-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
