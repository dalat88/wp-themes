<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'xs_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'xs-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'xs_look_screen' ),
	)
);

xs_admin_post(
	'xs_seed',
	'xs-look',
	static function (): string {
		delete_option( 'xs_widgets_seeded' );
		xs_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'xs_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_xs\\_%' OR option_name LIKE '\\_transient\\_timeout\\_xs\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'xs_options',
			'xs_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => xs_hex( (string) ( $input['color'] ?? '' ), XS_COLOR_MAIN ),
						'accent'   => xs_hex( (string) ( $input['accent'] ?? '' ), XS_COLOR_ACCENT ),
					);
					return apply_filters( 'xs_look_save', $saved, $input );
				},
			)
		);
	}
);

function xs_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'xs_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'xs_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="xs-color">Màu chính</label></th>
				<td><input id="xs-color" class="xs-office-picker" type="text" name="xs_options[color]" value="<?php echo esc_attr( xs_hex( (string) xs_option( 'color' ), XS_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( XS_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="xs-accent">Màu nhấn</label></th>
				<td><input id="xs-accent" class="xs-office-picker" type="text" name="xs_options[accent]" value="<?php echo esc_attr( xs_hex( (string) xs_option( 'accent' ), XS_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( XS_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo xs_admin_switch( 'xs_options[home]', (bool) xs_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="xs-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="xs-og" class="regular-text" type="url" name="xs_options[og_image]" value="<?php echo esc_attr( (string) xs_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function xs_look_screen(): void {
	xs_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', xs_admin_capture( 'xs_look_form' ) );
	xs_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		xs_admin_form( 'xs_seed', '<div class="xs-office-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
