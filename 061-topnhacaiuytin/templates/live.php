<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tnu_seo_text('live', 'short')); ?>
        <section class="tnu-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tnu_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tnu_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tnu-midpoint"><a class="tnu-control" href="<?php echo esc_url(tnu_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tnu-shelf-core tnu-sets"><?php echo tnu_match_groups(tnu_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tnu_intro('live'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
