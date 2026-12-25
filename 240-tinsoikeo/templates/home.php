<?php
defined( 'ABSPATH' ) || exit;
TSK_API::prefetch( array(
	'leagues.json',
	'odds/' . tsk_today( 'Ymd' ) . '.json',
	'odds/' . tsk_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$posts = get_posts( array( 'numberposts' => 8 ) );
$rows = tsk_mk_next( 36, 16 );
$inplay = tsk_mk_inplay();
get_header();
?>
<div class="tsk-outer tsk-roll">
    <?php echo $posts ? tsk_front_page( $posts ) : ''; ?>
    <?php echo tsk_columns( array( 'soi-keo', 'nhan-dinh', 'hau-truong', 'doc-tin-tinh-tao' ), wp_list_pluck( array_slice( $posts, 0, 1 ), 'ID' ) ); ?>
    <div class="tsk-gridbox">
        <div class="tsk-roll">
            <?php if ( $rows ) : ?>
                <section class="tsk-bay tsk-table"><header class="tsk-bay-crown"><h2>Kèo của các trận sắp đá</h2><a href="<?php echo esc_url( tsk_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo tsk_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="tsk-bay"><header class="tsk-bay-crown"><h2><?php echo esc_html( TSK_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( tsk_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo tsk_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo tsk_intro( 'home' ); ?>
        </div>
        <aside class="tsk-stackcol">
            <?php echo tsk_card( TSK_SEO_PAGES['moves']['label'], tsk_mk_moves_list( array_slice( tsk_mk_moves( tsk_mk_followed( tsk_mk_next( 48 ) ) ), 0, 6 ) ), tsk_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo tsk_mk_on_air( 5 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
