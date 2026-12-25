<?php
defined('ABSPATH') || exit;
$ctx = bzke_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzke-container bzke-lattice">
    <div class="bzke-channel">
        <?php echo bzke_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzke_seo_text('live', 'short')); ?>
        <section class="bzke-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzke_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzke_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzke-midpoint"><a class="bzke-action" href="<?php echo esc_url(bzke_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzke-section-bulk bzke-groupset"><?php echo bzke_match_groups(bzke_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzke_intro('live'); ?>
    </div>
    <aside class="bzke-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
