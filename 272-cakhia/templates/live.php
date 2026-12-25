<?php
defined( 'ABSPATH' ) || exit;
$rooms = ck_live_rooms();
$live = array_values( array_filter( ck_live_feed(), function ( $m ) { return ! ck_streams_for( $m ); } ) );
$bc = ck_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ck_featured( 30, 6 ), function ( $m ) { return ! ck_is_live( $m ); } ) );
get_header();
?>
<div class="ck-wrap page">
	<?php echo ck_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ck-phead">
		<div>
			<span class="ck-eyebrow"><i class="ck-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ck-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ck_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ck_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ck-ico ck-ico-mic"></i>' ); ?>
		<div class="ck-tiles ck-big"><?php
		foreach ( $rooms as $m ) {
			echo ck_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ck-empty ck-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckc_chat_box( CK_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ck-sec-in" id="ck-lich-phat-song">
			<?php echo ck_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ck-ico ck-ico-cal"></i>' ); ?>
			<div class="ck-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ck-dhead ck-pad"><?php echo esc_html( ck_date_label( $d, true ) ); ?></h3>
					<div class="ck-brows"><?php
					foreach ( $list as $e ) {
						echo ck_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ck-sec-in">
			<?php echo ck_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ck-ico ck-ico-live"></i>' ); ?>
			<div class="ck-tiles"><?php
			foreach ( $live as $m ) {
				echo ck_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ck-sec-in">
			<?php echo ck_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ck-tiles"><?php
			foreach ( $soon as $m ) {
				echo ck_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
