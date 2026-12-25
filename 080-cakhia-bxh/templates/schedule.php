<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = ckbx_date_range( 0, 7 );
ckbx_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckbx_day_count( $d, 'schedule' );
}
$first = ckbx_day_block( $today, 'schedule' );
get_header();
?>
<div class="ckbx-wrap page" data-days data-type="schedule" data-default="<?php echo esc_attr( $today ); ?>">
	<?php echo ckbx_breadcrumb( [ [ 'Lịch thi đấu', '' ] ] ); ?>
	<div class="ckbx-phead">
		<div>
			<span class="ckbx-eyebrow">Giờ Việt Nam (GMT+7)</span>
			<h1>Lịch thi đấu bóng đá <span class="ckbx-grad" data-day-title><?php echo esc_html( $first['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $today ]; ?></b> trận đấu trong ngày · <?php echo (int) array_sum( $count ); ?> trận trong <?php echo count( $dates ); ?> ngày. Bấm vào trận để vào phòng live khi bóng lăn.</p>
		</div>
	</div>
	<div class="ckbx-days">
		<?php foreach ( $dates as $d ) : ?>
			<a class="ckbx-day <?php echo $d === $today ? 'ckbx-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckbx_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckbx_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckbx-layout">
		<div class="ckbx-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckbx-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $today ? '' : 'hidden data-day-load'; ?>><?php echo $d === $today ? $first['html'] : '<div class="ckbx-mc-b"><div class="ckbx-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckbx-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
