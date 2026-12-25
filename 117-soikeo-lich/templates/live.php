<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skli_seo_text('live', 'short')); ?>
        <section class="skli-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skli_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skli_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skli-coreline"><a class="skli-press" href="<?php echo esc_url(skli_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skli-tray-core skli-bundles"><?php echo skli_match_groups(skli_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skli_intro('live'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
