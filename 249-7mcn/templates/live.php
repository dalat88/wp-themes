<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', mcn_seo_text('live', 'short')); ?>
        <section class="mcn-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo mcn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo mcn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="mcn-coreline"><a class="mcn-action" href="<?php echo esc_url(mcn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="mcn-frame-bulk mcn-batches"><?php echo mcn_match_groups(mcn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo mcn_intro('live'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
