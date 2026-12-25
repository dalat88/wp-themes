<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skvd_seo_text('live', 'short')); ?>
        <section class="skvd-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skvd_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skvd_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skvd-centrebox"><a class="skvd-action" href="<?php echo esc_url(skvd_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skvd-section-core skvd-batches"><?php echo skvd_match_groups(skvd_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skvd_intro('live'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
