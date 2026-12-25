<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skdc_seo_text('live', 'short')); ?>
        <section class="skdc-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skdc_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skdc_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skdc-centred"><a class="skdc-action" href="<?php echo esc_url(skdc_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skdc-compartment-bulk skdc-sets"><?php echo skdc_match_groups(skdc_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skdc_intro('live'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
