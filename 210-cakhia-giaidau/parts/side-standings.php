<?php
defined( 'ABSPATH' ) || exit;
$leagues   = $args['leagues'] ?? [];
$highlight = $args['highlight'] ?? [];
$title     = $args['title'] ?? 'Bảng xếp hạng';
if ( ! $leagues ) {
	return;
}
?>
<div class="ckgd-card ckgd-side-st" data-tabs>
	<div class="ckgd-card-h"><h3><i class="ckgd-ico ckgd-ico-chart"></i><?php echo esc_html( $title ); ?></h3></div>
	<?php if ( count( $leagues ) > 1 ) : ?>
	<div class="ckgd-chips" role="tablist">
		<?php $i = 0; foreach ( $leagues as $l ) : ?>
			<button type="button" class="ckgd-chip <?php echo 0 === $i++ ? 'ckgd-on' : ''; ?>" data-tab="st<?php echo (int) $l['id']; ?>" title="<?php echo esc_attr( $l['name'] ); ?>"><?php echo ckgd_img( $l['logo'], $l['name'], 'ckgd-ll', 20, 'league' ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php $i = 0; foreach ( $leagues as $l ) : ?>
		<div data-pane="st<?php echo (int) $l['id']; ?>" <?php echo $i++ ? 'hidden' : ''; ?>>
			<a class="ckgd-side-st-name" href="<?php echo esc_url( ckgd_url_standings( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?> <small>Xem đầy đủ →</small></a>
			<?php echo ckgd_standings_table( ckgd_standings( $l['id'] ), $highlight, 10 ); ?>
		</div>
	<?php endforeach; ?>
</div>
