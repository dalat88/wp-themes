<?php
defined( 'ABSPATH' ) || exit;
BDP_API::prefetch( array(
	'leagues.json',
	'odds/' . bdp_today( 'Ymd' ) . '.json',
	'odds/' . bdp_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$index = bdp_index();
$ctx = bdp_ctx();
$matches = is_wp_error( $ctx['data'] ) ? array() : $ctx['data']['matches'];
$followed = array_values( array_filter( $matches, fn ( $m ) => bdp_mk_rank( $m ) < 99 ) );
$today = array_slice( $followed ?: $matches, 0, 18 );
$inplay = bdp_mk_inplay();
get_header();
?>
<div class="bdp-holder bdp-channel">
    <?php if ( $index ) : ?>
        <?php echo bdp_extremes( $index ); ?>
        <section class="bdp-indexes">
            <header><h2>Thẻ chỉ số từng giải</h2><a href="<?php echo esc_url( bdp_url( 'trends' ) ); ?>">Xem dạng bảng</a></header>
            <div><?php echo implode( '', array_map( 'bdp_index_card', array_slice( $index, 0, 12 ) ) ); ?></div>
        </section>
    <?php endif; ?>
    <div class="bdp-gridbox">
        <div class="bdp-channel">
            <section class="bdp-compartment" data-live-date="<?php echo esc_attr( bdp_today( 'Ymd' ) ); ?>">
                <header class="bdp-compartment-topline"><h2>Các giải này đá hôm nay</h2><a href="<?php echo esc_url( bdp_url( 'live' ) ); ?>">Đủ các giải <span aria-hidden="true">→</span></a></header>
                <div class="bdp-compartment-bulk bdp-clusters"><?php echo bdp_match_groups( $today ? bdp_group_by_league( $today, $ctx['data']['leagues'] ) : array(), array( 'view' => 'home', 'empty' => 'Hôm nay các giải đang theo dõi không có trận.' ) ); ?></div>
            </section>
            <?php if ( $inplay ) : ?>
                <section class="bdp-compartment"><header class="bdp-compartment-topline"><h2><?php echo esc_html( BDP_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( bdp_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo bdp_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo bdp_mk_posts( 'Phòng số liệu', 6 ); ?>
            <?php echo bdp_intro( 'home' ); ?>
        </div>
        <aside class="bdp-lane">
            <?php echo bdp_mk_scorers_list( 10 ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo bdp_card( BDP_SEO_PAGES['moves']['label'], bdp_mk_moves_list( array_slice( bdp_mk_moves( bdp_mk_followed( bdp_mk_next( 48 ) ) ), 0, 6 ) ), bdp_url( 'moves' ) ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
