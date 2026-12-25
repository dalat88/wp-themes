<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utmw_seo_text('live', 'short')); ?>
        <section class="utmw-frame" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utmw_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utmw_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utmw-middlebox"><a class="utmw-trigger" href="<?php echo esc_url(utmw_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utmw-frame-core utmw-batches"><?php echo utmw_match_groups(utmw_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utmw_intro('live'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
