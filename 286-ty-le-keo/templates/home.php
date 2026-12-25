<?php
defined( 'ABSPATH' ) || exit;
TYL_API::prefetch( array(
	'leagues.json',
	'odds/' . tyl_today( 'Ymd' ) . '.json',
	'odds/' . tyl_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = tyl_mk_next( 48 );
$rows = array_slice( tyl_mk_followed( $rows ), 0, 48 );
$inplay = tyl_mk_inplay();
get_header();
?>
<div class="tyl-container tyl-flow">
    <section class="tyl-frame tyl-flat">
        <header class="tyl-frame-capline"><h2>Tỷ lệ 48 giờ tới <small><?php echo count( $rows ); ?> trận, xếp theo giờ</small></h2><a href="<?php echo esc_url( tyl_url( 'odds' ) ); ?>">Đủ mọi giải <span aria-hidden="true">→</span></a></header>
        <?php echo $rows ? tyl_flat_board( $rows ) : tyl_empty( 'Chưa có tỷ lệ cho 48 giờ tới.' ); ?>
    </section>
    <div class="tyl-trio">
        <?php if ( $inplay ) : ?>
                <section class="tyl-frame"><header class="tyl-frame-capline"><h2><?php echo esc_html( TYL_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( tyl_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo tyl_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
        <?php echo tyl_card( TYL_SEO_PAGES['moves']['label'], tyl_mk_moves_list( array_slice( tyl_mk_moves( tyl_mk_followed( tyl_mk_next( 48 ) ) ), 0, 7 ) ), tyl_url( 'moves' ) ); ?>
        <?php echo tyl_mk_scorers_list( 7 ); ?>
    </div>
    <div class="tyl-gridbox">
        <div class="tyl-flow">
            <?php echo tyl_mk_posts( 'Đọc thêm', 6 ); ?>
            <?php echo tyl_intro( 'home' ); ?>
        </div>
        <aside class="tyl-stackcol"><?php get_template_part( 'parts/football-sidebar' ); ?></aside>
    </div>
</div>
<?php
get_footer();
