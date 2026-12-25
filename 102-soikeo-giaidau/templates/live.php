<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skgd_seo_text('live', 'short')); ?>
        <section class="skgd-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skgd_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skgd_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skgd-midpoint"><a class="skgd-press" href="<?php echo esc_url(skgd_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skgd-tray-middle skgd-clusters"><?php echo skgd_match_groups(skgd_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skgd_intro('live'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
