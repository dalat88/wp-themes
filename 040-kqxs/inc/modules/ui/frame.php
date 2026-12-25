<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_header(): void {
	?>
	<header class="kqx-mast" id="masthead">
		<div class="kqx-casing kqx-mast-inner">
			<?php echo kqx_brand_link( 52 ) . kqx_cached_fragment( 'air', 'kqx_air' ); ?>
			<div class="kqx-mast-act"><?php echo kqx_member_button() . kqx_mode_button() . kqx_menu_button(); ?></div>
		</div>
		<div class="kqx-tier">
			<div class="kqx-casing kqx-tier-inner"><?php echo kqx_main_nav(); ?><div class="kqx-quick-l"><?php echo kqx_menu_links( 'top' ); ?></div></div>
		</div>
	</header>
	<?php
	echo kqx_cached_fragment( 'wire', 'kqx_wire' );
}

function kqx_air(): string {
	$html = '<ul class="kqx-air">';
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$html .= '<li><a href="' . esc_url( kqx_url_region( $region ) ) . '"><b>' . esc_html( kqx_ucfirst( kqx_t_region( $region ) ) ) . '</b><span>' . esc_html( kqx_regions()[ $region ]['start'] ) . '</span></a>' . kqx_phase_label( $region ) . '</li>';
	}
	return $html . '</ul>';
}

function kqx_wire(): string {
	$html = '';
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$draw = kqx_region_last_complete( $region );
		foreach ( $draw['ps'] ?? array() as $slug => $prizes ) {
			$name  = 'mb' === $region ? 'Miền Bắc' : kqx_t_province( (string) $slug );
			$html .= '<li><a href="' . esc_url( 'mb' === $region ? kqx_url_region_date( 'mb', $draw['d'] ) : kqx_url_province( (string) $slug, $draw['d'] ) ) . '">' . esc_html( $name ) . ' <b>' . esc_html( kqx_column_special( (array) $prizes ) ) . '</b></a></li>';
		}
	}
	return '' === $html ? '' : '<div class="kqx-wire"><div class="kqx-casing kqx-wire-inner"><span>Giải đặc biệt</span><ul>' . $html . '</ul></div></div>';
}

function kqx_footer(): void {
	?>
	<footer class="kqx-end">
		<div class="kqx-casing kqx-end-inner">
			<div class="kqx-end-maker">
				<?php echo kqx_brand_link( 56 ); ?>
				<p>Bản tin kết quả xổ số ba miền và Vietlott. Số liệu để tra cứu, trang không bán vé và không nhận ghi số.</p>
			</div>
			<?php echo kqx_foot_columns(); ?>
		</div>
		<div class="kqx-casing"><?php echo kqx_foot_legal(); ?></div>
	</footer>
	<?php
}

function kqx_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Tra kết quả theo ngày và đài, dò nhiều vé khác kỳ và đọc phần thống kê từ hai chữ số cuối trên KQXS.',
        'lien-he' => 'Ghi đúng tên đài, ngày quay và hàng giải khi báo sai số liệu. Xem cách gửi yêu cầu mà không để lộ số vé.',
        'dieu-khoan-su-dung' => 'Cách đối chiếu bảng kết quả, phân biệt hình quay thử và chia sẻ dữ liệu kỳ quay trong phòng trò chuyện.',
        'chinh-sach-bao-mat' => 'Kiểm tra số vé trong đường dẫn, tùy chọn lưu trên thiết bị và thông tin hiển thị khi nhắn trong phòng.',
        'choi-co-trach-nhiem' => 'Nhận ra giới hạn của thống kê lô gan và màn hình quay thử khi bạn chỉ muốn dò lại kết quả một kỳ cũ.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','kqx_editorial_summary',30);
