<?php
defined('ABSPATH') || exit;
$ctx = bdvn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdvn-shellbox bdvn-lattice">
    <div class="bdvn-newsline">
        <?php echo bdvn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdvn_seo_text('live', 'short')); ?>
        <section class="bdvn-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdvn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdvn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdvn-middlebox"><a class="bdvn-trigger" href="<?php echo esc_url(bdvn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdvn-slab-content bdvn-bunches"><?php echo bdvn_match_groups(bdvn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdvn_intro('live'); ?>
    </div>
    <aside class="bdvn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
