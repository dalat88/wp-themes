<?php
defined('ABSPATH') || exit;
$ctx = bznh_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bznh-casing bznh-gridbox">
    <div class="bznh-channel">
        <?php echo bznh_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bznh_seo_text('live', 'short')); ?>
        <section class="bznh-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bznh_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bznh_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bznh-coreline"><a class="bznh-action" href="<?php echo esc_url(bznh_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bznh-section-content bznh-groupset"><?php echo bznh_match_groups(bznh_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bznh_intro('live'); ?>
    </div>
    <aside class="bznh-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
