<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'dvs_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'dvs-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'dvs_look_screen' ),
	)
);

dvs_admin_post(
	'dvs_seed',
	'dvs-look',
	static function (): string {
		delete_option( 'dvs_widgets_seeded' );
		dvs_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'dvs_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_dvs\\_%' OR option_name LIKE '\\_transient\\_timeout\\_dvs\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'dvs_options',
			'dvs_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => dvs_hex( (string) ( $input['color'] ?? '' ), DVS_COLOR_MAIN ),
						'accent'   => dvs_hex( (string) ( $input['accent'] ?? '' ), DVS_COLOR_ACCENT ),
					);
					return apply_filters( 'dvs_look_save', $saved, $input );
				},
			)
		);
	}
);

function dvs_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'dvs_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'dvs_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="dvs-color">Màu chính</label></th>
				<td><input id="dvs-color" class="dvs-workshop-picker" type="text" name="dvs_options[color]" value="<?php echo esc_attr( dvs_hex( (string) dvs_option( 'color' ), DVS_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( DVS_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="dvs-accent">Màu nhấn</label></th>
				<td><input id="dvs-accent" class="dvs-workshop-picker" type="text" name="dvs_options[accent]" value="<?php echo esc_attr( dvs_hex( (string) dvs_option( 'accent' ), DVS_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( DVS_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo dvs_admin_switch( 'dvs_options[home]', (bool) dvs_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="dvs-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="dvs-og" class="regular-text" type="url" name="dvs_options[og_image]" value="<?php echo esc_attr( (string) dvs_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function dvs_look_screen(): void {
	dvs_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', dvs_admin_capture( 'dvs_look_form' ) );
	dvs_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		dvs_admin_form( 'dvs_seed', '<div class="dvs-workshop-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
