<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'smn_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'smn-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'smn_look_screen' ),
	)
);

smn_admin_post(
	'smn_seed',
	'smn-look',
	static function (): string {
		delete_option( 'smn_widgets_seeded' );
		smn_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'smn_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_smn\\_%' OR option_name LIKE '\\_transient\\_timeout\\_smn\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'smn_options',
			'smn_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => smn_hex( (string) ( $input['color'] ?? '' ), SMN_COLOR_MAIN ),
						'accent'   => smn_hex( (string) ( $input['accent'] ?? '' ), SMN_COLOR_ACCENT ),
					);
					return apply_filters( 'smn_look_save', $saved, $input );
				},
			)
		);
	}
);

function smn_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'smn_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'smn_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="smn-color">Màu chính</label></th>
				<td><input id="smn-color" class="smn-backend-picker" type="text" name="smn_options[color]" value="<?php echo esc_attr( smn_hex( (string) smn_option( 'color' ), SMN_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( SMN_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="smn-accent">Màu nhấn</label></th>
				<td><input id="smn-accent" class="smn-backend-picker" type="text" name="smn_options[accent]" value="<?php echo esc_attr( smn_hex( (string) smn_option( 'accent' ), SMN_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( SMN_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo smn_admin_switch( 'smn_options[home]', (bool) smn_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="smn-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="smn-og" class="regular-text" type="url" name="smn_options[og_image]" value="<?php echo esc_attr( (string) smn_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function smn_look_screen(): void {
	smn_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', smn_admin_capture( 'smn_look_form' ) );
	smn_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		smn_admin_form( 'smn_seed', '<div class="smn-backend-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
