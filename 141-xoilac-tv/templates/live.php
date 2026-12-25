<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', xlt_seo_text('live', 'short')); ?>
        <section class="xlt-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo xlt_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo xlt_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="xlt-centrebox"><a class="xlt-trigger" href="<?php echo esc_url(xlt_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="xlt-shelf-bulk xlt-groupset"><?php echo xlt_match_groups(xlt_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo xlt_intro('live'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
