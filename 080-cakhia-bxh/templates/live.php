<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckbx_live_rooms();
$live = array_values( array_filter( ckbx_live_feed(), function ( $m ) { return ! ckbx_streams_for( $m ); } ) );
$bc = ckbx_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckbx_featured( 30, 6 ), function ( $m ) { return ! ckbx_is_live( $m ); } ) );
get_header();
?>
<div class="ckbx-wrap page">
	<?php echo ckbx_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckbx-phead">
		<div>
			<span class="ckbx-eyebrow"><i class="ckbx-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckbx-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckbx_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckbx_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckbx-ico ckbx-ico-mic"></i>' ); ?>
		<div class="ckbx-tiles ckbx-big"><?php
		foreach ( $rooms as $m ) {
			echo ckbx_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckbx-empty ckbx-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckbxc_chat_box( CKBX_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckbx-sec-in" id="ckbx-lich-phat-song">
			<?php echo ckbx_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckbx-ico ckbx-ico-cal"></i>' ); ?>
			<div class="ckbx-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckbx-dhead ckbx-pad"><?php echo esc_html( ckbx_date_label( $d, true ) ); ?></h3>
					<div class="ckbx-brows"><?php
					foreach ( $list as $e ) {
						echo ckbx_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckbx-sec-in">
			<?php echo ckbx_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckbx-ico ckbx-ico-live"></i>' ); ?>
			<div class="ckbx-tiles"><?php
			foreach ( $live as $m ) {
				echo ckbx_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckbx-sec-in">
			<?php echo ckbx_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckbx-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckbx_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
