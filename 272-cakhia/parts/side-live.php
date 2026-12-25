<?php
defined( 'ABSPATH' ) || exit;
$exclude = (int) ( $args['exclude'] ?? 0 );
$exev    = (string) ( $args['exclude_ev'] ?? '' );
$list    = array_values( array_filter( ck_live_feed(), function ( $m ) use ( $exclude, $exev ) { return ( ! $exclude || $m['id'] !== $exclude ) && ( '' === $exev || ( $m['eid'] ?? '' ) !== $exev ); } ) );
$title   = 'Đang trực tiếp';
if ( ! $list ) {
	$list  = array_values( array_filter( ck_featured( 12, 48 ), function ( $m ) use ( $exclude ) { return $m['id'] !== $exclude; } ) );
	$title = 'Sắp diễn ra';
}
$list = array_slice( $list, 0, $args['limit'] ?? 10 );
if ( ! $list ) {
	return;
}
?>
<div class="ck-card ck-side-live">
	<div class="ck-card-h"><h3><i class="ck-ico ck-ico-live"></i><?php echo esc_html( $title ); ?></h3><a href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Tất cả</a></div>
	<div class="ck-side-live-b">
		<?php foreach ( $list as $m ) : $sc = ck_has_score( $m ); ?>
			<a class="ck-slive ck-is-<?php echo esc_attr( ck_state( $m ) ); ?>" href="<?php echo esc_url( ck_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>">
				<span class="ck-slive-lg"><span><?php echo ck_streams_for( $m ) ? '<i class="ck-tv">BLV</i> ' : ''; ?><?php echo esc_html( $m['league']['name'] ); ?></span> <?php echo 'ns' === ck_state( $m ) && $m['date'] !== wp_date( 'Y-m-d' ) ? '<time>' . esc_html( wp_date( 'd/m', $m['ts'] ) ) . '</time>' : ''; ?><?php echo ck_status_badge( $m, true ); ?></span>
				<span class="ck-slive-t"><?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 20 ); ?><em><?php echo esc_html( $m['home']['name'] ); ?></em><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b></span>
				<span class="ck-slive-t"><?php echo ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 20 ); ?><em><?php echo esc_html( $m['away']['name'] ); ?></em><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
