<?php
defined('ABSPATH') || exit;
$ctx = knli_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knli-container knli-gridbox">
    <div class="knli-flow">
        <?php echo knli_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knli_seo_text('live', 'short')); ?>
        <section class="knli-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knli_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knli_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knli-coreline"><a class="knli-control" href="<?php echo esc_url(knli_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knli-frame-inner knli-clusters"><?php echo knli_match_groups(knli_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knli_intro('live'); ?>
    </div>
    <aside class="knli-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
