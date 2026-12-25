<?php
defined( 'ABSPATH' ) || exit;
LDE_API::prefetch( array( 'leagues.json', 'sidebar.json', 'odds/' . lde_today( 'Ymd' ) . '.json' ) );
$ctx = lde_ctx();
$matches = is_wp_error( $ctx['data'] ) ? array() : $ctx['data']['matches'];
$followed = array_values( array_filter( $matches, fn ( $m ) => lde_series_rank( (int) $m['league'] ) < 99 ) );
$today = array_slice( count( $followed ) > 5 ? $followed : $matches, 0, 20 );
$stats = (bool) lde_lot_stat_complete_draws( 'mb', 30 );
get_header();
?>
<div class="lde-casing lde-flow">
    <div class="lde-lattice">
        <div class="lde-flow">
            <?php echo lde_lode_tabs(); ?>
            <?php echo $stats ? lde_lode_frequency( 'mb' ) : ''; ?>
            <section class="lde-section" data-live-date="<?php echo esc_attr( lde_today( 'Ymd' ) ); ?>">
                <header class="lde-section-capline"><h2>Bóng đá hôm nay <small><span data-count-live><?php echo lde_count_states( $matches )['live']; ?></span> đang đá</small></h2><a href="<?php echo esc_url( lde_url( 'live' ) ); ?>">Mọi trận <span aria-hidden="true">→</span></a></header>
                <div class="lde-section-middle lde-batches"><?php echo lde_match_groups( $today ? lde_group_by_league( $today, $ctx['data']['leagues'] ) : array(), array( 'view' => 'home', 'empty' => 'Hôm nay chưa có trận đấu nào.' ) ); ?></div>
            </section>
            <?php
			$news = new WP_Query( array(
				'posts_per_page' => 6,
				'no_found_rows' => true,
				'ignore_sticky_posts' => true
			) );
			update_post_thumbnail_cache( $news );
			if ( $news->have_posts() ) {
				ob_start();
				while ( $news->have_posts() ) {
					$news->the_post();
					get_template_part( 'parts/post-card' );
				}
				wp_reset_postdata();
				echo lde_card( 'Bài mới', '<div class="lde-pieces">' . ob_get_clean() . '</div>', lde_url( 'news' ) );
			}
			?>
            <?php echo lde_intro( 'home' ); ?>
        </div>
        <aside class="lde-pillar">
            <?php echo $stats ? lde_lode_absent( 'mb', 10 ) . lde_lode_ends( 'mb' ) : ''; ?>
            <?php
			foreach ( array_keys( lde_lot_vietlott_games() ) as $game ) {
				$newest = lde_lot_vl_draws( $game, 1 )[0] ?? null;
				echo $newest ? lde_lot_vl_card( $newest ) : '';
			}
			?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
