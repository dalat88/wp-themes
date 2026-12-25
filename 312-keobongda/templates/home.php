<?php
defined( 'ABSPATH' ) || exit;
KBO_API::prefetch( array(
	'leagues.json',
	'odds/' . kbo_today( 'Ymd' ) . '.json',
	'odds/' . kbo_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$inplay = kbo_mk_inplay();
get_header();
?>
<div class="kbo-shellbox kbo-newsline">
    <?php echo kbo_league_tabs( kbo_mk_next( 72 ), 8 ); ?>
    <div class="kbo-mesh">
        <div class="kbo-newsline">
            <?php if ( $inplay ) : ?>
                <section class="kbo-unit"><header class="kbo-unit-masthead"><h2><?php echo esc_html( KBO_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( kbo_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="8"><?php echo kbo_mk_inplay_html( 8 ); ?></div></section>
            <?php endif; ?>
            <?php echo kbo_mk_posts( 'Soi kèo theo giải', 8 ); ?>
            <?php echo kbo_intro( 'home' ); ?>
        </div>
        <aside class="kbo-vertical">
            <?php echo kbo_card( KBO_SEO_PAGES['moves']['label'], kbo_mk_moves_list( array_slice( kbo_mk_moves( kbo_mk_followed( kbo_mk_next( 48 ) ) ), 0, 7 ) ), kbo_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo kbo_mk_scorers_list( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
