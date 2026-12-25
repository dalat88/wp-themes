<?php
defined('ABSPATH') || exit;
$ctx = lde_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="lde-casing lde-lattice">
    <div class="lde-flow">
        <?php echo lde_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', lde_seo_text('live', 'short')); ?>
        <section class="lde-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo lde_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo lde_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="lde-middlebox"><a class="lde-push" href="<?php echo esc_url(lde_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="lde-section-middle lde-batches"><?php echo lde_match_groups(lde_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo lde_intro('live'); ?>
    </div>
    <aside class="lde-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
