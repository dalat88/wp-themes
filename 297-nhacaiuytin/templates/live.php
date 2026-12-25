<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ncu_seo_text('live', 'short')); ?>
        <section class="ncu-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ncu_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ncu_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ncu-coreline"><a class="ncu-push" href="<?php echo esc_url(ncu_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ncu-block-content ncu-clusters"><?php echo ncu_match_groups(ncu_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ncu_intro('live'); ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
