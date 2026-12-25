<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

add_filter(
	'skt_admin_screens',
	static fn( array $screens ): array => $screens + array(
		'skt-look' => array( 'label' => 'Giao diện', 'lead' => 'Màu, trang chủ và các khối bên cột phụ.', 'icon' => 'art', 'order' => 10, 'render' => 'skt_look_screen' ),
	)
);

skt_admin_post(
	'skt_seed',
	'skt-look',
	static function (): string {
		delete_option( 'skt_widgets_seeded' );
		skt_seed_widgets();
		return 'Đã tạo lại các widget còn thiếu.';
	}
);

add_action(
	'skt_admin_flushed',
	static function (): void {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_skt\\_%' OR option_name LIKE '\\_transient\\_timeout\\_skt\\_%'" );
		flush_rewrite_rules( false );
	}
);

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			'skt_options',
			'skt_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ): array {
					$input = is_array( $input ) ? $input : array();
					$saved = array(
						'home'     => ! empty( $input['home'] ),
						'og_image' => esc_url_raw( (string) ( $input['og_image'] ?? '' ) ),
						'color'    => skt_hex( (string) ( $input['color'] ?? '' ), SKT_COLOR_MAIN ),
						'accent'   => skt_hex( (string) ( $input['accent'] ?? '' ), SKT_COLOR_ACCENT ),
					);
					return apply_filters( 'skt_look_save', $saved, $input );
				},
			)
		);
	}
);

function skt_look_form(): void {
	?>
	<form method="post" action="options.php">
		<?php settings_fields( 'skt_options' ); ?>
		<table class="form-table" role="presentation">
			<?php do_action( 'skt_look_rows' ); ?>
			<tr>
				<th scope="row"><label for="skt-color">Màu chính</label></th>
				<td><input id="skt-color" class="skt-studio-picker" type="text" name="skt_options[color]" value="<?php echo esc_attr( skt_hex( (string) skt_option( 'color' ), SKT_COLOR_MAIN ) ); ?>" data-default-color="<?php echo esc_attr( SKT_COLOR_MAIN ); ?>"><p class="description">Nút, tiêu đề, số đặc biệt. Chế độ đêm tự pha sáng.</p></td>
			</tr>
			<tr>
				<th scope="row"><label for="skt-accent">Màu nhấn</label></th>
				<td><input id="skt-accent" class="skt-studio-picker" type="text" name="skt_options[accent]" value="<?php echo esc_attr( skt_hex( (string) skt_option( 'accent' ), SKT_COLOR_ACCENT ) ); ?>" data-default-color="<?php echo esc_attr( SKT_COLOR_ACCENT ); ?>"><p class="description">Nền nổi bật, nhãn số.</p></td>
			</tr>
			<tr>
				<th scope="row">Trang chủ</th>
				<td><?php echo skt_admin_switch( 'skt_options[home]', (bool) skt_option( 'home' ), 'Dùng trang chủ kết quả xổ số', 'Tắt thì dùng trang chủ WordPress.' ); ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="skt-og">Ảnh chia sẻ mặc định</label></th>
				<td><input id="skt-og" class="regular-text" type="url" name="skt_options[og_image]" value="<?php echo esc_attr( (string) skt_option( 'og_image' ) ); ?>" placeholder="https://…/share.jpg"><p class="description">Ảnh 1200×630 dùng cho Facebook/Zalo khi chia sẻ trang kết quả.</p></td>
			</tr>
		</table>
		<?php submit_button( 'Lưu cài đặt' ); ?>
	</form>
	<?php
}

function skt_look_screen(): void {
	skt_admin_card( 'Giao diện', 'Đường dẫn và nội dung giữ nguyên khi đổi giao diện.', skt_admin_capture( 'skt_look_form' ) );
	skt_admin_card(
		'Khối cột phụ',
		'Các khối ở cột phụ và chân trang là widget của WordPress.',
		skt_admin_form( 'skt_seed', '<div class="skt-studio-actions"><a class="button" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">Sắp xếp widget</a><button class="button">Tạo lại widget còn thiếu</button></div>' )
	);
}
