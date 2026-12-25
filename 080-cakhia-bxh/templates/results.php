<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = array_reverse( ckbx_date_range( -7, 0 ) );
ckbx_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckbx_day_count( $d, 'results' );
}
$first = $count[ $today ] ? $today : $dates[1];
$block = ckbx_day_block( $first, 'results' );
get_header();
?>
<div class="ckbx-wrap page" data-days data-type="results" data-default="<?php echo esc_attr( $first ); ?>">
	<?php echo ckbx_breadcrumb( [ [ 'Kết quả bóng đá', '' ] ] ); ?>
	<div class="ckbx-phead">
		<div>
			<span class="ckbx-eyebrow">Cập nhật ngay khi trận đấu kết thúc</span>
			<h1>Kết quả bóng đá <span class="ckbx-grad" data-day-title><?php echo esc_html( $block['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $first ]; ?></b> trận đã có kết quả trong ngày · tổng <?php echo (int) array_sum( $count ); ?> trận trong 7 ngày qua.</p>
		</div>
	</div>
	<div class="ckbx-days">
		<?php foreach ( array_reverse( $dates ) as $d ) : ?>
			<a class="ckbx-day <?php echo $d === $first ? 'ckbx-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckbx_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckbx_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckbx-layout">
		<div class="ckbx-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckbx-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $first ? '' : 'hidden data-day-load'; ?>><?php echo $d === $first ? $block['html'] : '<div class="ckbx-mc-b"><div class="ckbx-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckbx-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-standings', null, [ 'leagues' => array_filter( array_map( 'ckbx_league', [ 39, 140, 135, 78, 61 ] ) ) ] ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
