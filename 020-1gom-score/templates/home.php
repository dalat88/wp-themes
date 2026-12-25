<?php
defined( 'ABSPATH' ) || exit;
GOSC_API::prefetch( [
	'video/livestream.json',
	'video/all.json',
	'leagues.json',
	'odds/' . gosc_today( 'Ymd' ) . '.json'
] );
$ctx = gosc_ctx();
$feed = $ctx['data'];
$matches = is_wp_error( $feed ) ? [] : $feed['matches'];
$leagues = is_wp_error( $feed ) ? [] : $feed['leagues'];
usort( $matches, fn ( $a, $b ) => $a['ts'] <=> $b['ts'] );
$live = array_values( array_filter( $matches, fn ( $m ) => in_array( gosc_state( $m ), [ 'live', 'ht' ], true ) ) );
$priority = static fn ( $m ) => [
	! $m['hot'],
	gosc_league_rank( $leagues[ $m['league'] ] ?? gosc_league_record( [ 'id' => $m['league'] ] ) ),
	$m['ts']
];
usort( $live, static fn ( $a, $b ) => $priority( $a ) <=> $priority( $b ) );
$next = array_values( array_filter( $matches, fn ( $m ) => gosc_state( $m ) === 'ns' && $m['ts'] > time() ) );
$done = array_reverse( array_values(
	array_filter(
		$matches,
		fn ( $m ) => gosc_state( $m ) === 'done' && is_numeric( $m['gh'] ) && is_numeric( $m['ga'] )
	)
) );
get_header();
?>
<div class="gosc-envelope gosc-desk">
<header class="gosc-cap"><div><small>1GOM Score &nbsp; / &nbsp; <?php echo esc_html( gosc_date_label( gosc_today( 'Ymd' ) ) ); ?></small><h2>Tỷ số trực tiếp</h2></div><a href="<?php echo esc_url( gosc_url( 'fixtures' ) ); ?>">Lịch bóng đá ↗</a></header>
<div class="gosc-gridscore" data-live-date="<?php echo esc_attr( gosc_today( 'Ymd' ) ); ?>"><?php gosc_tickets( $live ?: ( $next ?: $done ), $leagues, 8 ); ?></div>
<?php gosc_board( $matches, $leagues, 'Trung tâm tỷ số' ); ?>

<?php echo gosc_intro('home'); ?>
</div>
<?php
get_footer();
