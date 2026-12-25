<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knp_seo_text('live', 'short')); ?>
        <section class="knp-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knp_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knp_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knp-midpoint"><a class="knp-push" href="<?php echo esc_url(knp_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knp-section-content knp-bunches"><?php echo knp_match_groups(knp_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knp_intro('live'); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
