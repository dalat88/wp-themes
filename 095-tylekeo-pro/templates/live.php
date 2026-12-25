<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tlp_seo_text('live', 'short')); ?>
        <section class="tlp-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tlp_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tlp_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tlp-midpoint"><a class="tlp-push" href="<?php echo esc_url(tlp_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tlp-pane-inner tlp-sets"><?php echo tlp_match_groups(tlp_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tlp_intro('live'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
