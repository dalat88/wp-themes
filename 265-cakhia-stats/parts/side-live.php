<?php
defined( 'ABSPATH' ) || exit;
$exclude = (int) ( $args['exclude'] ?? 0 );
$exev    = (string) ( $args['exclude_ev'] ?? '' );
$list    = array_values( array_filter( ckst_live_feed(), function ( $m ) use ( $exclude, $exev ) { return ( ! $exclude || $m['id'] !== $exclude ) && ( '' === $exev || ( $m['eid'] ?? '' ) !== $exev ); } ) );
$title   = 'Đang trực tiếp';
if ( ! $list ) {
	$list  = array_values( array_filter( ckst_featured( 12, 48 ), function ( $m ) use ( $exclude ) { return $m['id'] !== $exclude; } ) );
	$title = 'Sắp diễn ra';
}
$list = array_slice( $list, 0, $args['limit'] ?? 10 );
if ( ! $list ) {
	return;
}
?>
<div class="ckst-card ckst-side-live">
	<div class="ckst-card-h"><h3><i class="ckst-ico ckst-ico-live"></i><?php echo esc_html( $title ); ?></h3><a href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Tất cả</a></div>
	<div class="ckst-side-live-b">
		<?php foreach ( $list as $m ) : $sc = ckst_has_score( $m ); ?>
			<a class="ckst-slive ckst-is-<?php echo esc_attr( ckst_state( $m ) ); ?>" href="<?php echo esc_url( ckst_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>">
				<span class="ckst-slive-lg"><span><?php echo ckst_streams_for( $m ) ? '<i class="ckst-tv">BLV</i> ' : ''; ?><?php echo esc_html( $m['league']['name'] ); ?></span> <?php echo 'ns' === ckst_state( $m ) && $m['date'] !== wp_date( 'Y-m-d' ) ? '<time>' . esc_html( wp_date( 'd/m', $m['ts'] ) ) . '</time>' : ''; ?><?php echo ckst_status_badge( $m, true ); ?></span>
				<span class="ckst-slive-t"><?php echo ckst_img( $m['home']['logo'], $m['home']['name'], 'ckst-tl', 20 ); ?><em><?php echo esc_html( $m['home']['name'] ); ?></em><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b></span>
				<span class="ckst-slive-t"><?php echo ckst_img( $m['away']['logo'], $m['away']['name'], 'ckst-tl', 20 ); ?><em><?php echo esc_html( $m['away']['name'] ); ?></em><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
