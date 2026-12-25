<?php
defined('ABSPATH') || exit;
$ctx = kzca_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzca-outer kzca-lattice">
    <div class="kzca-channel">
        <?php echo kzca_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzca_seo_text('live', 'short')); ?>
        <section class="kzca-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzca_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzca_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzca-medial"><a class="kzca-press" href="<?php echo esc_url(kzca_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzca-section-core kzca-sets"><?php echo kzca_match_groups(kzca_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzca_intro('live'); ?>
    </div>
    <aside class="kzca-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
