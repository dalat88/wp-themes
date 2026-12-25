<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knk_seo_text('live', 'short')); ?>
        <section class="knk-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knk_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knk_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knk-midpoint"><a class="knk-action" href="<?php echo esc_url(knk_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knk-sheet-middle knk-groupset"><?php echo knk_match_groups(knk_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knk_intro('live'); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
