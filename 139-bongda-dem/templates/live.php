<?php
defined('ABSPATH') || exit;
$ctx = bzde_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzde-envelope bzde-lattice">
    <div class="bzde-listfeed">
        <?php echo bzde_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzde_seo_text('live', 'short')); ?>
        <section class="bzde-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzde_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzde_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzde-medial"><a class="bzde-control" href="<?php echo esc_url(bzde_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzde-compartment-core bzde-bundles"><?php echo bzde_match_groups(bzde_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzde_intro('live'); ?>
    </div>
    <aside class="bzde-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
