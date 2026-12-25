<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knc_seo_text('live', 'short')); ?>
        <section class="knc-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knc_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knc_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knc-midpoint"><a class="knc-trigger" href="<?php echo esc_url(knc_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knc-compartment-content knc-batches"><?php echo knc_match_groups(knc_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knc_intro('live'); ?>
    </div>
    <aside class="knc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
