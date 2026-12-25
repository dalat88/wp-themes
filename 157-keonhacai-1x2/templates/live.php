<?php
defined('ABSPATH') || exit;
$ctx = knmw_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knmw-outer knmw-layout">
    <div class="knmw-listfeed">
        <?php echo knmw_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knmw_seo_text('live', 'short')); ?>
        <section class="knmw-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knmw_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knmw_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knmw-centrebox"><a class="knmw-control" href="<?php echo esc_url(knmw_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knmw-slab-middle knmw-bundles"><?php echo knmw_match_groups(knmw_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knmw_intro('live'); ?>
    </div>
    <aside class="knmw-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
