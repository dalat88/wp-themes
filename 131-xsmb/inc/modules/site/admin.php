<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'smb_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'smb-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'smb_look_screen' ),
	)
);

smb_admin_post(
	'smb_seed',
	'smb-look',
	static function (): string {
		delete_option( 'smb_widgets_seeded' );
		smb_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'smb_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_smb\\_%' OR option_name LIKE '\\_transient\\_timeout\\_smb\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'smb_options',
			'smb_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => smb_hex( (string) ( $input['color'] ?? '' ), SMB_COLOR_MAIN ),
						'accent'   => smb_hex( (string) ( $input['accent'] ?? '' ), SMB_COLOR_ACCENT ),
					);
					return apply_filters( 'smb_look_save', $saved, $input );
				},
			)
		);
	}
);

function smb_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'smb_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'smb_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="smb-color">Màu chính</label></th>
				<td><input id="smb-color" class="smb-console-picker" type="text" name="smb_options[color]" value="<?php echo esc_attr( smb_hex( (string) smb_option( 'color' ), SMB_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( SMB_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="smb-accent">Màu nhấn</label></th>
				<td><input id="smb-accent" class="smb-console-picker" type="text" name="smb_options[accent]" value="<?php echo esc_attr( smb_hex( (string) smb_option( 'accent' ), SMB_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( SMB_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo smb_admin_switch( 'smb_options[home]', (bool) smb_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="smb-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="smb-og" class="regular-text" type="url" name="smb_options[og_image]" value="<?php echo esc_attr( (string) smb_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function smb_look_screen(): void {
	smb_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', smb_admin_capture( 'smb_look_form' ) );
	smb_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		smb_admin_form( 'smb_seed', '<div class="smb-console-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
