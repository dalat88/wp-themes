<?php
defined( 'ABSPATH' ) || exit;
BDS_API::prefetch( array(
	'leagues.json',
	'odds/' . bds_today( 'Ymd' ) . '.json',
	'odds/' . bds_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$ctx = bds_ctx();
$matches = is_wp_error( $ctx['data'] ) ? array() : $ctx['data']['matches'];
$followed = array_values( array_filter( $matches, fn ( $m ) => bds_mk_rank( $m ) < 99 ) );
$today = array_slice( count( $followed ) > 5 ? $followed : $matches, 0, 24 );
get_header();
?>
<div class="bds-holder bds-flow">
    <?php echo bds_facts( $matches ); ?>
    <div class="bds-pair">
        <?php echo bds_goal_chart( 10 ); ?>
        <?php echo bds_card( BDS_SEO_PAGES['scorers']['label'], bds_mk_scorers_table( bds_mk_top_scorers( 8 ), true ), bds_url( 'scorers' ) ); ?>
    </div>
    <div class="bds-mosaic">
        <div class="bds-flow">
            <?php echo bds_card( BDS_SEO_PAGES['trends']['label'] . ': các giải mùa này', bds_mk_trends_table( 12 ), bds_url( 'trends' ) ); ?>
            <section class="bds-pane" data-live-date="<?php echo esc_attr( bds_today( 'Ymd' ) ); ?>">
                <header class="bds-pane-header"><h2>Trận hôm nay <small><span data-count-live><?php echo bds_count_states( $matches )['live']; ?></span> đang đá</small></h2><a href="<?php echo esc_url( bds_url( 'live' ) ); ?>">Đủ các giải <span aria-hidden="true">→</span></a></header>
                <div class="bds-pane-core bds-sets"><?php echo bds_match_groups( $today ? bds_group_by_league( $today, $ctx['data']['leagues'] ) : array(), array( 'view' => 'home', 'empty' => 'Hôm nay chưa có trận đấu nào.' ) ); ?></div>
            </section>
            <?php echo bds_mk_posts( 'Góc số liệu', 6 ); ?>
            <?php echo bds_intro( 'home' ); ?>
        </div>
        <aside class="bds-colbox">
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo bds_card( BDS_SEO_PAGES['moves']['label'], bds_mk_moves_list( array_slice( bds_mk_moves( bds_mk_followed( bds_mk_next( 48 ) ) ), 0, 6 ) ), bds_url( 'moves' ) ); ?>
            <?php echo bds_mk_on_air( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
