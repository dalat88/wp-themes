<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', xlc_seo_text('live', 'short')); ?>
        <section class="xlc-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo xlc_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo xlc_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="xlc-centred"><a class="xlc-press" href="<?php echo esc_url(xlc_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="xlc-compartment-bulk xlc-bunches"><?php echo xlc_match_groups(xlc_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo xlc_intro('live'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
