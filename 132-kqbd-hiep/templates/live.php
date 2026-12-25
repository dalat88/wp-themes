<?php
defined('ABSPATH') || exit;
$ctx = kzhi_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzhi-shellbox kzhi-mosaic">
    <div class="kzhi-channel">
        <?php echo kzhi_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzhi_seo_text('live', 'short')); ?>
        <section class="kzhi-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzhi_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzhi_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzhi-centrebox"><a class="kzhi-push" href="<?php echo esc_url(kzhi_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzhi-pane-core kzhi-batches"><?php echo kzhi_match_groups(kzhi_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzhi_intro('live'); ?>
    </div>
    <aside class="kzhi-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
