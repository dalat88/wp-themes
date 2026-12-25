<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<div class="ckts-wrap page">
	<div class="ckts-nf">
		<div class="ckts-nf-ball"></div>
		<?php if ( ! empty( $GLOBALS['ckts_api_down'] ) ) : ?>
			<h1>Dữ liệu trận đấu đang cập nhật</h1>
			<p>Máy chủ dữ liệu đang bận, trang sẽ có lại sau ít phút. Bạn vui lòng tải lại trang sau 1–2 phút.</p>
		<?php else : ?>
			<h1>404 – Bóng đã ra ngoài biên!</h1>
			<p>Trang hoặc trận đấu bạn tìm không còn tồn tại. Có thể trận đã kết thúc quá lâu hoặc đường dẫn bị sai.</p>
		<?php endif; ?>
		<div class="ckts-nf-act"><a class="ckts-btn ckts-btn-pri" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a><a class="ckts-btn" href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Xem trận đang live</a></div>
	</div>
	<?php $live = array_slice( ckts_live_matches() ?: ckts_featured( 8 ), 0, 8 ); if ( $live ) : ?>
		<div class="ckts-tiles"><?php foreach ( $live as $m ) { echo ckts_live_tile( $m ); } ?></div>
	<?php endif; ?>
</div>
<?php get_footer();
