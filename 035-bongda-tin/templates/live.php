<?php
defined('ABSPATH') || exit;
$ctx = bdtn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdtn-casing bdtn-gridbox">
    <div class="bdtn-channel">
        <?php echo bdtn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdtn_seo_text('live', 'short')); ?>
        <section class="bdtn-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdtn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdtn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdtn-centrebox"><a class="bdtn-control" href="<?php echo esc_url(bdtn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdtn-frame-core bdtn-batches"><?php echo bdtn_match_groups(bdtn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdtn_intro('live'); ?>
    </div>
    <aside class="bdtn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
