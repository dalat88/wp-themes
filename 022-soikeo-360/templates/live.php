<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skts_seo_text('live', 'short')); ?>
        <section class="skts-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skts_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skts_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skts-coreline"><a class="skts-action" href="<?php echo esc_url(skts_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skts-slab-content skts-groupset"><?php echo skts_match_groups(skts_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skts_intro('live'); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
