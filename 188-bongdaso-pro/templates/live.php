<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdp_seo_text('live', 'short')); ?>
        <section class="bdp-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdp_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdp_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdp-middlebox"><a class="bdp-control" href="<?php echo esc_url(bdp_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdp-compartment-bulk bdp-clusters"><?php echo bdp_match_groups(bdp_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdp_intro('live'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
