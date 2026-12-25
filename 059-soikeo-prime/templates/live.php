<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skpr_seo_text('live', 'short')); ?>
        <section class="skpr-unit" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skpr_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skpr_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skpr-middlebox"><a class="skpr-press" href="<?php echo esc_url(skpr_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skpr-unit-content skpr-batches"><?php echo skpr_match_groups(skpr_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skpr_intro('live'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
