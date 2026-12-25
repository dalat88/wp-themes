<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utng_seo_text('live', 'short')); ?>
        <section class="utng-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utng_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utng_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utng-centrebox"><a class="utng-push" href="<?php echo esc_url(utng_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utng-tray-core utng-groupset"><?php echo utng_match_groups(utng_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utng_intro('live'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
