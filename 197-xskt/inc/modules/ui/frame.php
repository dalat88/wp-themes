<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function skt_header(): void {
	?>
	<header class="skt-stripe" id="masthead">
		<div class="skt-outer skt-stripe-inset">
			<?php echo skt_brand_link( 40 ) . skt_main_nav(); ?>
			<div class="skt-stripe-act"><?php echo skt_member_button() . skt_mode_button() . skt_menu_button(); ?></div>
		</div>
	</header>
	<?php
}

function skt_footer(): void {
	?>
	<footer class="skt-foundation">
		<div class="skt-outer">
			<div class="skt-foundation-inset">
				<p class="skt-foundation-say">Con số là nội dung.<br>Phần còn lại là khoảng trắng.</p>
				<?php echo skt_foot_columns(); ?>
			</div>
			<p class="skt-foundation-showall"><?php echo skt_menu_links( 'top' ); ?></p>
			<?php echo skt_foot_legal(); ?>
		</div>
	</footer>
	<?php
}

function skt_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Cách tìm kỳ quay của từng tỉnh trên cả ba miền và đọc lại số liệu theo đài tại XSKT.',
        'lien-he' => 'Báo chênh lệch giữa bảng và kết quả dò, giữ kín số trên vé.',
        'dieu-khoan-su-dung' => 'Phạm vi dò vé, sử dụng bản in và đối chiếu với đơn vị phát hành.',
        'chinh-sach-bao-mat' => 'Kiểm tra dữ liệu trong liên kết dò vé, lịch sử và bản sao trên máy dùng chung.',
        'choi-co-trach-nhiem' => 'Giữ giới hạn chi tiêu và phân biệt bảng thống kê với kết quả tương lai.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','skt_editorial_summary',30);
