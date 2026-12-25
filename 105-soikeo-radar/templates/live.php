<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skra_seo_text('live', 'short')); ?>
        <section class="skra-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skra_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skra_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skra-centred"><a class="skra-press" href="<?php echo esc_url(skra_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skra-tray-bulk skra-clusters"><?php echo skra_match_groups(skra_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skra_intro('live'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
