<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'xtt_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'xtt-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'xtt_look_screen' ),
	)
);

xtt_admin_post(
	'xtt_seed',
	'xtt-look',
	static function (): string {
		delete_option( 'xtt_widgets_seeded' );
		xtt_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'xtt_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_xtt\\_%' OR option_name LIKE '\\_transient\\_timeout\\_xtt\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'xtt_options',
			'xtt_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => xtt_hex( (string) ( $input['color'] ?? '' ), XTT_COLOR_MAIN ),
						'accent'   => xtt_hex( (string) ( $input['accent'] ?? '' ), XTT_COLOR_ACCENT ),
					);
					return apply_filters( 'xtt_look_save', $saved, $input );
				},
			)
		);
	}
);

function xtt_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'xtt_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'xtt_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="xtt-color">Màu chính</label></th>
				<td><input id="xtt-color" class="xtt-helm-picker" type="text" name="xtt_options[color]" value="<?php echo esc_attr( xtt_hex( (string) xtt_option( 'color' ), XTT_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( XTT_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="xtt-accent">Màu nhấn</label></th>
				<td><input id="xtt-accent" class="xtt-helm-picker" type="text" name="xtt_options[accent]" value="<?php echo esc_attr( xtt_hex( (string) xtt_option( 'accent' ), XTT_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( XTT_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo xtt_admin_switch( 'xtt_options[home]', (bool) xtt_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="xtt-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="xtt-og" class="regular-text" type="url" name="xtt_options[og_image]" value="<?php echo esc_attr( (string) xtt_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function xtt_look_screen(): void {
	xtt_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', xtt_admin_capture( 'xtt_look_form' ) );
	xtt_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		xtt_admin_form( 'xtt_seed', '<div class="xtt-helm-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
