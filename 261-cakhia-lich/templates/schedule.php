<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = ckli_date_range( 0, 7 );
ckli_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckli_day_count( $d, 'schedule' );
}
$first = ckli_day_block( $today, 'schedule' );
get_header();
?>
<div class="ckli-wrap page" data-days data-type="schedule" data-default="<?php echo esc_attr( $today ); ?>">
	<?php echo ckli_breadcrumb( [ [ 'Lịch thi đấu', '' ] ] ); ?>
	<div class="ckli-phead">
		<div>
			<span class="ckli-eyebrow">Giờ Việt Nam (GMT+7)</span>
			<h1>Lịch thi đấu bóng đá <span class="ckli-grad" data-day-title><?php echo esc_html( $first['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $today ]; ?></b> trận đấu trong ngày · <?php echo (int) array_sum( $count ); ?> trận trong <?php echo count( $dates ); ?> ngày. Bấm vào trận để vào phòng live khi bóng lăn.</p>
		</div>
	</div>
	<div class="ckli-days">
		<?php foreach ( $dates as $d ) : ?>
			<a class="ckli-day <?php echo $d === $today ? 'ckli-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckli_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckli_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckli-layout">
		<div class="ckli-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckli-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $today ? '' : 'hidden data-day-load'; ?>><?php echo $d === $today ? $first['html'] : '<div class="ckli-mc-b"><div class="ckli-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckli-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
