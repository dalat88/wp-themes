<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utra_seo_text('live', 'short')); ?>
        <section class="utra-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utra_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utra_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utra-midpoint"><a class="utra-control" href="<?php echo esc_url(utra_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utra-block-core utra-sets"><?php echo utra_match_groups(utra_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utra_intro('live'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
