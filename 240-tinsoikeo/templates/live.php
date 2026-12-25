<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tsk_seo_text('live', 'short')); ?>
        <section class="tsk-bay" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tsk_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tsk_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tsk-midpoint"><a class="tsk-push" href="<?php echo esc_url(tsk_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tsk-bay-content tsk-sets"><?php echo tsk_match_groups(tsk_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tsk_intro('live'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
