<?php
defined( 'ABSPATH' ) || exit;
SKB_API::prefetch( array(
	'leagues.json',
	'odds/' . skb_today( 'Ymd' ) . '.json',
	'odds/' . skb_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = skb_mk_next( 48 );
$inplay = skb_mk_inplay();
get_header();
?>
<div class="skb-casing skb-channel">
    <?php if ( $rows ) : ?>
        <section class="skb-slips-boxed">
            <header><h2>Phiếu soi các trận đáng chú ý</h2><p>Mỗi phiếu ghi ba loại kèo, khả năng tính từ giá 1X2 và đường dẫn tới bài viết.</p></header>
            <div class="skb-slips"><?php echo implode( '', array_map( 'skb_slip', array_slice( $rows, 0, 9 ) ) ); ?></div>
        </section>
    <?php endif; ?>
    <div class="skb-gridbox">
        <div class="skb-channel">
            <?php echo skb_mk_posts( 'Bài soi mới', 8 ); ?>
            <?php $later = array_slice( $rows, 9, 18 ); ?>
            <?php if ( $later ) : ?>
                <section class="skb-slab skb-listing"><header class="skb-slab-heading"><h2>Các trận còn lại <small>48 giờ tới</small></h2><a href="<?php echo esc_url( skb_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo skb_price_table( $later ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="skb-slab"><header class="skb-slab-heading"><h2><?php echo esc_html( SKB_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( skb_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo skb_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo skb_intro( 'home' ); ?>
        </div>
        <aside class="skb-colbox">
            <?php echo skb_card( SKB_SEO_PAGES['moves']['label'], skb_mk_moves_list( array_slice( skb_mk_moves( skb_mk_followed( skb_mk_next( 48 ) ) ), 0, 6 ) ), skb_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo skb_mk_scorers_list( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
