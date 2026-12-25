<?php
defined( 'ABSPATH' ) || exit;
$leagues   = $args['leagues'] ?? [];
$highlight = $args['highlight'] ?? [];
$title     = $args['title'] ?? 'Bảng xếp hạng';
if ( ! $leagues ) {
	return;
}
?>
<div class="ckts-card ckts-side-st" data-tabs>
	<div class="ckts-card-h"><h3><i class="ckts-ico ckts-ico-chart"></i><?php echo esc_html( $title ); ?></h3></div>
	<?php if ( count( $leagues ) > 1 ) : ?>
	<div class="ckts-chips" role="tablist">
		<?php $i = 0; foreach ( $leagues as $l ) : ?>
			<button type="button" class="ckts-chip <?php echo 0 === $i++ ? 'ckts-on' : ''; ?>" data-tab="st<?php echo (int) $l['id']; ?>" title="<?php echo esc_attr( $l['name'] ); ?>"><?php echo ckts_img( $l['logo'], $l['name'], 'ckts-ll', 20, 'league' ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $i = 0; foreach ( $leagues as $l ) : ?>
		<div data-pane="st<?php echo (int) $l['id']; ?>" <?php echo $i++ ? 'hidden' : ''; ?>>
			<a class="ckts-side-st-name" href="<?php echo esc_url( ckts_url_standings( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?> <small>Xem đầy đủ →</small></a>
			<?php echo ckts_standings_table( ckts_standings( $l['id'] ), $highlight, 10 ); ?>
		</div>
	<?php endforeach; ?>
</div>
