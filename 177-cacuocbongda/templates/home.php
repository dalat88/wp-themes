<?php
defined( 'ABSPATH' ) || exit;
CCB_API::prefetch( array(
	'leagues.json',
	'odds/' . ccb_today( 'Ymd' ) . '.json',
	'odds/' . ccb_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = ccb_mk_next( 48, 14 );
$inplay = ccb_mk_inplay();
$example = array_values( array_filter( $rows, fn ( $m ) => ccb_mk_cells( $m, 'btts' ) && ccb_mk_cells( $m, 'oe' ) ) )[0]
	?? $rows[0]
	?? array();
get_header();
?>
<div class="ccb-container ccb-newsline">
    <div class="ccb-class">
        <?php echo ccb_lessons( 'bai-hoc', 6 ); ?>
        <?php echo ccb_trial(); ?>
    </div>
    <div class="ccb-matrix">
        <div class="ccb-newsline">
            <?php echo ccb_market_glossary( $example ); ?>
            <?php if ( $rows ) : ?>
                <section class="ccb-pane ccb-boardbox"><header class="ccb-pane-lintel"><h2>Tỷ lệ để thực hành đọc</h2><a href="<?php echo esc_url( ccb_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo ccb_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="ccb-pane"><header class="ccb-pane-lintel"><h2><?php echo esc_html( CCB_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( ccb_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo ccb_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo ccb_mk_posts( 'Bài vừa đăng', 6 ); ?>
            <?php echo ccb_intro( 'home' ); ?>
        </div>
        <aside class="ccb-colbox">
            <section class="ccb-stop"><h2>Biết điểm dừng</h2><p>Kèo bóng đá có thể làm mất tiền. Đặt giới hạn trước, không vay để chơi, và dừng khi thấy không còn vui.</p><a href="<?php echo esc_url( home_url( '/choi-co-trach-nhiem/' ) ); ?>">Đọc hướng dẫn tự kiểm soát</a></section>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo ccb_card( CCB_SEO_PAGES['moves']['label'], ccb_mk_moves_list( array_slice( ccb_mk_moves( ccb_mk_followed( ccb_mk_next( 48 ) ) ), 0, 5 ) ), ccb_url( 'moves' ) ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
