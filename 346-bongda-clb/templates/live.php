<?php
defined('ABSPATH') || exit;
$ctx = bzcl_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzcl-casing bzcl-gridbox">
    <div class="bzcl-flow">
        <?php echo bzcl_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzcl_seo_text('live', 'short')); ?>
        <section class="bzcl-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzcl_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzcl_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzcl-centrebox"><a class="bzcl-action" href="<?php echo esc_url(bzcl_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzcl-shelf-middle bzcl-sets"><?php echo bzcl_match_groups(bzcl_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzcl_intro('live'); ?>
    </div>
    <aside class="bzcl-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
