<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckar_live_rooms();
$live = array_values( array_filter( ckar_live_feed(), function ( $m ) { return ! ckar_streams_for( $m ); } ) );
$bc = ckar_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckar_featured( 30, 6 ), function ( $m ) { return ! ckar_is_live( $m ); } ) );
get_header();
?>
<div class="ckar-wrap page">
	<?php echo ckar_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckar-phead">
		<div>
			<span class="ckar-eyebrow"><i class="ckar-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckar-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckar_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckar_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckar-ico ckar-ico-mic"></i>' ); ?>
		<div class="ckar-tiles ckar-big"><?php
		foreach ( $rooms as $m ) {
			echo ckar_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckar-empty ckar-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckarc_chat_box( CKAR_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckar-sec-in" id="ckar-lich-phat-song">
			<?php echo ckar_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckar-ico ckar-ico-cal"></i>' ); ?>
			<div class="ckar-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckar-dhead ckar-pad"><?php echo esc_html( ckar_date_label( $d, true ) ); ?></h3>
					<div class="ckar-brows"><?php
					foreach ( $list as $e ) {
						echo ckar_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckar-sec-in">
			<?php echo ckar_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckar-ico ckar-ico-live"></i>' ); ?>
			<div class="ckar-tiles"><?php
			foreach ( $live as $m ) {
				echo ckar_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckar-sec-in">
			<?php echo ckar_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckar-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckar_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
