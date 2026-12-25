<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utli_seo_text('live', 'short')); ?>
        <section class="utli-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utli_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utli_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utli-midpoint"><a class="utli-push" href="<?php echo esc_url(utli_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utli-slab-core utli-bunches"><?php echo utli_match_groups(utli_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utli_intro('live'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
