<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckbx_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckbx-card ckbx-side-bc">
	<div class="ckbx-card-h"><h3><i class="ckbx-ico ckbx-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckbx-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckbx-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckbx_match( $e['fid'] ) : null;
			$url = $fm ? ckbx_url_match( $fm ) : ckbx_url_match( $e ); ?>
			<a class="ckbx-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckbx-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckbx_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckbx-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckbx-brow-sport ckbx-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
