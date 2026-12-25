<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckdd_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckdd-card ckdd-side-bc">
	<div class="ckdd-card-h"><h3><i class="ckdd-ico ckdd-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckdd-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckdd-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckdd_match( $e['fid'] ) : null;
			$url = $fm ? ckdd_url_match( $fm ) : ckdd_url_match( $e ); ?>
			<a class="ckdd-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckdd-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckdd_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckdd-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckdd-brow-sport ckdd-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
