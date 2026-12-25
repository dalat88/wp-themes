<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knm_seo_text('live', 'short')); ?>
        <section class="knm-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knm_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knm_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knm-middlebox"><a class="knm-action" href="<?php echo esc_url(knm_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knm-section-bulk knm-batches"><?php echo knm_match_groups(knm_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knm_intro('live'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
