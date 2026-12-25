<?php
defined('ABSPATH') || exit;
$ctx = ps_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ps-holder ps-mosaic">
    <div class="ps-channel">
        <?php echo ps_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ps_seo_text('live', 'short')); ?>
        <section class="ps-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ps_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ps_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ps-midpoint"><a class="ps-control" href="<?php echo esc_url(ps_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ps-slab-inner ps-bunches"><?php echo ps_match_groups(ps_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ps_intro('live'); ?>
    </div>
    <aside class="ps-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
