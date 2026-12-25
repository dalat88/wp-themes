<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ncp_seo_text('live', 'short')); ?>
        <section class="ncp-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ncp_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ncp_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ncp-coreline"><a class="ncp-button" href="<?php echo esc_url(ncp_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ncp-pane-inner ncp-bundles"><?php echo ncp_match_groups(ncp_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ncp_intro('live'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
