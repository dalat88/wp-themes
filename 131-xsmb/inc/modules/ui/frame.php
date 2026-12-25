<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smb_header(): void {
	$today = smb_today();
	?>
	<header class="smb-teamlogo" id="masthead">
		<div class="smb-holder smb-teamlogo-inset">
			<p class="smb-issue"><b><?php echo esc_html( smb_t_weekday( smb_date_weekday( $today ) ) ); ?></b><span>Số ra ngày <?php echo esc_html( smb_t_date( $today ) ); ?></span></p>
			<?php echo smb_brand_link( 78 ); ?>
			<div class="smb-teamlogo-act"><?php echo smb_member_button() . smb_mode_button() . smb_menu_button(); ?></div>
		</div>
		<div class="smb-holder"><div class="smb-rule"><?php echo smb_main_nav(); ?></div></div>
	</header>
	<?php
}

function smb_footer(): void {
	?>
	<footer class="smb-colophon">
		<div class="smb-holder smb-colophon-inset">
			<?php echo smb_foot_columns(); ?>
			<div class="smb-colophon-identity">
				<?php echo smb_brand_link( 64 ); ?>
				<p>Kết quả để tra cứu. Căn cứ lĩnh thưởng là kết quả do công ty xổ số công bố.</p>
				<p class="smb-also"><?php echo smb_menu_links( 'top' ); ?></p>
			</div>
		</div>
		<div class="smb-holder"><?php echo smb_foot_legal(); ?></div>
	</footer>
	<?php
}

function smb_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Cách tìm buổi quay từ tờ vé cũ và đọc lại số liệu theo đài tại XSMB.',
        'lien-he' => 'Báo chênh lệch giữa bảng và kết quả dò, giữ kín số trên vé.',
        'dieu-khoan-su-dung' => 'Phạm vi dò vé, sử dụng bản in và đối chiếu với đơn vị phát hành.',
        'chinh-sach-bao-mat' => 'Kiểm tra dữ liệu trong liên kết dò vé, lịch sử và bản sao trên máy dùng chung.',
        'choi-co-trach-nhiem' => 'Giữ giới hạn chi tiêu và phân biệt bảng thống kê với kết quả tương lai.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','smb_editorial_summary',30);
