<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utlv_seo_text('live', 'short')); ?>
        <section class="utlv-unit" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utlv_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utlv_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utlv-medial"><a class="utlv-button" href="<?php echo esc_url(utlv_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utlv-unit-core utlv-bundles"><?php echo utlv_match_groups(utlv_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utlv_intro('live'); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
