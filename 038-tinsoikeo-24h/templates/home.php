<?php
defined( 'ABSPATH' ) || exit;
TSH_API::prefetch( array(
	'leagues.json',
	'odds/' . tsh_today( 'Ymd' ) . '.json',
	'odds/' . tsh_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$inplay = tsh_mk_inplay();
$hours = tsh_hours( tsh_around_now( 40, 5 ), get_posts( array( 'numberposts' => 10 ) ) );
$moved = tsh_mk_next( 36, 14 );
get_header();
?>
<div class="tsh-holder tsh-roll">
    <div class="tsh-matrix">
        <div class="tsh-roll">
            <div class="tsh-dayone" data-live-date="<?php echo esc_attr( tsh_today( 'Ymd' ) ); ?>">
                <?php echo tsh_timeline( $hours ); ?>
            </div>
            <?php if ( $inplay ) : ?>
                <section class="tsh-compartment"><header class="tsh-compartment-titlebar"><h2><?php echo esc_html( TSH_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( tsh_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo tsh_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php if ( $moved ) : ?>
                <section class="tsh-compartment tsh-table"><header class="tsh-compartment-titlebar"><h2>Kèo 36 giờ tới</h2><a href="<?php echo esc_url( tsh_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo tsh_price_table( $moved ); ?></section>
            <?php endif; ?>
            <?php echo tsh_mk_posts( 'Bài mới trong kho', 6 ); ?>
            <?php echo tsh_intro( 'home' ); ?>
        </div>
        <aside class="tsh-stackcol">
            <?php echo tsh_card( TSH_SEO_PAGES['moves']['label'], tsh_mk_moves_list( array_slice( tsh_mk_moves( tsh_mk_followed( tsh_mk_next( 48 ) ) ), 0, 8 ) ), tsh_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo tsh_mk_on_air( 6 ); ?>
            <?php echo tsh_mk_scorers_list( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
