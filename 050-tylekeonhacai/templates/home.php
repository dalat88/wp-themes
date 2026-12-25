<?php
defined( 'ABSPATH' ) || exit;
TLN_API::prefetch( array(
	'leagues.json',
	'odds/' . tln_today( 'Ymd' ) . '.json',
	'odds/' . tln_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$next = tln_mk_next( 48 );
$matrix = array_slice( array_filter( $next, fn ( $m ) => count( $m['src'] ) > 1 ), 0, 12 );
$rows = array_slice( $next, 0, 14 );
$inplay = tln_mk_inplay();
get_header();
?>
<div class="tln-outer tln-flow">
    <div class="tln-lattice">
        <div class="tln-flow">
            <?php if ( $matrix ) : ?>
                <section class="tln-tray"><header class="tln-tray-heading"><h2>Giá 1X2 đặt cạnh nhau</h2><a href="<?php echo esc_url( tln_url( 'compare' ) ); ?>">So đủ các loại kèo <span aria-hidden="true">→</span></a></header><?php echo tln_matrix( $matrix ); ?></section>
            <?php endif; ?>
            <?php if ( $rows ) : ?>
                <section class="tln-tray tln-panelboard"><header class="tln-tray-heading"><h2>Chấp và tài xỉu</h2><a href="<?php echo esc_url( tln_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo tln_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="tln-tray"><header class="tln-tray-heading"><h2><?php echo esc_html( TLN_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( tln_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo tln_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo tln_mk_posts( 'Chuyện của giá', 6 ); ?>
            <?php echo tln_intro( 'home' ); ?>
        </div>
        <aside class="tln-column">
            <?php echo tln_card( TLN_SEO_PAGES['moves']['label'], tln_mk_moves_list( array_slice( tln_mk_moves( tln_mk_followed( tln_mk_next( 48 ) ) ), 0, 10 ) ), tln_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
