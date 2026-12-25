<?php
defined('ABSPATH') || exit;
$ctx = knah_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knah_seo_text('live', 'short')); ?>
        <section class="knah-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knah_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knah_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knah-middlebox"><a class="knah-control" href="<?php echo esc_url(knah_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knah-shelf-inner knah-sets"><?php echo knah_match_groups(knah_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knah_intro('live'); ?>
    </div>
    <aside class="knah-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
