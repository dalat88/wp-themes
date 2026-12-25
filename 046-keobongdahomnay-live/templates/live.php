<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kbl_seo_text('live', 'short')); ?>
        <section class="kbl-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kbl_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kbl_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kbl-middlebox"><a class="kbl-push" href="<?php echo esc_url(kbl_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kbl-tray-core kbl-bundles"><?php echo kbl_match_groups(kbl_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kbl_intro('live'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
