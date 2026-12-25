<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = ckts_date_range( 0, 7 );
ckts_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckts_day_count( $d, 'schedule' );
}
$first = ckts_day_block( $today, 'schedule' );
get_header();
?>
<div class="ckts-wrap page" data-days data-type="schedule" data-default="<?php echo esc_attr( $today ); ?>">
	<?php echo ckts_breadcrumb( [ [ 'Lịch thi đấu', '' ] ] ); ?>
	<div class="ckts-phead">
		<div>
			<span class="ckts-eyebrow">Giờ Việt Nam (GMT+7)</span>
			<h1>Lịch thi đấu bóng đá <span class="ckts-grad" data-day-title><?php echo esc_html( $first['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $today ]; ?></b> trận đấu trong ngày · <?php echo (int) array_sum( $count ); ?> trận trong <?php echo count( $dates ); ?> ngày. Bấm vào trận để vào phòng live khi bóng lăn.</p>
		</div>
	</div>
	<div class="ckts-days">
		<?php foreach ( $dates as $d ) : ?>
			<a class="ckts-day <?php echo $d === $today ? 'ckts-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckts_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckts_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckts-layout">
		<div class="ckts-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckts-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $today ? '' : 'hidden data-day-load'; ?>><?php echo $d === $today ? $first['html'] : '<div class="ckts-mc-b"><div class="ckts-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckts-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
