<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = array_reverse( ck_date_range( -7, 0 ) );
ck_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ck_day_count( $d, 'results' );
}
$first = $count[ $today ] ? $today : $dates[1];
$block = ck_day_block( $first, 'results' );
get_header();
?>
<div class="ck-wrap page" data-days data-type="results" data-default="<?php echo esc_attr( $first ); ?>">
	<?php echo ck_breadcrumb( [ [ 'Kết quả bóng đá', '' ] ] ); ?>
	<div class="ck-phead">
		<div>
			<span class="ck-eyebrow">Cập nhật ngay khi trận đấu kết thúc</span>
			<h1>Kết quả bóng đá <span class="ck-grad" data-day-title><?php echo esc_html( $block['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $first ]; ?></b> trận đã có kết quả trong ngày · tổng <?php echo (int) array_sum( $count ); ?> trận trong 7 ngày qua.</p>
		</div>
	</div>
	<div class="ck-days">
		<?php foreach ( array_reverse( $dates ) as $d ) : ?>
			<a class="ck-day <?php echo $d === $first ? 'ck-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ck_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ck_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ck-layout">
		<div class="ck-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ck-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $first ? '' : 'hidden data-day-load'; ?>><?php echo $d === $first ? $block['html'] : '<div class="ck-mc-b"><div class="ck-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ck-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-soikeo' ); ?>
			<?php get_template_part( 'parts/side-standings', null, [ 'leagues' => array_filter( array_map( 'ck_league', [ 39, 140, 135, 78, 61 ] ) ) ] ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
