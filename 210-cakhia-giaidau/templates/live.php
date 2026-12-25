<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckgd_live_rooms();
$live = array_values( array_filter( ckgd_live_feed(), function ( $m ) { return ! ckgd_streams_for( $m ); } ) );
$bc = ckgd_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckgd_featured( 30, 6 ), function ( $m ) { return ! ckgd_is_live( $m ); } ) );
get_header();
?>
<div class="ckgd-wrap page">
	<?php echo ckgd_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckgd-phead">
		<div>
			<span class="ckgd-eyebrow"><i class="ckgd-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckgd-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckgd_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckgd_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckgd-ico ckgd-ico-mic"></i>' ); ?>
		<div class="ckgd-tiles ckgd-big"><?php
		foreach ( $rooms as $m ) {
			echo ckgd_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckgd-empty ckgd-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckgdc_chat_box( CKGD_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckgd-sec-in" id="ckgd-lich-phat-song">
			<?php echo ckgd_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckgd-ico ckgd-ico-cal"></i>' ); ?>
			<div class="ckgd-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckgd-dhead ckgd-pad"><?php echo esc_html( ckgd_date_label( $d, true ) ); ?></h3>
					<div class="ckgd-brows"><?php
					foreach ( $list as $e ) {
						echo ckgd_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckgd-sec-in">
			<?php echo ckgd_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckgd-ico ckgd-ico-live"></i>' ); ?>
			<div class="ckgd-tiles"><?php
			foreach ( $live as $m ) {
				echo ckgd_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckgd-sec-in">
			<?php echo ckgd_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckgd-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckgd_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
