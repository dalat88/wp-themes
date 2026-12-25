<?php
defined( 'ABSPATH' ) || exit;
$exclude = (int) ( $args['exclude'] ?? 0 );
$exev    = (string) ( $args['exclude_ev'] ?? '' );
$list    = array_values( array_filter( ckbx_live_feed(), function ( $m ) use ( $exclude, $exev ) { return ( ! $exclude || $m['id'] !== $exclude ) && ( '' === $exev || ( $m['eid'] ?? '' ) !== $exev ); } ) );
$title   = 'Đang trực tiếp';
if ( ! $list ) {
	$list  = array_values( array_filter( ckbx_featured( 12, 48 ), function ( $m ) use ( $exclude ) { return $m['id'] !== $exclude; } ) );
	$title = 'Sắp diễn ra';
}
$list = array_slice( $list, 0, $args['limit'] ?? 10 );
if ( ! $list ) {
	return;
}
?>
<div class="ckbx-card ckbx-side-live">
	<div class="ckbx-card-h"><h3><i class="ckbx-ico ckbx-ico-live"></i><?php echo esc_html( $title ); ?></h3><a href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Tất cả</a></div>
	<div class="ckbx-side-live-b">
		<?php foreach ( $list as $m ) : $sc = ckbx_has_score( $m ); ?>
			<a class="ckbx-slive ckbx-is-<?php echo esc_attr( ckbx_state( $m ) ); ?>" href="<?php echo esc_url( ckbx_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>">
				<span class="ckbx-slive-lg"><span><?php echo ckbx_streams_for( $m ) ? '<i class="ckbx-tv">BLV</i> ' : ''; ?><?php echo esc_html( $m['league']['name'] ); ?></span> <?php echo 'ns' === ckbx_state( $m ) && $m['date'] !== wp_date( 'Y-m-d' ) ? '<time>' . esc_html( wp_date( 'd/m', $m['ts'] ) ) . '</time>' : ''; ?><?php echo ckbx_status_badge( $m, true ); ?></span>
				<span class="ckbx-slive-t"><?php echo ckbx_img( $m['home']['logo'], $m['home']['name'], 'ckbx-tl', 20 ); ?><em><?php echo esc_html( $m['home']['name'] ); ?></em><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b></span>
				<span class="ckbx-slive-t"><?php echo ckbx_img( $m['away']['logo'], $m['away']['name'], 'ckbx-tl', 20 ); ?><em><?php echo esc_html( $m['away']['name'] ); ?></em><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
