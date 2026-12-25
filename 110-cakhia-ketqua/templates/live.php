<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckkq_live_rooms();
$live = array_values( array_filter( ckkq_live_feed(), function ( $m ) { return ! ckkq_streams_for( $m ); } ) );
$bc = ckkq_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckkq_featured( 30, 6 ), function ( $m ) { return ! ckkq_is_live( $m ); } ) );
get_header();
?>
<div class="ckkq-wrap page">
	<?php echo ckkq_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckkq-phead">
		<div>
			<span class="ckkq-eyebrow"><i class="ckkq-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckkq-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckkq_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckkq_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckkq-ico ckkq-ico-mic"></i>' ); ?>
		<div class="ckkq-tiles ckkq-big"><?php
		foreach ( $rooms as $m ) {
			echo ckkq_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckkq-empty ckkq-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckkqc_chat_box( CKKQ_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckkq-sec-in" id="ckkq-lich-phat-song">
			<?php echo ckkq_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckkq-ico ckkq-ico-cal"></i>' ); ?>
			<div class="ckkq-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckkq-dhead ckkq-pad"><?php echo esc_html( ckkq_date_label( $d, true ) ); ?></h3>
					<div class="ckkq-brows"><?php
					foreach ( $list as $e ) {
						echo ckkq_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckkq-sec-in">
			<?php echo ckkq_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckkq-ico ckkq-ico-live"></i>' ); ?>
			<div class="ckkq-tiles"><?php
			foreach ( $live as $m ) {
				echo ckkq_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckkq-sec-in">
			<?php echo ckkq_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckkq-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckkq_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
