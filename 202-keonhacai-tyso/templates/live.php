<?php
defined('ABSPATH') || exit;
$ctx = knlv_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knlv-container knlv-gridbox">
    <div class="knlv-flow">
        <?php echo knlv_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knlv_seo_text('live', 'short')); ?>
        <section class="knlv-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knlv_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knlv_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knlv-midpoint"><a class="knlv-action" href="<?php echo esc_url(knlv_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knlv-shelf-core knlv-bundles"><?php echo knlv_match_groups(knlv_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knlv_intro('live'); ?>
    </div>
    <aside class="knlv-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
