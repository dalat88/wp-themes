<?php
defined('ABSPATH') || exit;
$ctx = bzar_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzar-envelope bzar-mesh">
    <div class="bzar-flow">
        <?php echo bzar_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzar_seo_text('live', 'short')); ?>
        <section class="bzar-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzar_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzar_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzar-middlebox"><a class="bzar-trigger" href="<?php echo esc_url(bzar_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzar-pane-bulk bzar-sets"><?php echo bzar_match_groups(bzar_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzar_intro('live'); ?>
    </div>
    <aside class="bzar-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
