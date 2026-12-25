<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckts_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckts-card ckts-side-bc">
	<div class="ckts-card-h"><h3><i class="ckts-ico ckts-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckts-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckts-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckts_match( $e['fid'] ) : null;
			$url = $fm ? ckts_url_match( $fm ) : ckts_url_match( $e ); ?>
			<a class="ckts-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckts-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckts_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckts-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckts-brow-sport ckts-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
