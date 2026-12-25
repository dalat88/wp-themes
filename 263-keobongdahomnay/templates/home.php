<?php
defined( 'ABSPATH' ) || exit;
KBH_API::prefetch( array(
	'leagues.json',
	'odds/' . kbh_today( 'Ymd' ) . '.json',
	'odds/' . kbh_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = kbh_day_rows();
$next = kbh_mk_next( 24 );
$soon = array_filter( $next, fn ( $m ) => kbh_mk_rank( $m ) < 99 ) ?: $next;
usort( $soon, fn ( $a, $b ) => $a['ts'] <=> $b['ts'] );
$inplay = kbh_mk_inplay();
$board = array_slice( $next, 0, 14 );
get_header();
?>
<div class="kbh-envelope kbh-listfeed">
    <?php echo $soon ? kbh_countdown( $soon[0] ) : ''; ?>
    <?php echo kbh_sessions( $rows, 10 ); ?>
    <div class="kbh-matrix">
        <div class="kbh-listfeed">
            <?php if ( $inplay ) : ?>
                <section class="kbh-module"><header class="kbh-module-caption"><h2><?php echo esc_html( KBH_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( kbh_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo kbh_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
            <?php if ( $board ) : ?>
                <section class="kbh-module kbh-scoreboard"><header class="kbh-module-caption"><h2>Đủ ba loại kèo <small>24 giờ tới</small></h2><a href="<?php echo esc_url( kbh_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo kbh_price_table( $board ); ?></section>
            <?php endif; ?>
            <?php echo kbh_mk_posts( 'Bài trong ngày', 6 ); ?>
            <?php echo kbh_intro( 'home' ); ?>
        </div>
        <aside class="kbh-stackcol">
            <?php echo kbh_card( KBH_SEO_PAGES['moves']['label'], kbh_mk_moves_list( array_slice( kbh_mk_moves( kbh_mk_followed( kbh_mk_next( 48 ) ) ), 0, 7 ) ), kbh_url( 'moves' ) ); ?>
            <?php echo kbh_mk_on_air( 6 ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
