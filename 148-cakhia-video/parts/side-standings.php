<?php
defined( 'ABSPATH' ) || exit;
$leagues   = $args['leagues'] ?? [];
$highlight = $args['highlight'] ?? [];
$title     = $args['title'] ?? 'Bảng xếp hạng';
if ( ! $leagues ) {
	return;
}
?>
<div class="ckvd-card ckvd-side-st" data-tabs>
	<div class="ckvd-card-h"><h3><i class="ckvd-ico ckvd-ico-chart"></i><?php echo esc_html( $title ); ?></h3></div>
	<?php if ( count( $leagues ) > 1 ) : ?>
	<div class="ckvd-chips" role="tablist">
		<?php $i = 0; foreach ( $leagues as $l ) : ?>
			<button type="button" class="ckvd-chip <?php echo 0 === $i++ ? 'ckvd-on' : ''; ?>" data-tab="st<?php echo (int) $l['id']; ?>" title="<?php echo esc_attr( $l['name'] ); ?>"><?php echo ckvd_img( $l['logo'], $l['name'], 'ckvd-ll', 20, 'league' ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $i = 0; foreach ( $leagues as $l ) : ?>
		<div data-pane="st<?php echo (int) $l['id']; ?>" <?php echo $i++ ? 'hidden' : ''; ?>>
			<a class="ckvd-side-st-name" href="<?php echo esc_url( ckvd_url_standings( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?> <small>Xem đầy đủ →</small></a>
			<?php echo ckvd_standings_table( ckvd_standings( $l['id'] ), $highlight, 10 ); ?>
		</div>
	<?php endforeach; ?>
</div>
