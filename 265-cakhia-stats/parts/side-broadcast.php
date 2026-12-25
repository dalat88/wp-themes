<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckst_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckst-card ckst-side-bc">
	<div class="ckst-card-h"><h3><i class="ckst-ico ckst-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckst-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckst-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckst_match( $e['fid'] ) : null;
			$url = $fm ? ckst_url_match( $fm ) : ckst_url_match( $e ); ?>
			<a class="ckst-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckst-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckst_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckst-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckst-brow-sport ckst-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
