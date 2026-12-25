<?php
defined('ABSPATH') || exit;
$ctx = bdtv_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdtv-container bdtv-mesh">
    <div class="bdtv-listfeed">
        <?php echo bdtv_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdtv_seo_text('live', 'short')); ?>
        <section class="bdtv-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdtv_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdtv_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdtv-coreline"><a class="bdtv-trigger" href="<?php echo esc_url(bdtv_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdtv-frame-middle bdtv-batches"><?php echo bdtv_match_groups(bdtv_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdtv_intro('live'); ?>
    </div>
    <aside class="bdtv-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
