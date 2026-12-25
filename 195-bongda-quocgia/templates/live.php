<?php
defined('ABSPATH') || exit;
$ctx = bzqg_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzqg-casing bzqg-lattice">
    <div class="bzqg-listfeed">
        <?php echo bzqg_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzqg_seo_text('live', 'short')); ?>
        <section class="bzqg-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzqg_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzqg_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzqg-middlebox"><a class="bzqg-push" href="<?php echo esc_url(bzqg_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzqg-section-bulk bzqg-groupset"><?php echo bzqg_match_groups(bzqg_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzqg_intro('live'); ?>
    </div>
    <aside class="bzqg-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
