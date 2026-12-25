<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kql_seo_text('live', 'short')); ?>
        <section class="kql-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kql_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kql_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kql-medial"><a class="kql-press" href="<?php echo esc_url(kql_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kql-slab-middle kql-groupset"><?php echo kql_match_groups(kql_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kql_intro('live'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
