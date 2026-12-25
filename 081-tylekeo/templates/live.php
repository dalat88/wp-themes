<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tlk_seo_text('live', 'short')); ?>
        <section class="tlk-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tlk_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tlk_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tlk-coreline"><a class="tlk-button" href="<?php echo esc_url(tlk_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tlk-tray-middle tlk-groupset"><?php echo tlk_match_groups(tlk_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tlk_intro('live'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
