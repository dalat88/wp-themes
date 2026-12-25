<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utdc_seo_text('live', 'short')); ?>
        <section class="utdc-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utdc_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utdc_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utdc-midpoint"><a class="utdc-push" href="<?php echo esc_url(utdc_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utdc-module-middle utdc-batches"><?php echo utdc_match_groups(utdc_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utdc_intro('live'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
