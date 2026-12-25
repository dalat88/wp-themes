<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const XS_COLOR_MAIN   = '#d0021b';
const XS_COLOR_ACCENT = '#f5b400';
const XS_SHEETS       = array( 'fonts', 'app' );
const XS_PRELOAD      = 'be-vietnam-pro-latin-700.woff2';

function xs_styles(): array {
	return array(
		'classic' => array( 'Kiểu 1 – Cổ điển', '2 cột bên (trái + phải), tông đỏ vàng quen thuộc.' ),
		'modern'  => array( 'Kiểu 2 – Hiện đại', '1 cột phải, thẻ bo tròn, nhiều khoảng trắng.' ),
		'paper'   => array( 'Kiểu 3 – Báo giấy', 'Không cột bên, bảng kẻ ô dày đặc, hộp tiện ích xếp dưới nội dung.' ),
	);
}

function xs_style(): string {
	$s = (string) xs_option( 'style' );
	return isset( xs_styles()[ $s ] ) ? $s : 'classic';
}

function xs_areas(): array {
	return array(
		'xs-left'  => array( 'Xổ số – Cột trái', 'Kiểu 1: cột trái. Kiểu 2: nối dưới cột phải. Kiểu 3: dưới nội dung.' ),
		'xs-right' => array( 'Xổ số – Cột phải', 'Kiểu 1, 2: cột phải. Kiểu 3: dưới nội dung.' ),
	);
}

add_filter(
	'body_class',
	static function ( array $classes ): array {
		$classes[] = 'xs-s-' . xs_style();
		return $classes;
	}
);

add_filter(
	'xs_look_save',
	static fn( $saved, $input ) => $saved + array( 'style' => isset( xs_styles()[ (string) ( $input['style'] ?? '' ) ] ) ? (string) $input['style'] : 'classic' ),
	10,
	2
);

add_action(
	'xs_look_rows',
	static function (): void {
		?>
			<tr>
				<th scope="row">Kiểu hiển thị</th>
				<td>
					<?php foreach ( xs_styles() as $id => [ $label, $desc ] ) : ?>
						<label class="xs-office-choice"><input type="radio" name="xs_options[style]" value="<?php echo esc_attr( $id ); ?>" <?php checked( xs_style(), $id ); ?>> <strong><?php echo esc_html( $label ); ?></strong> – <?php echo esc_html( $desc ); ?></label>
					<?php endforeach; ?>
				</td>
			</tr>
		<?php
	}
);
