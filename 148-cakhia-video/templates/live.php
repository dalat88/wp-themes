<?php
defined( 'ABSPATH' ) || exit;
$rooms = ckvd_live_rooms();
$live = array_values( array_filter( ckvd_live_feed(), function ( $m ) { return ! ckvd_streams_for( $m ); } ) );
$bc = ckvd_broadcast_upcoming( 80 );
$by = [];
foreach ( $bc as $e ) {
	$by[ $e['date'] ][] = $e;
}
$soon = array_values( array_filter( ckvd_featured( 30, 6 ), function ( $m ) { return ! ckvd_is_live( $m ); } ) );
get_header();
?>
<div class="ckvd-wrap page">
	<?php echo ckvd_breadcrumb( [ [ 'Trực tiếp bóng đá', '' ] ] ); ?>
	<div class="ckvd-phead">
		<div>
			<span class="ckvd-eyebrow"><i class="ckvd-dot"></i> Cập nhật mỗi 30 giây</span>
			<h1>Trực tiếp bóng đá <span class="ckvd-grad">hôm nay</span></h1>
			<p><b><?php echo count( $rooms ); ?></b> phòng live có bình luận viên · <b data-live-count><?php echo count( ckvd_live_matches() ); ?></b> trận đang diễn ra trên toàn thế giới.</p>
		</div>
	</div>

	<?php if ( $rooms ) : ?>
		<?php echo ckvd_section_head( 'Phòng live có BLV', 'Chọn phòng theo tên trận và bình luận viên.', '', '', '<i class="ckvd-ico ckvd-ico-mic"></i>' ); ?>
		<div class="ckvd-tiles ckvd-big"><?php
		foreach ( $rooms as $m ) {
			echo ckvd_live_tile( $m );
		}
		?></div>
	<?php else : ?>
		<div class="ckvd-empty ckvd-big"><p>Chưa có phòng live nào đang mở. Xem lịch phát sóng bên dưới nhé!</p></div>
	<?php endif; ?>

	<?php echo ckvdc_chat_box( CKVD_CHAT_ROOM, home_url( 'truc-tiep/' ) ); ?>

	<?php if ( $by ) : ?>
		<div class="ckvd-sec-in" id="ckvd-lich-phat-song">
			<?php echo ckvd_section_head( 'Lịch phát sóng', 'Các phòng live sẽ mở – bóng đá, bóng rổ, esports, võ thuật…', '', '', '<i class="ckvd-ico ckvd-ico-cal"></i>' ); ?>
			<div class="ckvd-mc">
				<?php foreach ( $by as $d => $list ) : ?>
					<h3 class="ckvd-dhead ckvd-pad"><?php echo esc_html( ckvd_date_label( $d, true ) ); ?></h3>
					<div class="ckvd-brows"><?php
					foreach ( $list as $e ) {
						echo ckvd_broadcast_row( $e );
					}
					?></div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="ckvd-sec-in">
			<?php echo ckvd_section_head( 'Tỉ số trực tiếp', 'Các trận khác đang diễn ra', '', '', '<i class="ckvd-ico ckvd-ico-live"></i>' ); ?>
			<div class="ckvd-tiles"><?php
			foreach ( $live as $m ) {
				echo ckvd_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>

	<?php if ( $soon ) : ?>
		<div class="ckvd-sec-in">
			<?php echo ckvd_section_head( 'Sắp bắt đầu', 'Các trận bóng lăn trong 6 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu' ); ?>
			<div class="ckvd-tiles"><?php
			foreach ( $soon as $m ) {
				echo ckvd_live_tile( $m );
			}
			?></div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
