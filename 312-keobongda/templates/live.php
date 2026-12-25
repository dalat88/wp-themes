<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kbo_seo_text('live', 'short')); ?>
        <section class="kbo-unit" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kbo_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kbo_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kbo-middlebox"><a class="kbo-push" href="<?php echo esc_url(kbo_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kbo-unit-inner kbo-clusters"><?php echo kbo_match_groups(kbo_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kbo_intro('live'); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
