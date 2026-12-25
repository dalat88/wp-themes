<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_header(): void {
	?>
	<header class="xtt-marquee-crest" id="masthead">
		<div class="xtt-container xtt-marquee-inlay">
			<?php echo xtt_brand_link( 54 ) . xtt_main_nav(); ?>
			<div class="xtt-marquee-act"><?php echo xtt_cached_fragment( 'onair', 'xtt_onair' ) . xtt_member_button() . xtt_menu_button(); ?></div>
		</div>
	</header>
	<?php
}

function xtt_next_show(): array {
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$phase = xtt_region_phase( $region );
		if ( 'after' !== $phase ) {
			return array( $region, xtt_today(), 'live' === $phase );
		}
	}
	return array( 'mn', xtt_date_shift( xtt_today(), 1 ), false );
}

function xtt_show_time( string $region, string $date ): int {
	return xtt_date_obj( $date )->setTime( ...array_map( 'intval', explode( ':', xtt_regions()[ $region ]['start'] ) ) )->getTimestamp();
}

function xtt_onair(): string {
	[ $region, $date, $live ] = xtt_next_show();
	return '<a class="xtt-onshow' . ( $live ? ' xtt-can-live' : '' ) . '" href="' . esc_url( xtt_url_region( $region ) ) . '"><i aria-hidden="true"></i><span>' . esc_html( xtt_t_code( $region ) ) . '</span><b data-xtt-countdown="' . xtt_show_time( $region, $date ) . '">–</b></a>';
}

function xtt_footer(): void {
	?>
	<footer class="xtt-backstage">
		<div class="xtt-container">
			<div class="xtt-backstage-inlay">
				<div class="xtt-backstage-mark">
					<?php echo xtt_brand_link( 58 ); ?>
					<p>Trực tiếp bằng số trong giờ quay. Kết quả để lĩnh thưởng là kết quả do đài và Vietlott công bố.</p>
					<p class="xtt-backstage-rest"><?php echo xtt_menu_links( 'top' ); ?></p>
				</div>
				<?php echo xtt_foot_columns(); ?>
			</div>
			<?php echo xtt_foot_legal(); ?>
		</div>
	</footer>
	<?php
}

function xtt_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Tìm đúng kỳ mở thưởng theo đài và ngày trên vé. Xem cách đọc bảng đang cập nhật và tra lại kết quả cũ trên Xổ Số Trực Tiếp.',
        'lien-he' => 'Gửi vị trí ô sai, tên đài và ngày mở thưởng cho Xổ Số Trực Tiếp. Những chi tiết nên che khi gửi ảnh màn hình.',
        'dieu-khoan-su-dung' => 'Các lưu ý khi theo dõi bảng đang quay, đối chiếu vé với kết quả đã công bố và chia sẻ hình ảnh từ công cụ quay thử.',
        'chinh-sach-bao-mat' => 'Số vé có thể xuất hiện trên đường dẫn sau khi dò. Kiểm tra địa chỉ trang, bản in và tên hiển thị khi dùng máy chung.',
        'choi-co-trach-nhiem' => 'Nhận ra lúc việc dò kết quả ảnh hưởng đến sinh hoạt, đặt giới hạn thời gian và tìm hỗ trợ nếu bạn thấy khó tự dừng.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','xtt_editorial_summary',30);
