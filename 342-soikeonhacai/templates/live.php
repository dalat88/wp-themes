<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skn_seo_text('live', 'short')); ?>
        <section class="skn-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skn-centred"><a class="skn-action" href="<?php echo esc_url(skn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skn-module-inner skn-batches"><?php echo skn_match_groups(skn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skn_intro('live'); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
