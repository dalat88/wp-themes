<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bds_seo_text('live', 'short')); ?>
        <section class="bds-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bds_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bds_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bds-middlebox"><a class="bds-control" href="<?php echo esc_url(bds_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bds-pane-core bds-sets"><?php echo bds_match_groups(bds_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bds_intro('live'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
