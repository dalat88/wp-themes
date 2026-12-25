<?php
defined('ABSPATH') || exit;
$ctx = md_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="md-outer md-layout">
    <div class="md-flow">
        <?php echo md_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', md_seo_text('live', 'short')); ?>
        <section class="md-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo md_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo md_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="md-midpoint"><a class="md-control" href="<?php echo esc_url(md_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="md-slab-bulk md-clusters"><?php echo md_match_groups(md_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo md_intro('live'); ?>
    </div>
    <aside class="md-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
