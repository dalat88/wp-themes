<?php
defined( 'ABSPATH' ) || exit;
SKN_API::prefetch( array(
	'leagues.json',
	'odds/' . skn_today( 'Ymd' ) . '.json',
	'odds/' . skn_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = skn_mk_next( 48 );
$compare = array_slice( array_filter( $rows, fn ( $m ) => count( $m['src'] ) > 1 ), 0, 8 );
$inplay = skn_mk_inplay();
get_header();
?>
<div class="skn-envelope skn-newsline">
    <?php if ( $compare ) : ?>
        <section>
            <header class="skn-versus-toprow"><h2>Cùng một trận, mỗi nguồn một giá</h2><a href="<?php echo esc_url( skn_url( 'compare' ) ); ?>">So mọi trận <span aria-hidden="true">→</span></a></header>
            <div class="skn-versus"><?php echo implode( '', array_map( 'skn_mk_compare_card', $compare ) ); ?></div>
        </section>
    <?php endif; ?>
    <div class="skn-matrix">
        <div class="skn-newsline">
            <?php $board = array_slice( $rows, 0, 16 ); ?>
            <?php if ( $board ) : ?>
                <section class="skn-module skn-panelboard"><header class="skn-module-toprow"><h2>Bảng kèo 48 giờ tới</h2><a href="<?php echo esc_url( skn_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo skn_price_table( $board ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="skn-module"><header class="skn-module-toprow"><h2><?php echo esc_html( SKN_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( skn_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo skn_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo skn_mk_posts( 'Soi từ bảng giá', 6 ); ?>
            <?php echo skn_intro( 'home' ); ?>
        </div>
        <aside class="skn-vertical">
            <?php echo skn_gap_list( $rows, 8 ); ?>
            <?php echo skn_card( SKN_SEO_PAGES['moves']['label'], skn_mk_moves_list( array_slice( skn_mk_moves( skn_mk_followed( skn_mk_next( 48 ) ) ), 0, 6 ) ), skn_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
