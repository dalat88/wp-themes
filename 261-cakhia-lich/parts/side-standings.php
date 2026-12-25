<?php
defined( 'ABSPATH' ) || exit;
$leagues   = $args['leagues'] ?? [];
$highlight = $args['highlight'] ?? [];
$title     = $args['title'] ?? 'Bảng xếp hạng';
if ( ! $leagues ) {
	return;
}
?>
<div class="ckli-card ckli-side-st" data-tabs>
	<div class="ckli-card-h"><h3><i class="ckli-ico ckli-ico-chart"></i><?php echo esc_html( $title ); ?></h3></div>
	<?php if ( count( $leagues ) > 1 ) : ?>
	<div class="ckli-chips" role="tablist">
		<?php $i = 0; foreach ( $leagues as $l ) : ?>
			<button type="button" class="ckli-chip <?php echo 0 === $i++ ? 'ckli-on' : ''; ?>" data-tab="st<?php echo (int) $l['id']; ?>" title="<?php echo esc_attr( $l['name'] ); ?>"><?php echo ckli_img( $l['logo'], $l['name'], 'ckli-ll', 20, 'league' ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $i = 0; foreach ( $leagues as $l ) : ?>
		<div data-pane="st<?php echo (int) $l['id']; ?>" <?php echo $i++ ? 'hidden' : ''; ?>>
			<a class="ckli-side-st-name" href="<?php echo esc_url( ckli_url_standings( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?> <small>Xem đầy đủ →</small></a>
			<?php echo ckli_standings_table( ckli_standings( $l['id'] ), $highlight, 10 ); ?>
		</div>
	<?php endforeach; ?>
</div>
