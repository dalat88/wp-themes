<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knt_seo_text('live', 'short')); ?>
        <section class="knt-bay" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knt_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knt_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knt-midpoint"><a class="knt-trigger" href="<?php echo esc_url(knt_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knt-bay-core knt-bunches"><?php echo knt_match_groups(knt_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knt_intro('live'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
