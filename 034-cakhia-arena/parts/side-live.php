<?php
defined( 'ABSPATH' ) || exit;
$exclude = (int) ( $args['exclude'] ?? 0 );
$exev    = (string) ( $args['exclude_ev'] ?? '' );
$list    = array_values( array_filter( ckar_live_feed(), function ( $m ) use ( $exclude, $exev ) { return ( ! $exclude || $m['id'] !== $exclude ) && ( '' === $exev || ( $m['eid'] ?? '' ) !== $exev ); } ) );
$title   = 'Đang trực tiếp';
if ( ! $list ) {
	$list  = array_values( array_filter( ckar_featured( 12, 48 ), function ( $m ) use ( $exclude ) { return $m['id'] !== $exclude; } ) );
	$title = 'Sắp diễn ra';
}
$list = array_slice( $list, 0, $args['limit'] ?? 10 );
if ( ! $list ) {
	return;
}
?>
<div class="ckar-card ckar-side-live">
	<div class="ckar-card-h"><h3><i class="ckar-ico ckar-ico-live"></i><?php echo esc_html( $title ); ?></h3><a href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Tất cả</a></div>
	<div class="ckar-side-live-b">
		<?php foreach ( $list as $m ) : $sc = ckar_has_score( $m ); ?>
			<a class="ckar-slive ckar-is-<?php echo esc_attr( ckar_state( $m ) ); ?>" href="<?php echo esc_url( ckar_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>">
				<span class="ckar-slive-lg"><span><?php echo ckar_streams_for( $m ) ? '<i class="ckar-tv">BLV</i> ' : ''; ?><?php echo esc_html( $m['league']['name'] ); ?></span> <?php echo 'ns' === ckar_state( $m ) && $m['date'] !== wp_date( 'Y-m-d' ) ? '<time>' . esc_html( wp_date( 'd/m', $m['ts'] ) ) . '</time>' : ''; ?><?php echo ckar_status_badge( $m, true ); ?></span>
				<span class="ckar-slive-t"><?php echo ckar_img( $m['home']['logo'], $m['home']['name'], 'ckar-tl', 20 ); ?><em><?php echo esc_html( $m['home']['name'] ); ?></em><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b></span>
				<span class="ckar-slive-t"><?php echo ckar_img( $m['away']['logo'], $m['away']['name'], 'ckar-tl', 20 ); ?><em><?php echo esc_html( $m['away']['name'] ); ?></em><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
