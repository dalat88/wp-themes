<?php
defined( 'ABSPATH' ) || exit;
$list = array_slice( ck_broadcast_upcoming( 40 ), 0, $args['limit'] ?? 8 );
if ( ! $list ) {
	return;
}
?>
<div class="ck-card ck-side-bc">
	<div class="ck-card-h"><h3><i class="ck-ico ck-ico-mic"></i>Lịch phát sóng BLV</h3><a href="<?php echo esc_url( home_url( 'truc-tiep/#ck-lich-phat-song' ) ); ?>">Tất cả</a></div>
	<div class="ck-side-bc-b">
		<?php foreach ( $list as $e ) :
			$fm  = $e['fid'] ? ck_match( $e['fid'] ) : null;
			$url = $fm ? ck_url_match( $fm ) : ck_url_match( $e ); ?>
			<a class="ck-sbc" href="<?php echo esc_url( $url ); ?>">
				<span class="ck-sbc-t"><b><?php echo esc_html( $e['time'] ); ?></b><small><?php echo esc_html( ck_date_label( $e['date'] ) ); ?></small></span>
				<span class="ck-sbc-m"><em><?php echo esc_html( $e['home']['name'] . ' vs ' . $e['away']['name'] ); ?></em><small><span class="ck-brow-sport ck-s<?php echo (int) $e['ty']; ?>"><?php echo esc_html( $e['sport'] ); ?></span><?php echo esc_html( $e['league']['name'] ); ?></small></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
