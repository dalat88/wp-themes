<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckli_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckli-card ckli-side-bc">
	<div class="ckli-card-h"><h3><i class="ckli-ico ckli-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckli-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckli-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckli_match( $e['fid'] ) : null;
			$url = $fm ? ckli_url_match( $fm ) : ckli_url_match( $e ); ?>
			<a class="ckli-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckli-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckli_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckli-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckli-brow-sport ckli-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
