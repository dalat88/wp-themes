<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tls_seo_text('live', 'short')); ?>
        <section class="tls-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tls_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tls_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tls-midpoint"><a class="tls-control" href="<?php echo esc_url(tls_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tls-tray-bulk tls-bundles"><?php echo tls_match_groups(tls_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tls_intro('live'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
