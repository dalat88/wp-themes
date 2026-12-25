<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = array_reverse( ckar_date_range( -7, 0 ) );
ckar_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckar_day_count( $d, 'results' );
}
$first = $count[ $today ] ? $today : $dates[1];
$block = ckar_day_block( $first, 'results' );
get_header();
?>
<div class="ckar-wrap page" data-days data-type="results" data-default="<?php echo esc_attr( $first ); ?>">
	<?php echo ckar_breadcrumb( [ [ 'Kết quả bóng đá', '' ] ] ); ?>
	<div class="ckar-phead">
		<div>
			<span class="ckar-eyebrow">Cập nhật ngay khi trận đấu kết thúc</span>
			<h1>Kết quả bóng đá <span class="ckar-grad" data-day-title><?php echo esc_html( $block['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $first ]; ?></b> trận đã có kết quả trong ngày · tổng <?php echo (int) array_sum( $count ); ?> trận trong 7 ngày qua.</p>
		</div>
	</div>
	<div class="ckar-days">
		<?php foreach ( array_reverse( $dates ) as $d ) : ?>
			<a class="ckar-day <?php echo $d === $first ? 'ckar-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckar_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckar_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckar-layout">
		<div class="ckar-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckar-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $first ? '' : 'hidden data-day-load'; ?>><?php echo $d === $first ? $block['html'] : '<div class="ckar-mc-b"><div class="ckar-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckar-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-standings', null, [ 'leagues' => array_filter( array_map( 'ckar_league', [ 39, 140, 135, 78, 61 ] ) ) ] ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
