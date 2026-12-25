<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skmw_seo_text('live', 'short')); ?>
        <section class="skmw-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skmw_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skmw_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skmw-coreline"><a class="skmw-trigger" href="<?php echo esc_url(skmw_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skmw-frame-middle skmw-bunches"><?php echo skmw_match_groups(skmw_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skmw_intro('live'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
