<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckpr_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckpr-card ckpr-side-bc">
	<div class="ckpr-card-h"><h3><i class="ckpr-ico ckpr-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckpr-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckpr-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckpr_match( $e['fid'] ) : null;
			$url = $fm ? ckpr_url_match( $fm ) : ckpr_url_match( $e ); ?>
			<a class="ckpr-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckpr-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckpr_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckpr-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckpr-brow-sport ckpr-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
