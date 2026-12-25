<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_cau_categories() {
	return array(
		'huong-dan-soi-cau' => array(
			'label' => 'Tổng hợp',
			'title' => 'Thư viện phương pháp thống kê cầu',
			'description' => 'Đọc cách hình thành từng chỉ số, cách chọn khoảng dữ liệu và cách kiểm tra lại nhận định bằng kết quả lịch sử.'
		),
		'cau-bach-thu' => array(
			'label' => 'Cầu bạch thủ',
			'title' => 'Phân tích một cặp số nổi bật',
			'description' => 'Giải thích cách xếp hạng cặp số theo số kỳ xuất hiện, tần suất thực tế và khoảng nghỉ gần nhất.'
		),
		'cau-dac-biet' => array(
			'label' => 'Cầu đặc biệt',
			'title' => 'Đọc cấu trúc hai số cuối đặc biệt',
			'description' => 'Theo dõi đầu, đuôi, tổng và chạm của giải đặc biệt thay vì chỉ nhìn một cặp số riêng lẻ.'
		),
		'cau-lo-truot' => array(
			'label' => 'Cầu lô trượt',
			'title' => 'Kiểm tra chuỗi kỳ chưa xuất hiện',
			'description' => 'Xác định chính xác cặp số vắng mặt liên tiếp và phân biệt chuỗi trượt ngắn với khoảng gan dài.'
		),
		'cau-hai-nhay' => array(
			'label' => 'Cầu hai nháy',
			'title' => 'Thống kê mức lặp trong cùng kỳ',
			'description' => 'Đo số lần một cặp loto xuất hiện từ hai nháy trở lên và khoảng cách giữa các kỳ lặp.'
		),
		'cau-theo-thu' => array(
			'label' => 'Cầu theo thứ',
			'title' => 'So sánh cùng lịch mở thưởng',
			'description' => 'Đặt các kỳ cùng thứ cạnh nhau để hạn chế trộn dữ liệu của những lịch quay khác nhau.'
		),
	);
}

function generate_xoso_is_cau_archive() {
	if ( ! is_category() ) {
		return false;
	}
	$term = get_queried_object();
	return $term instanceof WP_Term && isset( generate_xoso_cau_categories()[ $term->slug ] );
}

function generate_xoso_enqueue_cau_assets() {
	if ( ! generate_xoso_is_cau_archive() ) {
		return;
	}
	wp_enqueue_style(
		'xp-cau',
		get_stylesheet_directory_uri() . '/assets/css/xoso-cau.css',
		array( 'xp-layout' ),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'generate_xoso_enqueue_cau_assets', 35 );

function generate_xoso_append_cau_tool_link( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	foreach ( generate_xoso_cau_tool_types() as $slug => $config ) {
		if ( has_category( $slug ) ) {
			$content .= '<aside class="xp-cau-tool-cta"><strong>Dữ liệu cập nhật tự động</strong><span>Áp dụng nội dung hướng dẫn trên vào bảng kết quả mới nhất.</span><a href="'
				. esc_url( generate_xoso_cau_tool_url( $slug ) ) . '">Xem công cụ '
				. esc_html( strtolower( $config['label'] ) ) . ' hôm nay</a></aside>';
			break;
		}
	}
	return $content;
}
add_filter( 'the_content', 'generate_xoso_append_cau_tool_link', 25 );

function generate_xoso_render_cau_intro( $active ) {
	$items = generate_xoso_cau_categories();
	$current = $items[ $active ];
	?>
	<section class="xp-cau-intro">
		<p class="xp-cau-eyebrow">CHUYÊN MỤC PHÂN TÍCH</p>
		<h2><?php echo esc_html( $current['title'] ); ?></h2>
		<p><?php echo esc_html( $current['description'] ); ?></p>
		<nav class="xp-cau-tabs" aria-label="Các loại thống kê cầu">
			<?php foreach ( $items as $slug => $item ) : ?><a href="<?php echo esc_url( generate_xoso_category_link( $slug ) ); ?>"<?php echo $slug === $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a><?php endforeach; ?>
		</nav>
	</section>
	<?php if ( 'huong-dan-soi-cau' === $active ) : ?>
	<div class="xp-cau-guide">
		<?php foreach ( array_slice( $items, 1, null, true ) as $slug => $item ) : ?>
		<a href="<?php echo esc_url( generate_xoso_category_link( $slug ) ); ?>"><strong><?php echo esc_html( $item['label'] ); ?></strong><span><?php echo esc_html( $item['description'] ); ?></span></a>
		<?php endforeach; ?>
	</div>
	<?php
	endif;
}
