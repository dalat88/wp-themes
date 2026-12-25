<?php
defined( 'ABSPATH' ) || exit;
XLT_API::prefetch( array(
	'leagues.json',
	'odds/' . xlt_today( 'Ymd' ) . '.json',
	'odds/' . xlt_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json',
	'video/livestream.json',
	'video/all.json',
	'video/live.json',
	'video/news.json'
) );
$live = xlt_streams_live();
$live = is_wp_error( $live ) ? array() : $live;
$next = xlt_streams_schedule();
$next = is_wp_error( $next ) ? array() : $next;
$all = array_merge( $live, $next );
usort( $all, fn ( $a, $b ) => $a['ts'] <=> $b['ts'] );
$channels = $live ?: $next;
$channels = array_slice( $channels, 0, count( $channels ) < 4 ? 3 : min( 8, 4 * intdiv( count( $channels ), 4 ) ) );
$rows = xlt_mk_next( 24, 12 );
$inplay = xlt_mk_inplay();
$videos = xlt_mk_videos()['news'];
get_header();
?>
<div class="xlt-holder xlt-flow">
    <?php if ( $channels ) : ?>
        <section class="xlt-channels">
            <header><h2><?php echo $live ? '<i class="xlt-spot"></i>Đang lên sóng' : 'Sắp lên sóng'; ?></h2><a href="<?php echo esc_url( xlt_url( 'stream' ) ); ?>">Tất cả kênh</a></header>
            <div><?php echo implode( '', array_map( 'xlt_channel', $channels, range( 1, count( $channels ) ) ) ); ?></div>
        </section>
    <?php endif; ?>
    <?php echo xlt_epg( $all, 7, 4 ); ?>
    <?php echo $videos ? xlt_card( XLT_SEO_PAGES['videos']['label'], xlt_mk_video_grid( array_slice( $videos, 0, 12 ) ), xlt_url( 'videos' ) ) : ''; ?>
    <div class="xlt-mosaic">
        <div class="xlt-flow">
            <?php if ( $rows ) : ?>
                <section class="xlt-shelf xlt-table"><header class="xlt-shelf-frontline"><h2>Tỷ lệ kèm trận trong ngày</h2><a href="<?php echo esc_url( xlt_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo xlt_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="xlt-shelf"><header class="xlt-shelf-frontline"><h2><?php echo esc_html( XLT_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( xlt_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo xlt_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
            <?php echo xlt_mk_posts( 'Bản tin', 6 ); ?>
            <?php echo xlt_intro( 'home' ); ?>
        </div>
        <aside class="xlt-stackcol">
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo xlt_mk_scorers_list( 6 ); ?>
            <?php echo xlt_card( XLT_SEO_PAGES['moves']['label'], xlt_mk_moves_list( array_slice( xlt_mk_moves( xlt_mk_followed( xlt_mk_next( 48 ) ) ), 0, 5 ) ), xlt_url( 'moves' ) ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
