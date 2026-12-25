<?php
defined( 'ABSPATH' ) || exit;
$q = ck_sk_posts( [ 'per_page' => $args['limit'] ?? 5, 'exclude' => $args['exclude'] ?? [] ] );
if ( ! $q->posts ) {
	return;
}
?>
<div class="ck-card ck-side-sk">
	<div class="ck-card-h"><h3><i class="ck-ico ck-ico-chart"></i>Soi kèo mới</h3><a href="<?php echo esc_url( ck_sk_url() ); ?>">Tất cả</a></div>
	<div class="ck-side-sk-b">
		<?php foreach ( $q->posts as $p ) :
			$m = ck_sk_match( $p->ID );
			?>
			<a class="ck-sk-mini" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
				<?php if ( $m ) : ?><span class="ck-sk-mini-l"><?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 22 ) . ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 22 ); ?></span><?php endif; ?>
				<span class="ck-sk-mini-t"><b><?php echo esc_html( $m ? $m['home']['name'] . ' vs ' . $m['away']['name'] : get_the_title( $p ) ); ?></b><small><?php echo esc_html( $m ? $m['time'] . ' ' . ck_date_label( $m['date'] ) . ' · ' . $m['league']['name'] : get_the_date( 'd/m', $p ) ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
