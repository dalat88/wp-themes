<?php
defined('ABSPATH') || exit;
$ctx = knts_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knts-outer knts-mesh">
    <div class="knts-flow">
        <?php echo knts_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knts_seo_text('live', 'short')); ?>
        <section class="knts-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knts_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knts_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knts-coreline"><a class="knts-control" href="<?php echo esc_url(knts_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knts-shelf-content knts-clusters"><?php echo knts_match_groups(knts_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knts_intro('live'); ?>
    </div>
    <aside class="knts-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
