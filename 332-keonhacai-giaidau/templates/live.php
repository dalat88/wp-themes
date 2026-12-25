<?php
defined('ABSPATH') || exit;
$ctx = kngd_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kngd-outer kngd-gridbox">
    <div class="kngd-listfeed">
        <?php echo kngd_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kngd_seo_text('live', 'short')); ?>
        <section class="kngd-unit" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kngd_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kngd_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kngd-centred"><a class="kngd-button" href="<?php echo esc_url(kngd_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kngd-unit-inner kngd-clusters"><?php echo kngd_match_groups(kngd_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kngd_intro('live'); ?>
    </div>
    <aside class="kngd-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
