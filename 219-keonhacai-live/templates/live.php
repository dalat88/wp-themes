<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knl_seo_text('live', 'short')); ?>
        <section class="knl-unit" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knl_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knl_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knl-midpoint"><a class="knl-control" href="<?php echo esc_url(knl_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knl-unit-content knl-groupset"><?php echo knl_match_groups(knl_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knl_intro('live'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
