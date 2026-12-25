<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', nch_seo_text('live', 'short')); ?>
        <section class="nch-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo nch_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo nch_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="nch-midpoint"><a class="nch-press" href="<?php echo esc_url(nch_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="nch-sheet-core nch-bunches"><?php echo nch_match_groups(nch_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo nch_intro('live'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
