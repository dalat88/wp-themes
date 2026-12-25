<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckts_live_rooms();
$live = array_values( array_filter( ckts_live_feed(), function ( $m ) { return ! ckts_streams_for( $m ); } ) );
$bc = ckts_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckts_featured( 30, 6 ), function ( $m ) { return ! ckts_is_live( $m ); } ) );
get_header();
?>
<div class="ckts-wrap page">
	<?php echo ckts_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckts-phead">
		<div>
			<span class="ckts-eyebrow"><i class="ckts-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckts-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckts_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckts_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckts-ico ckts-ico-mic"></i>' ); ?>
		<div class="ckts-tiles ckts-big"><?php
		foreach ( $rooms as $m ) {
			echo ckts_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckts-empty ckts-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo cktsc_chat_box( CKTS_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckts-sec-in" id="ckts-lich-phat-song">
			<?php echo ckts_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckts-ico ckts-ico-cal"></i>' ); ?>
			<div class="ckts-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckts-dhead ckts-pad"><?php echo esc_html( ckts_date_label( $d, true ) ); ?></h3>
					<div class="ckts-brows"><?php
					foreach ( $list as $e ) {
						echo ckts_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckts-sec-in">
			<?php echo ckts_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckts-ico ckts-ico-live"></i>' ); ?>
			<div class="ckts-tiles"><?php
			foreach ( $live as $m ) {
				echo ckts_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckts-sec-in">
			<?php echo ckts_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckts-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckts_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
