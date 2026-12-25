<?php
defined( 'ABSPATH' ) || exit;
$leagues   = $args['leagues'] ?? [];
$highlight = $args['highlight'] ?? [];
$title     = $args['title'] ?? 'Bảng xếp hạng';
if ( ! $leagues ) {
	return;
}
?>
<div class="ckst-card ckst-side-st" data-tabs>
	<div class="ckst-card-h"><h3><i class="ckst-ico ckst-ico-chart"></i><?php echo esc_html( $title ); ?></h3></div>
	<?php if ( count( $leagues ) > 1 ) : ?>
	<div class="ckst-chips" role="tablist">
		<?php $i = 0; foreach ( $leagues as $l ) : ?>
			<button type="button" class="ckst-chip <?php echo 0 === $i++ ? 'ckst-on' : ''; ?>" data-tab="st<?php echo (int) $l['id']; ?>" title="<?php echo esc_attr( $l['name'] ); ?>"><?php echo ckst_img( $l['logo'], $l['name'], 'ckst-ll', 20, 'league' ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $i = 0; foreach ( $leagues as $l ) : ?>
		<div data-pane="st<?php echo (int) $l['id']; ?>" <?php echo $i++ ? 'hidden' : ''; ?>>
			<a class="ckst-side-st-name" href="<?php echo esc_url( ckst_url_standings( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?> <small>Xem đầy đủ →</small></a>
			<?php echo ckst_standings_table( ckst_standings( $l['id'] ), $highlight, 10 ); ?>
		</div>
	<?php endforeach; ?>
</div>
