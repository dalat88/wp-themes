<?php
defined('ABSPATH') || exit;
$ctx = bdso_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdso-envelope bdso-lattice">
    <div class="bdso-roll">
        <?php echo bdso_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdso_seo_text('live', 'short')); ?>
        <section class="bdso-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdso_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdso_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdso-midpoint"><a class="bdso-button" href="<?php echo esc_url(bdso_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdso-section-content bdso-batches"><?php echo bdso_match_groups(bdso_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdso_intro('live'); ?>
    </div>
    <aside class="bdso-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
