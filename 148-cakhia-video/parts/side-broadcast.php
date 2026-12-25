<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckvd_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckvd-card ckvd-side-bc">
	<div class="ckvd-card-h"><h3><i class="ckvd-ico ckvd-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckvd-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckvd-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckvd_match( $e['fid'] ) : null;
			$url = $fm ? ckvd_url_match( $fm ) : ckvd_url_match( $e ); ?>
			<a class="ckvd-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckvd-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckvd_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckvd-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckvd-brow-sport ckvd-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
