<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date( 'Y-m-d' );
$dates = array_reverse( ckli_date_range( -7, 0 ) );
ckli_fx_warm( $dates );
$count = [];
foreach ( $dates as $d ) {
	$count[ $d ] = ckli_day_count( $d, 'results' );
}
$first = $count[ $today ] ? $today : $dates[1];
$block = ckli_day_block( $first, 'results' );
get_header();
?>
<div class="ckli-wrap page" data-days data-type="results" data-default="<?php echo esc_attr( $first ); ?>">
	<?php echo ckli_breadcrumb( [ [ 'Kết quả bóng đá', '' ] ] ); ?>
	<div class="ckli-phead">
		<div>
			<span class="ckli-eyebrow">Cập nhật ngay khi trận đấu kết thúc</span>
			<h1>Kết quả bóng đá <span class="ckli-grad" data-day-title><?php echo esc_html( $block['label'] ); ?></span></h1>
			<p><b data-day-count><?php echo (int) $count[ $first ]; ?></b> trận đã có kết quả trong ngày · tổng <?php echo (int) array_sum( $count ); ?> trận trong 7 ngày qua.</p>
		</div>
	</div>
	<div class="ckli-days">
		<?php foreach ( array_reverse( $dates ) as $d ) : ?>
			<a class="ckli-day <?php echo $d === $first ? 'ckli-on' : ''; ?>" href="#<?php echo esc_attr( $d ); ?>" data-day-link="<?php echo esc_attr( $d ); ?>" data-label="<?php echo esc_attr( mb_strtolower( ckli_date_label( $d, true ) ) ); ?>" data-count="<?php echo (int) $count[ $d ]; ?>">
				<small><?php echo esc_html( $d === $today ? 'Hôm nay' : ckli_weekday( $d ) ); ?></small><b><?php echo esc_html( gmdate( 'd/m', strtotime( $d ) ) ); ?></b><em><?php echo (int) $count[ $d ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="ckli-layout">
		<div class="ckli-layout-main">
			<?php foreach ( $dates as $d ) : ?>
				<div class="ckli-mc" data-day="<?php echo esc_attr( $d ); ?>" <?php echo $d === $first ? '' : 'hidden data-day-load'; ?>><?php echo $d === $first ? $block['html'] : '<div class="ckli-mc-b"><div class="ckli-empty"><p>Đang tải…</p></div></div>'; ?></div>
			<?php endforeach; ?>
		</div>
		<aside class="ckli-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-standings', null, [ 'leagues' => array_filter( array_map( 'ckli_league', [ 39, 140, 135, 78, 61 ] ) ) ] ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
