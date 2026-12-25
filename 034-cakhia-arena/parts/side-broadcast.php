<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckar_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckar-card ckar-side-bc">
	<div class="ckar-card-h"><h3><i class="ckar-ico ckar-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckar-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckar-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckar_match( $e['fid'] ) : null;
			$url = $fm ? ckar_url_match( $fm ) : ckar_url_match( $e ); ?>
			<a class="ckar-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckar-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckar_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckar-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckar-brow-sport ckar-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
