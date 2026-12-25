<?php
defined('ABSPATH') || exit;
$ctx = bdbh_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdbh-outer bdbh-mosaic">
    <div class="bdbh-listfeed">
        <?php echo bdbh_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdbh_seo_text('live', 'short')); ?>
        <section class="bdbh-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdbh_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdbh_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdbh-middlebox"><a class="bdbh-button" href="<?php echo esc_url(bdbh_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdbh-section-core bdbh-groupset"><?php echo bdbh_match_groups(bdbh_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdbh_intro('live'); ?>
    </div>
    <aside class="bdbh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
