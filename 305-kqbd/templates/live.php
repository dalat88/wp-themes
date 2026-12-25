<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kqb_seo_text('live', 'short')); ?>
        <section class="kqb-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kqb_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kqb_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kqb-middlebox"><a class="kqb-action" href="<?php echo esc_url(kqb_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kqb-shelf-content kqb-bunches"><?php echo kqb_match_groups(kqb_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kqb_intro('live'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
