<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_header(): void {
	?>
	<header class="dvs-helm" id="masthead">
		<div class="dvs-casing dvs-helm-within">
			<?php echo dvs_brand_link( 46 ) . dvs_main_nav(); ?>
			<div class="dvs-helm-act"><?php echo dvs_mode_button() . dvs_member_button() . dvs_menu_button(); ?></div>
		</div>
	</header>
	<?php
}

function dvs_footer(): void {
	?>
	<footer class="dvs-floor">
		<div class="dvs-casing">
			<div class="dvs-floor-within">
				<div class="dvs-floor-identity">
					<?php echo dvs_brand_link( 52 ); ?>
					<p>Trang chỉ so số vé với kết quả đã công bố, không bán vé và không đổi thưởng.</p>
					<p class="dvs-floor-others"><?php echo dvs_menu_links( 'top' ); ?></p>
				</div>
				<?php echo dvs_foot_columns(); ?>
			</div>
			<?php echo dvs_foot_legal(); ?>
		</div>
	</footer>
	<nav class="dvs-thumbs" aria-label="Lối tắt trên điện thoại">
		<?php
		foreach (
			array(
				array( 'Kết quả', dvs_url(), '<path d="M4 5h16M4 10h16M4 15h10M4 20h10"/>' ),
				array( 'Dò vé', dvs_url( 'do-ve-so' ), '<path d="M3 7h18v3.5a1.5 1.5 0 0 0 0 3V17H3v-3.5a1.5 1.5 0 0 0 0-3z"/><path d="M9 12l2 2 4-4"/>' ),
				array( 'Vietlott', dvs_url_vietlott(), '<circle cx="8" cy="9" r="5"/><circle cx="16.5" cy="16" r="4"/>' ),
				array( 'Lịch quay', dvs_url( 'lich-mo-thuong' ), '<path d="M4 6h16v14H4zM4 10h16M8 3v4M16 3v4"/>' ),
			) as [ $label, $url, $icon ]
		) :
			?>
			<a href="<?php echo esc_url( $url ); ?>"<?php echo dvs_menu_here( $url ) ? ' aria-current="page"' : ''; ?>><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $icon; ?></g></svg><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

function dvs_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Cách tìm buổi quay từ tờ vé cũ và đọc lại số liệu mẫu tại Dò Vé Số.',
        'lien-he' => 'Báo chênh lệch giữa bảng và kết quả dò, giữ kín số trên vé.',
        'dieu-khoan-su-dung' => 'Phạm vi dò vé, sử dụng bản in và đối chiếu với đơn vị phát hành.',
        'chinh-sach-bao-mat' => 'Kiểm tra dữ liệu trong liên kết dò vé, lịch sử và bản sao trên máy dùng chung.',
        'choi-co-trach-nhiem' => 'Giữ giới hạn chi tiêu và phân biệt bảng thống kê với kết quả tương lai.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','dvs_editorial_summary',30);
