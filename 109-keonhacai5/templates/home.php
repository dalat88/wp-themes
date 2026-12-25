<?php
defined( 'ABSPATH' ) || exit;
KNM_API::prefetch( array(
	'leagues.json',
	'odds/' . knm_today( 'Ymd' ) . '.json',
	'odds/' . knm_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = knm_mk_next( 48 );
$five = array_slice( $rows, 0, 5 );
$board = array_slice( $rows, 5, 20 );
$inplay = knm_mk_inplay();
get_header();
?>
<?php if ( $five ) : ?>
    <section class="knm-five">
        <div class="knm-holder"><header><h2>Năm trận nổi bật</h2><a href="<?php echo esc_url( knm_url( 'odds' ) ); ?>">Mở bảng đầy đủ</a></header><ol><?php echo implode( '', array_map( 'knm_tile', $five, range( 1, count( $five ) ) ) ); ?></ol></div>
    </section>
<?php endif; ?>
<div class="knm-holder knm-roll">
    <div class="knm-mosaic">
        <div class="knm-roll">
            <?php if ( $board ) : ?>
                <section class="knm-section knm-scoreboard"><header class="knm-section-crown"><h2>Bảng kèo tiếp theo</h2><a href="<?php echo esc_url( knm_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo knm_price_table( $board ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="knm-section"><header class="knm-section-crown"><h2><?php echo esc_html( KNM_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( knm_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo knm_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo knm_mk_posts( 'Soi kèo mới', 5 ); ?>
            <?php echo knm_intro( 'home' ); ?>
        </div>
        <aside class="knm-pillar">
            <?php echo knm_card( KNM_SEO_PAGES['moves']['label'], knm_mk_moves_list( array_slice( knm_mk_moves( knm_mk_followed( knm_mk_next( 48 ) ) ), 0, 5 ) ), knm_url( 'moves' ) ); ?>
            <?php echo knm_mk_on_air( 5 ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo knm_mk_scorers_list( 5 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
