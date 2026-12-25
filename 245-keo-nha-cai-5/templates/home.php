<?php
defined( 'ABSPATH' ) || exit;
KNI_API::prefetch( array(
	'leagues.json',
	'odds/' . kni_today( 'Ymd' ) . '.json',
	'odds/' . kni_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = kni_mk_next( 24, 14 );
$inplay = kni_mk_inplay();
get_header();
?>
<div class="kni-envelope kni-roll">
    <?php echo kni_agenda( 9 ); ?>
    <div class="kni-lattice">
        <div class="kni-roll">
            <?php if ( $inplay ) : ?>
                <section class="kni-pane"><header class="kni-pane-masthead"><h2><?php echo esc_html( KNI_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( kni_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo kni_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
            <?php if ( $rows ) : ?>
                <section class="kni-pane kni-matchboard"><header class="kni-pane-masthead"><h2>Đủ kèo 24 giờ tới</h2><a href="<?php echo esc_url( kni_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo kni_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php echo kni_mk_posts( 'Ghi chú trước trận', 6 ); ?>
            <?php echo kni_intro( 'home' ); ?>
        </div>
        <aside class="kni-vertical">
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo kni_card( KNI_SEO_PAGES['moves']['label'], kni_mk_moves_list( array_slice( kni_mk_moves( kni_mk_followed( kni_mk_next( 48 ) ) ), 0, 7 ) ), kni_url( 'moves' ) ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
