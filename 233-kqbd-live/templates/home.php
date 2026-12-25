<?php
defined( 'ABSPATH' ) || exit;
KQL_API::prefetch( array(
	'leagues.json',
	'odds/' . kql_today( 'Ymd' ) . '.json',
	'odds/' . kql_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$ctx = kql_ctx();
$matches = is_wp_error( $ctx['data'] ) ? array() : $ctx['data']['matches'];
$last = kql_match_feed( 'fixtures/' . kql_today( 'Ymd', -1 ) . '.json' );
$last = is_wp_error( $last ) ? array() : $last['matches'];
$count = kql_count_states( $matches );
$inplay = kql_mk_inplay();
get_header();
?>
<div class="kql-envelope kql-channel">
    <section class="kql-matchboard-wall" data-live-date="<?php echo esc_attr( kql_today( 'Ymd' ) ); ?>">
        <header><h2>Tường tỷ số</h2><p><?php echo esc_html( kql_date_label( kql_today() ) ); ?> · <?php echo (int) $count['all']; ?> trận, <?php echo (int) $count['live']; ?> trận đang đá</p><a href="<?php echo esc_url( kql_url( 'live' ) ); ?>">Xếp theo giải</a></header>
        <?php echo kql_wall( $matches ); ?>
    </section>
    <div class="kql-lattice">
        <div class="kql-channel">
            <?php echo kql_score_map( array_merge( $matches, $last ) ); ?>
            <?php if ( $inplay ) : ?>
                <section class="kql-slab"><header class="kql-slab-heading"><h2><?php echo esc_html( KQL_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( kql_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo kql_mk_inplay_html( 6 ); ?></div></section>
            <?php endif; ?>
            <?php echo kql_card( KQL_SEO_PAGES['trends']['label'], kql_mk_trends_table( 8 ), kql_url( 'trends' ) ); ?>
            <?php echo kql_mk_posts( 'Chuyện tỷ số', 6 ); ?>
            <?php echo kql_intro( 'home' ); ?>
        </div>
        <aside class="kql-column">
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo kql_mk_scorers_list( 8 ); ?>
            <?php echo kql_mk_on_air( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
