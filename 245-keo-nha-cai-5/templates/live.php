<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kni_seo_text('live', 'short')); ?>
        <section class="kni-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kni_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kni_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kni-middlebox"><a class="kni-button" href="<?php echo esc_url(kni_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kni-pane-inner kni-bundles"><?php echo kni_match_groups(kni_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kni_intro('live'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
