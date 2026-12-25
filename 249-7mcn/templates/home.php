<?php
defined( 'ABSPATH' ) || exit;
MCN_API::prefetch( array(
	'leagues.json',
	'odds/' . mcn_today( 'Ymd' ) . '.json',
	'odds/' . mcn_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$ctx = mcn_ctx();
$feed = $ctx['data'];
$ok = ! is_wp_error( $feed );
$groups = $ok ? mcn_group_by_league( $feed['matches'], $feed['leagues'] ) : array();
$inplay = mcn_mk_inplay();
get_header();
?>
<div class="mcn-envelope mcn-desk">
    <aside class="mcn-desk-left" aria-label="Giải đấu"><?php echo mcn_league_menu( $groups ); ?></aside>
    <div class="mcn-listfeed">
        <?php if ( $ok ) : ?>
            <section class="mcn-frame" data-live-date="<?php echo esc_attr( mcn_today( 'Ymd' ) ); ?>" data-filterable>
                <header class="mcn-frame-capline"><h2>Tỷ số và tỷ lệ hôm nay <small><?php echo esc_html( mcn_date_label( mcn_today() ) ); ?></small></h2><a href="<?php echo esc_url( mcn_url( 'results' ) ); ?>">Kết quả <span aria-hidden="true">→</span></a></header>
                <?php echo mcn_filters( mcn_count_states( $feed['matches'] ) ); ?>
                <div class="mcn-frame-bulk mcn-batches"><?php echo mcn_match_groups( $groups, array( 'view' => 'home', 'empty' => 'Hôm nay chưa có trận đấu nào.' ) ); ?></div>
            </section>
        <?php else : ?>
            <?php echo mcn_card( 'Tỷ số hôm nay', mcn_empty( $feed->get_error_message() ) ); ?>
        <?php endif; ?>
        <?php if ( $inplay ) : ?>
                <section class="mcn-frame"><header class="mcn-frame-capline"><h2><?php echo esc_html( MCN_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( mcn_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo mcn_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
        <?php echo mcn_mk_posts( 'Phân tích và tin', 6 ); ?>
        <?php echo mcn_intro( 'home' ); ?>
    </div>
    <aside class="mcn-stackcol mcn-desk-right">
        <?php get_template_part( 'parts/football-sidebar' ); ?>
        <?php echo mcn_card( MCN_SEO_PAGES['moves']['label'], mcn_mk_moves_list( array_slice( mcn_mk_moves( mcn_mk_followed( mcn_mk_next( 48 ) ) ), 0, 7 ) ), mcn_url( 'moves' ) ); ?>
        <?php echo mcn_mk_scorers_list( 8 ); ?>
        <?php echo mcn_mk_on_air( 6 ); ?>
    </aside>
</div>
<?php
get_footer();
