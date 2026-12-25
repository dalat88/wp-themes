<?php
defined( 'ABSPATH' ) || exit;
$count = [];
$info  = [];
foreach ( ckkq_all_matches() as $m ) {
	$lid = $m['league']['id'];
	$count[ $lid ] = ( $count[ $lid ] ?? 0 ) + 1;
	$info[ $lid ]  = $m['league'];
}
uasort( $info, function ( $a, $b ) { return $a['prio'] <=> $b['prio']; } );
$info = array_slice( $info, 0, $args['limit'] ?? 14, true );
?>
<div class="ckkq-card ckkq-side-lg">
	<div class="ckkq-card-h"><h3><i class="ckkq-ico ckkq-ico-cup"></i>Giải đấu nổi bật</h3><a href="<?php echo esc_url( home_url( 'giai-dau/' ) ); ?>">Tất cả</a></div>
	<ul>
		<?php foreach ( $info as $lid => $l ) : ?>
			<li><a href="<?php echo esc_url( ckkq_url_league( $l ) ); ?>"><?php echo ckkq_img( $l['logo'], $l['name'], 'ckkq-ll', 22, 'league' ); ?><span><b><?php echo esc_html( $l['name'] ); ?></b><small><?php echo esc_html( $l['country'] ); ?></small></span><em><?php echo (int) $count[ $lid ]; ?></em></a></li>
		<?php endforeach; ?>
	</ul>
</div>
