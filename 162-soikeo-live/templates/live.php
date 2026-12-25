<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', sklv_seo_text('live', 'short')); ?>
        <section class="sklv-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo sklv_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo sklv_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="sklv-centred"><a class="sklv-action" href="<?php echo esc_url(sklv_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="sklv-block-middle sklv-batches"><?php echo sklv_match_groups(sklv_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo sklv_intro('live'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
