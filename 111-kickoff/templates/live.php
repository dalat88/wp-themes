<?php
defined('ABSPATH') || exit;
$ctx = kf_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php echo kf_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kf_seo_text('live', 'short')); ?>
        <section class="kf-container" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kf_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kf_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kf-centrebox"><a class="kf-press" href="<?php echo esc_url(kf_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kf-container-bulk kf-banks"><?php echo kf_match_groups(kf_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kf_intro('live'); ?>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
