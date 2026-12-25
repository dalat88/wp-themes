<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_header(): void {
	$today = smn_today();
	?>
	<header class="smn-dock" id="masthead">
		<?php echo smn_brand_link( 62 ) . smn_menu_button() . smn_main_nav(); ?>
		<div class="smn-dock-memo">
			<p>Vé số dành cho người từ 18 tuổi. Trang chỉ đăng kết quả, không bán vé.</p>
		</div>
	</header>
	<div class="smn-deck">
		<p class="smn-deck-date"><b><?php echo esc_html( smn_t_weekday( smn_date_weekday( $today ) ) ); ?></b><?php echo esc_html( smn_t_date( $today ) ); ?></p>
		<?php echo smn_cached_fragment( 'sky', 'smn_sky' ); ?>
		<div class="smn-deck-act"><span class="smn-deck-pointers"><?php echo smn_menu_links( 'top' ); ?></span><?php echo smn_member_button() . smn_mode_button(); ?></div>
	</div>
	<?php
}

function smn_sky(): string {
	$html = '<ul class="smn-sky">';
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$html .= '<li><a href="' . esc_url( smn_url_region( $region ) ) . '">' . esc_html( smn_ucfirst( smn_t_region( $region ) ) ) . '</a>' . smn_phase_label( $region, true ) . '</li>';
	}
	return $html . '</ul>';
}

function smn_footer(): void {
	?>
	<footer class="smn-shore">
		<div class="smn-shore-within">
			<div class="smn-shore-sign">
				<?php echo smn_brand_link( 58 ); ?>
				<p>Mở trang là thấy đài nào quay chiều nay. Kết quả để dò vé, căn cứ lĩnh thưởng là bảng của công ty xổ số từng tỉnh.</p>
			</div>
			<?php echo smn_foot_columns(); ?>
		</div>
		<?php echo smn_foot_legal(); ?>
	</footer>
	<?php
}

function smn_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Cách tìm kỳ quay của từng tỉnh miền Nam và đọc lại số liệu theo đài tại XSMN.',
        'lien-he' => 'Báo chênh lệch giữa bảng và kết quả dò, giữ kín số trên vé.',
        'dieu-khoan-su-dung' => 'Phạm vi dò vé, sử dụng bản in và đối chiếu với đơn vị phát hành.',
        'chinh-sach-bao-mat' => 'Kiểm tra dữ liệu trong liên kết dò vé, lịch sử và bản sao trên máy dùng chung.',
        'choi-co-trach-nhiem' => 'Giữ giới hạn chi tiêu và phân biệt bảng thống kê với kết quả tương lai.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','smn_editorial_summary',30);
