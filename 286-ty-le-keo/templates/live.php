<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tyl_seo_text('live', 'short')); ?>
        <section class="tyl-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tyl_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tyl_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tyl-medial"><a class="tyl-action" href="<?php echo esc_url(tyl_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tyl-frame-middle tyl-bundles"><?php echo tyl_match_groups(tyl_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tyl_intro('live'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
