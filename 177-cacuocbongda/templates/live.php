<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ccb_seo_text('live', 'short')); ?>
        <section class="ccb-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ccb_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ccb_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ccb-middlebox"><a class="ccb-press" href="<?php echo esc_url(ccb_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ccb-pane-bulk ccb-groupset"><?php echo ccb_match_groups(ccb_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ccb_intro('live'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
