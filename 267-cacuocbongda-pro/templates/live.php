<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ccp-container ccp-mesh">
    <div class="ccp-flow">
        <?php echo ccp_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ccp_seo_text('live', 'short')); ?>
        <section class="ccp-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ccp_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ccp_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ccp-centred"><a class="ccp-action" href="<?php echo esc_url(ccp_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ccp-tray-middle ccp-clusters"><?php echo ccp_match_groups(ccp_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ccp_intro('live'); ?>
    </div>
    <aside class="ccp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
