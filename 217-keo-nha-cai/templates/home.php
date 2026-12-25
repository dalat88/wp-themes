<?php
defined( 'ABSPATH' ) || exit;
KNK_API::prefetch( array(
	'leagues.json',
	'odds/' . knk_today( 'Ymd' ) . '.json',
	'odds/' . knk_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$leagues = array_slice( knk_by_league( knk_mk_followed( knk_mk_next( 60 ) ) ), 0, 14, true );
$inplay = knk_mk_inplay();
get_header();
?>
<div class="knk-holder knk-shelf">
    <div class="knk-shelf-left"><?php echo $leagues ? knk_league_index( $leagues ) : ''; ?></div>
    <div class="knk-listfeed">
        <?php echo $leagues ? '<section class="knk-folds" aria-label="Kèo theo giải">' . knk_league_boards( $leagues ) . '</section>' : knk_card( 'Kèo theo giải', knk_empty( 'Chưa có kèo cho những ngày tới.' ) ); ?>
        <?php if ( $inplay ) : ?>
                <section class="knk-sheet"><header class="knk-sheet-lintel"><h2><?php echo esc_html( KNK_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( knk_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo knk_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
        <?php echo knk_mk_posts( 'Bài mới lên', 6 ); ?>
        <?php echo knk_intro( 'home' ); ?>
    </div>
    <aside class="knk-lane">
        <?php echo knk_card( KNK_SEO_PAGES['moves']['label'], knk_mk_moves_list( array_slice( knk_mk_moves( knk_mk_followed( knk_mk_next( 48 ) ) ), 0, 6 ) ), knk_url( 'moves' ) ); ?>
        <?php get_template_part( 'parts/football-sidebar' ); ?>
        <?php echo knk_mk_on_air( 5 ); ?>
    </aside>
</div>
<?php
get_footer();
