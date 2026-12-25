<?php
defined('ABSPATH') || exit;
$ctx = blu_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php echo blu_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', blu_seo_text('live', 'short')); ?>
        <section class="blu-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo blu_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo blu_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="blu-coreline"><a class="blu-button" href="<?php echo esc_url(blu_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="blu-module-inner blu-bunches"><?php echo blu_match_groups(blu_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo blu_intro('live'); ?>
    </div>
    <aside class="blu-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
