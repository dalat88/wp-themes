<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', nwg_seo_text('live', 'short')); ?>
        <section class="nwg-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo nwg_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo nwg_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="nwg-midpoint"><a class="nwg-press" href="<?php echo esc_url(nwg_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="nwg-shelf-middle nwg-sets"><?php echo nwg_match_groups(nwg_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo nwg_intro('live'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
