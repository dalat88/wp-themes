<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utou_seo_text('live', 'short')); ?>
        <section class="utou-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utou_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utou_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utou-midpoint"><a class="utou-trigger" href="<?php echo esc_url(utou_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utou-module-core utou-sets"><?php echo utou_match_groups(utou_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utou_intro('live'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
