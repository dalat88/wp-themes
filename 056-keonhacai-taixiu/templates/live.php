<?php
defined('ABSPATH') || exit;
$ctx = knou_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knou-container knou-mesh">
    <div class="knou-roll">
        <?php echo knou_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knou_seo_text('live', 'short')); ?>
        <section class="knou-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knou_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knou_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knou-medial"><a class="knou-control" href="<?php echo esc_url(knou_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knou-tray-content knou-batches"><?php echo knou_match_groups(knou_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knou_intro('live'); ?>
    </div>
    <aside class="knou-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
