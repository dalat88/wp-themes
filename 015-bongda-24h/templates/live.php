<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdhh_seo_text('live', 'short')); ?>
        <section class="bdhh-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdhh_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdhh_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdhh-coreline"><a class="bdhh-button" href="<?php echo esc_url(bdhh_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdhh-block-inner bdhh-batches"><?php echo bdhh_match_groups(bdhh_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdhh_intro('live'); ?>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
