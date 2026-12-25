<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckdd-wrap page">
	<div class="ckdd-nf">
		<div class="ckdd-nf-ball"></div>
		<?php if ( ! empty( $GLOBALS['ckdd_api_down'] ) ) : ?>
			<h1>Dữ liệu trận đấu đang cập nhật</h1>
			<p>Máy chủ dữ liệu đang bận, trang sẽ có lại sau ít phút. Bạn vui lòng tải lại trang sau 1–2 phút.</p>
		<?php else : ?>
			<h1>404 – Bóng đã ra ngoài biên!</h1>
			<p>Trang hoặc trận đấu bạn tìm không còn tồn tại. Có thể trận đã kết thúc quá lâu hoặc đường dẫn bị sai.</p>
		<?php endif; ?>
		<div class="ckdd-nf-act"><a class="ckdd-btn ckdd-btn-pri" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a><a class="ckdd-btn" href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Xem trận đang live</a></div>
	</div>
	<?php $live = array_slice( ckdd_live_matches() ?: ckdd_featured( 8 ), 0, 8 ); if ( $live ) : ?>
		<div class="ckdd-tiles"><?php foreach ( $live as $m ) { echo ckdd_live_tile( $m ); } ?></div>
	<?php endif; ?>
</div>
<?php get_footer();
