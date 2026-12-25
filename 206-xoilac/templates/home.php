<?php
defined( 'ABSPATH' ) || exit;
XLC_API::prefetch( array(
	'leagues.json',
	'odds/' . xlc_today( 'Ymd' ) . '.json',
	'odds/' . xlc_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json',
	'video/livestream.json',
	'video/all.json',
	'video/live.json',
	'video/news.json'
) );
$live = xlc_streams_live();
$live = is_wp_error( $live ) ? array() : $live;
$next = xlc_streams_schedule();
$next = is_wp_error( $next ) ? array() : $next;
$football = fn ( array $events ) => array_values( array_filter( $events, fn ( $e ) => $e['sport'] === 'football' ) )[0]
	?? null;
$main = $football( $live ) ?? $live[0] ?? $football( $next ) ?? $next[0] ?? null;
$inplay = xlc_mk_inplay();
$rows = xlc_mk_next( 24, 14 );
$videos = xlc_mk_videos()['news'];
get_header();
?>
<div class="xlc-casing xlc-channel">
    <?php if ( $main ) : ?>
        <section class="xlc-arena" aria-label="Trận đang lên sóng">
            <?php echo xlc_stage( $main, (bool) $live ); ?>
            <div class="xlc-arena-lineup"><h2><?php echo $live ? 'Đang lên sóng' : 'Sắp lên sóng'; ?> <a href="<?php echo esc_url( xlc_url( 'stream' ) ); ?>">Tất cả</a></h2><ul class="xlc-airings"><?php echo implode( '', array_map( fn ( $e ) => xlc_airing( $e, (bool) $live ), array_slice( $live ?: $next, 0, 12 ) ) ); ?></ul></div>
        </section>
    <?php endif; ?>
    <div class="xlc-gridbox">
        <div class="xlc-channel">
            <?php echo $next ? xlc_programme( $next ) : ''; ?>
            <?php if ( $inplay ) : ?>
                <section class="xlc-compartment"><header class="xlc-compartment-caption"><h2><?php echo esc_html( XLC_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( xlc_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo xlc_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
            <?php if ( $rows ) : ?>
                <section class="xlc-compartment xlc-boardbox"><header class="xlc-compartment-caption"><h2>Tỷ lệ các trận 24 giờ tới</h2><a href="<?php echo esc_url( xlc_url( 'odds' ) ); ?>">Theo ngày <span aria-hidden="true">→</span></a></header><?php echo xlc_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php echo $videos ? xlc_card( XLC_SEO_PAGES['videos']['label'], xlc_mk_video_grid( array_slice( $videos, 0, 8 ) ), xlc_url( 'videos' ) ) : ''; ?>
            <?php echo xlc_mk_posts( 'Tin bóng đá', 6 ); ?>
            <?php echo xlc_intro( 'home' ); ?>
        </div>
        <aside class="xlc-column">
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo xlc_card( XLC_SEO_PAGES['moves']['label'], xlc_mk_moves_list( array_slice( xlc_mk_moves( xlc_mk_followed( xlc_mk_next( 48 ) ) ), 0, 6 ) ), xlc_url( 'moves' ) ); ?>
            <?php echo xlc_mk_scorers_list( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
