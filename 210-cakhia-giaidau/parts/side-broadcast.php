<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckgd_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckgd-card ckgd-side-bc">
	<div class="ckgd-card-h"><h3><i class="ckgd-ico ckgd-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckgd-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckgd-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckgd_match( $e['fid'] ) : null;
			$url = $fm ? ckgd_url_match( $fm ) : ckgd_url_match( $e ); ?>
			<a class="ckgd-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckgd-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckgd_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckgd-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckgd-brow-sport ckgd-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
