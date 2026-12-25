<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ckkq_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ckkq-card ckkq-side-bc">
	<div class="ckkq-card-h"><h3><i class="ckkq-ico ckkq-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ckkq-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ckkq-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ckkq_match( $e['fid'] ) : null;
			$url = $fm ? ckkq_url_match( $fm ) : ckkq_url_match( $e ); ?>
			<a class="ckkq-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ckkq-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ckkq_date_label( $e['date'] ) ); ?></small></span>
				<span class="ckkq-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ckkq-brow-sport ckkq-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
