<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kbh_seo_text('live', 'short')); ?>
        <section class="kbh-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kbh_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kbh_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kbh-midpoint"><a class="kbh-action" href="<?php echo esc_url(kbh_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kbh-module-middle kbh-clusters"><?php echo kbh_match_groups(kbh_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kbh_intro('live'); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
