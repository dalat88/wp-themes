<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckli_live_rooms();
$live = array_values( array_filter( ckli_live_feed(), function ( $m ) { return ! ckli_streams_for( $m ); } ) );
$bc = ckli_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckli_featured( 30, 6 ), function ( $m ) { return ! ckli_is_live( $m ); } ) );
get_header();
?>
<div class="ckli-wrap page">
	<?php echo ckli_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckli-phead">
		<div>
			<span class="ckli-eyebrow"><i class="ckli-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckli-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckli_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckli_section_head( 'Phòng live có BLV', 'Bình luận tiếng Việt – chất lượng HD, chọn phòng để xem ngay', '', '', '<i class="ckli-ico ckli-ico-mic"></i>' ); ?>
		<div class="ckli-tiles ckli-big"><?php
		foreach ( $rooms as $m ) {
			echo ckli_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckli-empty ckli-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo cklic_chat_box( CKLI_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckli-sec-in" id="ckli-lich-phat-song">
			<?php echo ckli_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckli-ico ckli-ico-cal"></i>' ); ?>
			<div class="ckli-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckli-dhead ckli-pad"><?php echo esc_html( ckli_date_label( $d, true ) ); ?></h3>
					<div class="ckli-brows"><?php
					foreach ( $list as $e ) {
						echo ckli_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckli-sec-in">
			<?php echo ckli_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckli-ico ckli-ico-live"></i>' ); ?>
			<div class="ckli-tiles"><?php
			foreach ( $live as $m ) {
				echo ckli_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckli-sec-in">
			<?php echo ckli_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckli-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckli_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
