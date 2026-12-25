<?php
defined('ABSPATH') || exit;
$ctx = bdlv_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdlv-holder bdlv-matrix">
    <div class="bdlv-flow">
        <?php echo bdlv_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdlv_seo_text('live', 'short')); ?>
        <section class="bdlv-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdlv_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdlv_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdlv-centrebox"><a class="bdlv-control" href="<?php echo esc_url(bdlv_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdlv-tray-middle bdlv-sets"><?php echo bdlv_match_groups(bdlv_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdlv_intro('live'); ?>
    </div>
    <aside class="bdlv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
