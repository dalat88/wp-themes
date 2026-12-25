<?php
defined('ABSPATH') || exit;
$ctx = bzvo_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzvo-envelope bzvo-lattice">
    <div class="bzvo-roll">
        <?php echo bzvo_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzvo_seo_text('live', 'short')); ?>
        <section class="bzvo-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzvo_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzvo_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzvo-middlebox"><a class="bzvo-trigger" href="<?php echo esc_url(bzvo_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzvo-sheet-inner bzvo-batches"><?php echo bzvo_match_groups(bzvo_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzvo_intro('live'); ?>
    </div>
    <aside class="bzvo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
