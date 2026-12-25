<?php
defined('ABSPATH') || exit;
$ctx = kztg_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kztg-shellbox kztg-mesh">
    <div class="kztg-flow">
        <?php echo kztg_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kztg_seo_text('live', 'short')); ?>
        <section class="kztg-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kztg_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kztg_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kztg-centred"><a class="kztg-trigger" href="<?php echo esc_url(kztg_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kztg-pane-inner kztg-sets"><?php echo kztg_match_groups(kztg_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kztg_intro('live'); ?>
    </div>
    <aside class="kztg-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
