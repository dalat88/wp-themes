<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_header(): void {
	$route = tkx_route();
	$here  = 'stats' === ( $route['type'] ?? '' ) ? $route['stat'] : '';
	?>
	<header class="tkx-panelbar" id="masthead">
		<div class="tkx-container tkx-panelbar-inbox">
			<?php echo tkx_brand_link( 48 ) . tkx_main_nav(); ?>
			<div class="tkx-panelbar-act"><?php echo tkx_mode_button() . tkx_member_button() . tkx_menu_button(); ?></div>
		</div>
	</header>
	<nav class="tkx-lens" aria-label="Các loại thống kê">
		<div class="tkx-container tkx-lens-inbox">
			<?php foreach ( tkx_stat_types() as $type => $t ) : ?>
				<a href="<?php echo esc_url( tkx_url_stats( $type, 'mb' ) ); ?>"<?php echo $type === $here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t['tab'] ); ?></a>
			<?php endforeach; ?>
			<span><?php echo esc_html( 'Cập nhật ' . tkx_t_date( tkx_today() ) ); ?></span>
		</div>
	</nav>
	<?php
}

function tkx_footer(): void {
	?>
	<footer class="tkx-ground">
		<div class="tkx-container">
			<div class="tkx-ground-inbox">
				<div class="tkx-ground-emblem">
					<?php echo tkx_brand_link( 54 ); ?>
					<p>Số liệu mô tả các kỳ đã quay. Mỗi kỳ quay độc lập với kỳ trước nên không bảng nào báo trước kết quả.</p>
					<p class="tkx-ground-expand"><?php echo tkx_menu_links( 'top' ); ?></p>
				</div>
				<?php echo tkx_foot_columns(); ?>
			</div>
			<?php echo tkx_foot_legal(); ?>
		</div>
	</footer>
	<?php
}

function tkx_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Tách số lượt khỏi số ngày và kiểm tra các mẫu thống kê theo đài.',
        'lien-he' => 'Gửi phép đếm cần đối chiếu cùng kỳ cuối và tên bảng.',
        'dieu-khoan-su-dung' => 'Cách ghi nguồn khi chia sẻ số liệu và phân biệt kết quả thử.',
        'chinh-sach-bao-mat' => 'Bảo vệ số vé khi dùng công cụ dò và bản in trên máy chung.',
        'choi-co-trach-nhiem' => 'Nhận biết lúc cần dừng và giới hạn của bảng khoảng vắng.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','tkx_editorial_summary',30);
