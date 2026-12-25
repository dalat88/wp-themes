<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utgd_seo_text('live', 'short')); ?>
        <section class="utgd-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utgd_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utgd_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utgd-middlebox"><a class="utgd-button" href="<?php echo esc_url(utgd_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utgd-slab-middle utgd-groupset"><?php echo utgd_match_groups(utgd_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utgd_intro('live'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
