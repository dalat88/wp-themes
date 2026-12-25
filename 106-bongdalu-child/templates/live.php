<?php
defined('ABSPATH') || exit;
$ctx = bdl_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdl-shellbox bdl-layout">
    <div class="bdl-channel">
        <?php echo bdl_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdl_seo_text('live', 'short')); ?>
        <section class="bdl-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdl_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdl_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdl-middlebox"><a class="bdl-control" href="<?php echo esc_url(bdl_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdl-shelf-inner bdl-bundles"><?php echo bdl_match_groups(bdl_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdl_intro('live'); ?>
    </div>
    <aside class="bdl-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
