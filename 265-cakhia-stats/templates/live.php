<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckst_live_rooms();
$live = array_values( array_filter( ckst_live_feed(), function ( $m ) { return ! ckst_streams_for( $m ); } ) );
$bc = ckst_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckst_featured( 30, 6 ), function ( $m ) { return ! ckst_is_live( $m ); } ) );
get_header();
?>
<div class="ckst-wrap page">
	<?php echo ckst_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckst-phead">
		<div>
			<span class="ckst-eyebrow"><i class="ckst-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckst-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckst_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckst_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckst-ico ckst-ico-mic"></i>' ); ?>
		<div class="ckst-tiles ckst-big"><?php
		foreach ( $rooms as $m ) {
			echo ckst_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckst-empty ckst-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckstc_chat_box( CKST_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckst-sec-in" id="ckst-lich-phat-song">
			<?php echo ckst_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckst-ico ckst-ico-cal"></i>' ); ?>
			<div class="ckst-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckst-dhead ckst-pad"><?php echo esc_html( ckst_date_label( $d, true ) ); ?></h3>
					<div class="ckst-brows"><?php
					foreach ( $list as $e ) {
						echo ckst_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckst-sec-in">
			<?php echo ckst_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckst-ico ckst-ico-live"></i>' ); ?>
			<div class="ckst-tiles"><?php
			foreach ( $live as $m ) {
				echo ckst_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckst-sec-in">
			<?php echo ckst_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckst-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckst_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
