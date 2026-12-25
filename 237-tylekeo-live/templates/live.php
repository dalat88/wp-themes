<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tll_seo_text('live', 'short')); ?>
        <section class="tll-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tll_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tll_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tll-centred"><a class="tll-push" href="<?php echo esc_url(tll_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tll-slab-middle tll-groupset"><?php echo tll_match_groups(tll_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tll_intro('live'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
