<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', nct_seo_text('live', 'short')); ?>
        <section class="nct-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo nct_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo nct_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="nct-midpoint"><a class="nct-action" href="<?php echo esc_url(nct_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="nct-module-content nct-bundles"><?php echo nct_match_groups(nct_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo nct_intro('live'); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
