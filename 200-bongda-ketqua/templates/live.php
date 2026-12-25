<?php
defined('ABSPATH') || exit;
$ctx = bdkq_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdkq-casing bdkq-matrix">
    <div class="bdkq-flow">
        <?php echo bdkq_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdkq_seo_text('live', 'short')); ?>
        <section class="bdkq-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdkq_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdkq_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdkq-midpoint"><a class="bdkq-press" href="<?php echo esc_url(bdkq_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdkq-shelf-bulk bdkq-sets"><?php echo bdkq_match_groups(bdkq_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdkq_intro('live'); ?>
    </div>
    <aside class="bdkq-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
