<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="no-results not-found">
	<div class="inside-article">
		<header class="entry-header">
			<h2 class="entry-title"><?php echo is_search() ? 'Không có kết quả phù hợp' : 'Chuyên mục đang được cập nhật'; ?></h2>
		</header>
		<div class="entry-content">
			<p><?php echo is_search() ? 'Hãy thử từ khóa ngắn hơn, ví dụ XSMB, XSMN hoặc tên tỉnh.' : 'Chưa có bài viết trong mục này. Bạn có thể tìm bài khác hoặc xem các bài mới nhất bên dưới.'; ?></p>
			<?php get_search_form(); ?>
			<?php generate_xoso_render_latest_cards(); ?>
		</div>
	</div>
</div>
