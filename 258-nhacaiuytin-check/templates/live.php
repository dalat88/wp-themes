<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ncc_seo_text('live', 'short')); ?>
        <section class="ncc-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ncc_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ncc_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ncc-midpoint"><a class="ncc-control" href="<?php echo esc_url(ncc_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ncc-pane-inner ncc-clusters"><?php echo ncc_match_groups(ncc_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ncc_intro('live'); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
