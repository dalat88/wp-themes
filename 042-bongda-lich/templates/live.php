<?php
defined('ABSPATH') || exit;
$ctx = bdli_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdli-shellbox bdli-gridbox">
    <div class="bdli-flow">
        <?php echo bdli_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdli_seo_text('live', 'short')); ?>
        <section class="bdli-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdli_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdli_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdli-centred"><a class="bdli-control" href="<?php echo esc_url(bdli_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdli-sheet-content bdli-bunches"><?php echo bdli_match_groups(bdli_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdli_intro('live'); ?>
    </div>
    <aside class="bdli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
