<?php
defined('ABSPATH') || exit;
$ctx = bzvi_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzvi_seo_text('live', 'short')); ?>
        <section class="bzvi-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzvi_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzvi_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzvi-centred"><a class="bzvi-button" href="<?php echo esc_url(bzvi_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzvi-tray-inner bzvi-batches"><?php echo bzvi_match_groups(bzvi_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzvi_intro('live'); ?>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
