<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'kqx_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'kqx-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'kqx_look_screen' ),
	)
);

kqx_admin_post(
	'kqx_seed',
	'kqx-look',
	static function (): string {
		delete_option( 'kqx_widgets_seeded' );
		kqx_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'kqx_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_kqx\\_%' OR option_name LIKE '\\_transient\\_timeout\\_kqx\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'kqx_options',
			'kqx_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => kqx_hex( (string) ( $input['color'] ?? '' ), KQX_COLOR_MAIN ),
						'accent'   => kqx_hex( (string) ( $input['accent'] ?? '' ), KQX_COLOR_ACCENT ),
					);
					return apply_filters( 'kqx_look_save', $saved, $input );
				},
			)
		);
	}
);

function kqx_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'kqx_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'kqx_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="kqx-color">Màu chính</label></th>
				<td><input id="kqx-color" class="kqx-helm-picker" type="text" name="kqx_options[color]" value="<?php echo esc_attr( kqx_hex( (string) kqx_option( 'color' ), KQX_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( KQX_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="kqx-accent">Màu nhấn</label></th>
				<td><input id="kqx-accent" class="kqx-helm-picker" type="text" name="kqx_options[accent]" value="<?php echo esc_attr( kqx_hex( (string) kqx_option( 'accent' ), KQX_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( KQX_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo kqx_admin_switch( 'kqx_options[home]', (bool) kqx_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="kqx-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="kqx-og" class="regular-text" type="url" name="kqx_options[og_image]" value="<?php echo esc_attr( (string) kqx_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function kqx_look_screen(): void {
	kqx_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', kqx_admin_capture( 'kqx_look_form' ) );
	kqx_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		kqx_admin_form( 'kqx_seed', '<div class="kqx-helm-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
