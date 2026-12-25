<?php
defined( 'ABSPATH' ) || exit;
KNA_API::prefetch( array(
	'leagues.json',
	'odds/' . kna_today( 'Ymd' ) . '.json',
	'odds/' . kna_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = kna_mk_next( 120 );
$others = array_slice(
	array_values( array_filter( $rows, fn ( $m ) => ! in_array( (int) $m['league'], KNA_FIVE, true ) ) ),
	0,
	16
);
$inplay = kna_mk_inplay();
get_header();
?>
<div class="kna-envelope kna-flow">
    <?php echo kna_five_columns( $rows, 6 ); ?>
    <div class="kna-layout">
        <div class="kna-flow">
            <?php if ( $others ) : ?>
                <section class="kna-sheet kna-scoreboard"><header class="kna-sheet-titlebar"><h2>Ngoài năm giải</h2><a href="<?php echo esc_url( kna_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo kna_price_table( $others ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="kna-sheet"><header class="kna-sheet-titlebar"><h2><?php echo esc_html( KNA_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( kna_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo kna_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo kna_mk_posts( 'Bài về các giải', 8 ); ?>
            <?php echo kna_intro( 'home' ); ?>
        </div>
        <aside class="kna-colbox">
            <?php echo kna_mk_scorers_list( 10 ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo kna_card( KNA_SEO_PAGES['moves']['label'], kna_mk_moves_list( array_slice( kna_mk_moves( kna_mk_followed( kna_mk_next( 48 ) ) ), 0, 5 ) ), kna_url( 'moves' ) ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
