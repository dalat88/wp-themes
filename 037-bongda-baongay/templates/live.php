<?php
defined('ABSPATH') || exit;
$ctx = bzba_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzba_seo_text('live', 'short')); ?>
        <section class="bzba-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzba_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzba_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzba-centrebox"><a class="bzba-trigger" href="<?php echo esc_url(bzba_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzba-module-core bzba-sets"><?php echo bzba_match_groups(bzba_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzba_intro('live'); ?>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
