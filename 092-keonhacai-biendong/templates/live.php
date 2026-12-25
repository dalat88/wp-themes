<?php
defined('ABSPATH') || exit;
$ctx = knbd_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knbd-envelope knbd-mesh">
    <div class="knbd-roll">
        <?php echo knbd_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knbd_seo_text('live', 'short')); ?>
        <section class="knbd-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knbd_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knbd_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knbd-centred"><a class="knbd-control" href="<?php echo esc_url(knbd_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knbd-module-inner knbd-sets"><?php echo knbd_match_groups(knbd_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knbd_intro('live'); ?>
    </div>
    <aside class="knbd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
