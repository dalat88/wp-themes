<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckpr_live_rooms();
$live = array_values( array_filter( ckpr_live_feed(), function ( $m ) { return ! ckpr_streams_for( $m ); } ) );
$bc = ckpr_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckpr_featured( 30, 6 ), function ( $m ) { return ! ckpr_is_live( $m ); } ) );
get_header();
?>
<div class="ckpr-wrap page">
	<?php echo ckpr_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckpr-phead">
		<div>
			<span class="ckpr-eyebrow"><i class="ckpr-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckpr-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckpr_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckpr_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckpr-ico ckpr-ico-mic"></i>' ); ?>
		<div class="ckpr-tiles ckpr-big"><?php
		foreach ( $rooms as $m ) {
			echo ckpr_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckpr-empty ckpr-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckprc_chat_box( CKPR_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckpr-sec-in" id="ckpr-lich-phat-song">
			<?php echo ckpr_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckpr-ico ckpr-ico-cal"></i>' ); ?>
			<div class="ckpr-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckpr-dhead ckpr-pad"><?php echo esc_html( ckpr_date_label( $d, true ) ); ?></h3>
					<div class="ckpr-brows"><?php
					foreach ( $list as $e ) {
						echo ckpr_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckpr-sec-in">
			<?php echo ckpr_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckpr-ico ckpr-ico-live"></i>' ); ?>
			<div class="ckpr-tiles"><?php
			foreach ( $live as $m ) {
				echo ckpr_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckpr-sec-in">
			<?php echo ckpr_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckpr-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckpr_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
