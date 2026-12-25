<?php
defined( 'ABSPATH' ) || exit;
KQB_API::prefetch( array(
	'leagues.json',
	'odds/' . kqb_today( 'Ymd' ) . '.json',
	'odds/' . kqb_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
[ $today, $leagues ] = kqb_finished( 0 );
[ $last, $last_leagues ] = kqb_finished( -1 );
$front = count( $today ) >= 12 ? 'Hôm nay' : 'Đêm qua và sáng nay';
$matches = count( $today ) >= 12 ? $today : array_merge( $today, $last );
$leagues += $last_leagues;
$inplay = kqb_mk_inplay();
get_header();
?>
<div class="kqb-shellbox kqb-roll">
    <div class="kqb-lattice">
        <div class="kqb-roll">
            <section class="kqb-shelf kqb-paper">
                <header class="kqb-paper-masthead"><h2>Kết quả: <?php echo esc_html( $front ); ?></h2><?php echo kqb_results_digest( $matches ); ?></header>
                <?php echo kqb_results_sheet( $matches, $leagues, 90 ); ?>
                <p class="kqb-paper-expand"><a href="<?php echo esc_url( kqb_url( 'results' ) ); ?>">Mở kết quả của 7 ngày <span aria-hidden="true">→</span></a></p>
            </section>
            <?php if ( $inplay ) : ?>
                <section class="kqb-shelf"><header class="kqb-shelf-masthead"><h2><?php echo esc_html( KQB_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( kqb_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo kqb_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo kqb_mk_posts( 'Bài sau trận', 6 ); ?>
            <?php echo kqb_intro( 'home' ); ?>
        </div>
        <aside class="kqb-colbox">
            <?php echo $matches ? kqb_goal_feasts( $matches, 8 ) : ''; ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo kqb_mk_scorers_list( 8 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
