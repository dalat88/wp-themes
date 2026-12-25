<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = ckkq_date_range( 0, 7 );
ckkq_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckkq_day_count( $d, 'schedule' );
}
$first = ckkq_day_block( $today, 'schedule' );
get_header();
?>
<div class="ckkq-wrap page" data-days data-type="schedule" data-default="<?php echo esc_attr( $today ); ?>">
	<?php echo ckkq_breadcrumb( [ [ 'Lịch thi đấu', '' ] ] ); ?>
	<div class="ckkq-phead">
		<div>
			<span class="ckkq-eyebrow">Giờ Việt Nam (GMT+7)</span>
			<h1>Lịch thi đấu bóng đá <span class="ckkq-grad" data-day-title><?php echo esc_html( $first['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $today ]; ?></b> trận đấu trong ngày · <?php echo (int) array_sum( $count ); ?> trận trong <?php echo count( $dates ); ?> ngày. Bấm vào trận để vào phòng live khi bóng lăn.</p>
		</div>
	</div>
	<div class="ckkq-days">
		<?php foreach ( $dates as $d ) : ?>
			<a class="ckkq-day <?php echo $d === $today ? 'ckkq-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckkq_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckkq_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckkq-layout">
		<div class="ckkq-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckkq-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $today ? '' : 'hidden data-day-load'; ?>><?php echo $d === $today ? $first['html'] : '<div class="ckkq-mc-b"><div class="ckkq-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckkq-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
