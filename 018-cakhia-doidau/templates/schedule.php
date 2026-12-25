<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = ckdd_date_range( 0, 7 );
ckdd_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckdd_day_count( $d, 'schedule' );
}
$first = ckdd_day_block( $today, 'schedule' );
get_header();
?>
<div class="ckdd-wrap page" data-days data-type="schedule" data-default="<?php echo esc_attr( $today ); ?>">
	<?php echo ckdd_breadcrumb( [ [ 'Lịch thi đấu', '' ] ] ); ?>
	<div class="ckdd-phead">
		<div>
			<span class="ckdd-eyebrow">Giờ Việt Nam (GMT+7)</span>
			<h1>Lịch thi đấu bóng đá <span class="ckdd-grad" data-day-title><?php echo esc_html( $first['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $today ]; ?></b> trận đấu trong ngày · <?php echo (int) array_sum( $count ); ?> trận trong <?php echo count( $dates ); ?> ngày. Bấm vào trận để vào phòng live khi bóng lăn.</p>
		</div>
	</div>
	<div class="ckdd-days">
		<?php foreach ( $dates as $d ) : ?>
			<a class="ckdd-day <?php echo $d === $today ? 'ckdd-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckdd_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckdd_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckdd-layout">
		<div class="ckdd-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckdd-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $today ? '' : 'hidden data-day-load'; ?>><?php echo $d === $today ? $first['html'] : '<div class="ckdd-mc-b"><div class="ckdd-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckdd-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
